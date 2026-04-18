<?php

namespace App\Livewire\Monitoring;

use App\Models\Ukur;
use Livewire\Component;

class Dashboard extends Component
{
    public $latestMeasurement;
    public $recentMeasurements;
    public $weightChartData;
    public $bmiValue;
    public $totalMeasurements;

    public function mount()
    {
        // Ambil data pengukuran terakhir
        $this->latestMeasurement = Ukur::with('kategori')
            ->where('user_id', auth()->id())
            ->latest('created_at')
            ->first();

        // Ambil semua pengukuran untuk tabel
        $this->recentMeasurements = Ukur::with('kategori')
            ->where('user_id', auth()->id())
            ->latest('created_at')
            ->get();

        // Hitung total pengukuran
        $this->totalMeasurements = $this->recentMeasurements->count();

        // Ambil data berat badan untuk chart - grouping per bulan, ambil rata-rata berat
        $this->weightChartData = Ukur::selectRaw('
                DATE_FORMAT(created_at, "%Y-%m") as month,
                DATE_FORMAT(created_at, "%b") as month_name,
                AVG(berat) as avg_weight
            ')
            ->where('user_id', auth()->id())
            ->groupBy('month', 'month_name')
            ->orderBy('month', 'asc')
            ->get()
            ->map(function ($measurement) {
                return [
                    'date' => $measurement->month_name,
                    'weight' => round((float) $measurement->avg_weight, 1),
                ];
            })
            ->toArray();

        // Set BMI value dari pengukuran terakhir
        $this->bmiValue = $this->latestMeasurement ? $this->latestMeasurement->bmi : 0;
    }

    public function render()
    {
        return view('livewire.monitoring.dashboard');
    }
}
