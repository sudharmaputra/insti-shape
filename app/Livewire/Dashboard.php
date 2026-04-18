<?php

namespace App\Livewire;

use App\Models\Ukur;
use Livewire\Component;

class Dashboard extends Component
{
    public $latestMeasurement;
    public $recentMeasurements;
    public $bmiChartData;

    public function mount()
    {
        // Ambil data pengukuran terakhir
        $this->latestMeasurement = Ukur::with('kategori')
            ->where('user_id', auth()->id())
            ->latest('created_at')
            ->first();

        // Ambil 5 pengukuran terbaru untuk tabel
        $this->recentMeasurements = Ukur::with('kategori')
            ->where('user_id', auth()->id())
            ->latest('created_at')
            ->take(5)
            ->get();

        // Ambil data untuk chart BMI - grouping per bulan, ambil rata-rata BMI
        $this->bmiChartData = Ukur::selectRaw('
                DATE_FORMAT(created_at, "%Y-%m") as month,
                DATE_FORMAT(created_at, "%b") as month_name,
                AVG(bmi) as avg_bmi
            ')
            ->where('user_id', auth()->id())
            ->groupBy('month', 'month_name')
            ->orderBy('month', 'asc')
            ->get()
            ->map(function ($measurement) {
                return [
                    'date' => $measurement->month_name,
                    'bmi' => round((float) $measurement->avg_bmi, 1),
                ];
            })
            ->toArray();
    }

    public function render()
    {
        return view('livewire.dashboard')
            ->layout('components.layouts.app', ['title' => __('Dashboard')]);
    }
}
