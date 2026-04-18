<?php

namespace App\Livewire\Rekomendasi;

use App\Models\Ukur;
use Livewire\Component;

class Rekomendasi extends Component
{
    public $useLatestData = false;
    public $gender = 'male';
    public $age;
    public $weight;
    public $height;
    public $activity = '';

    public $calculated = false;
    public $bmi;
    public $bmiCategory;
    public $dailyCalories;

    public function mount()
    {
        // Load latest data from database if available
        $latestMeasurement = Ukur::with('kategori')
            ->where('user_id', auth()->id())
            ->latest('created_at')
            ->first();

        if ($latestMeasurement) {
            $this->weight = $latestMeasurement->berat;
            $this->height = $latestMeasurement->tinggi;
            $this->bmi = $latestMeasurement->bmi;
            $this->bmiCategory = $latestMeasurement->kategori->name ?? 'Normal';
        }

        // Set default age from user birth date if available
        if (auth()->user()->tanggal_lahir) {
            $birthDate = \Carbon\Carbon::parse(auth()->user()->tanggal_lahir);
            $this->age = $birthDate->age;
        }

        // Set gender from user data if available
        if (auth()->user()->gender) {
            $this->gender = strtolower(auth()->user()->gender) === 'laki-laki' ? 'male' : 'female';
        }
    }

    public function updatedUseLatestData($value)
    {
        if ($value) {
            // Load latest measurement data
            $latestMeasurement = Ukur::with('kategori')
                ->where('user_id', auth()->id())
                ->latest('created_at')
                ->first();

            if ($latestMeasurement) {
                $this->weight = $latestMeasurement->berat;
                $this->height = $latestMeasurement->tinggi;
            }
        }
    }

    public function calculate()
    {
        $this->validate([
            'gender' => 'required|in:male,female',
            'age' => 'required|numeric|min:1|max:120',
            'weight' => 'required|numeric|min:1',
            'height' => 'required|numeric|min:50',
            'activity' => 'required|numeric',
        ]);

        // Calculate BMI
        $heightInMeters = $this->height / 100;
        $this->bmi = $this->weight / ($heightInMeters * $heightInMeters);

        // Determine BMI Category
        if ($this->bmi < 18.5) {
            $this->bmiCategory = 'Underweight';
        } elseif ($this->bmi >= 18.5 && $this->bmi < 25) {
            $this->bmiCategory = 'Normal';
        } elseif ($this->bmi >= 25 && $this->bmi < 30) {
            $this->bmiCategory = 'Overweight';
        } else {
            $this->bmiCategory = 'Obese';
        }

        // Calculate BMR (Basal Metabolic Rate) using Mifflin-St Jeor Equation
        if ($this->gender === 'male') {
            $bmr = (10 * $this->weight) + (6.25 * $this->height) - (5 * $this->age) + 5;
        } else {
            $bmr = (10 * $this->weight) + (6.25 * $this->height) - (5 * $this->age) - 161;
        }

        // Calculate Daily Calorie Needs (TDEE = BMR * Activity Level)
        $this->dailyCalories = $bmr * floatval($this->activity);

        $this->calculated = true;
    }

    public function render()
    {
        return view('livewire.rekomendasi.rekomendasi');
    }
}
