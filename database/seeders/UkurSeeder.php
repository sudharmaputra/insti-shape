<?php

namespace Database\Seeders;

use App\Models\Ukur;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class UkurSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Cari user Sudharma Putra
        $user = User::where('email', 'sudharma@example.com')->first();

        if (!$user) {
            $this->command->error('User Sudharma Putra tidak ditemukan!');
            return;
        }

        // Data pengukuran dari Agustus - Oktober 2024
        $measurements = [
            // Agustus 2024
            ['date' => '2024-08-01', 'berat' => 75, 'tinggi' => 170, 'sistolik' => 120, 'diastolik' => 80],
            ['date' => '2024-08-05', 'berat' => 74.5, 'tinggi' => 170, 'sistolik' => 118, 'diastolik' => 79],
            ['date' => '2024-08-10', 'berat' => 74, 'tinggi' => 170, 'sistolik' => 119, 'diastolik' => 80],
            ['date' => '2024-08-15', 'berat' => 73.5, 'tinggi' => 170, 'sistolik' => 121, 'diastolik' => 81],
            ['date' => '2024-08-20', 'berat' => 73, 'tinggi' => 170, 'sistolik' => 120, 'diastolik' => 80],
            ['date' => '2024-08-25', 'berat' => 72.5, 'tinggi' => 170, 'sistolik' => 118, 'diastolik' => 78],
            ['date' => '2024-08-30', 'berat' => 72, 'tinggi' => 170, 'sistolik' => 119, 'diastolik' => 79],

            // September 2024
            ['date' => '2024-09-02', 'berat' => 71.5, 'tinggi' => 170, 'sistolik' => 120, 'diastolik' => 80],
            ['date' => '2024-09-05', 'berat' => 71, 'tinggi' => 170, 'sistolik' => 118, 'diastolik' => 79],
            ['date' => '2024-09-10', 'berat' => 70.5, 'tinggi' => 170, 'sistolik' => 119, 'diastolik' => 80],
            ['date' => '2024-09-15', 'berat' => 70, 'tinggi' => 170, 'sistolik' => 121, 'diastolik' => 81],
            ['date' => '2024-09-20', 'berat' => 69.5, 'tinggi' => 170, 'sistolik' => 120, 'diastolik' => 80],
            ['date' => '2024-09-25', 'berat' => 69, 'tinggi' => 170, 'sistolik' => 118, 'diastolik' => 78],
            ['date' => '2024-09-30', 'berat' => 68.5, 'tinggi' => 170, 'sistolik' => 119, 'diastolik' => 79],

            // Oktober 2024
            ['date' => '2024-10-03', 'berat' => 68, 'tinggi' => 170, 'sistolik' => 120, 'diastolik' => 80],
            ['date' => '2024-10-07', 'berat' => 67.5, 'tinggi' => 170, 'sistolik' => 118, 'diastolik' => 79],
            ['date' => '2024-10-12', 'berat' => 67, 'tinggi' => 170, 'sistolik' => 119, 'diastolik' => 80],
            ['date' => '2024-10-17', 'berat' => 66.5, 'tinggi' => 170, 'sistolik' => 121, 'diastolik' => 81],
            ['date' => '2024-10-22', 'berat' => 66, 'tinggi' => 170, 'sistolik' => 120, 'diastolik' => 80],
            ['date' => '2024-10-27', 'berat' => 65.5, 'tinggi' => 170, 'sistolik' => 118, 'diastolik' => 78],
        ];

        foreach ($measurements as $measurement) {
            // Hitung BMI
            $tinggiMeter = $measurement['tinggi'] / 100;
            $bmi = $measurement['berat'] / ($tinggiMeter * $tinggiMeter);

            // Tentukan kategori berdasarkan BMI
            $kategoriId = 2; // Default: Normal
            if ($bmi < 18.5) {
                $kategoriId = 1; // Underweight
            } elseif ($bmi >= 25 && $bmi < 30) {
                $kategoriId = 3; // Overweight
            } elseif ($bmi >= 30) {
                $kategoriId = 4; // Obese
            }

            $ukur = Ukur::create([
                'user_id' => $user->id,
                'kategori_id' => $kategoriId,
                'bmi' => round($bmi, 1),
                'tinggi' => $measurement['tinggi'],
                'berat' => $measurement['berat'],
                'sistolik' => $measurement['sistolik'],
                'diastolik' => $measurement['diastolik'],
            ]);

            // Manipulasi created_at dan updated_at
            $ukur->created_at = Carbon::parse($measurement['date']);
            $ukur->updated_at = Carbon::parse($measurement['date']);
            $ukur->save();
        }

        $this->command->info('Berhasil membuat ' . count($measurements) . ' data pengukuran untuk Sudharma Putra');
    }
}
