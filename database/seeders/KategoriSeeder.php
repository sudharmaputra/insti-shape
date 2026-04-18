<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategoris = [
            [
                'name' => 'Underweight',
                'tips' => 'Tingkatkan asupan kalori dengan makanan bergizi tinggi seperti kacang-kacangan, alpukat, dan protein tanpa lemak. Konsultasikan dengan ahli gizi untuk program penambahan berat badan yang sehat.',
            ],
            [
                'name' => 'Normal',
                'tips' => 'Pertahankan pola makan seimbang dan rutin berolahraga. Konsumsi berbagai jenis makanan dari semua kelompok makanan dan tetap aktif secara fisik minimal 30 menit per hari.',
            ],
            [
                'name' => 'Overweight',
                'tips' => 'Kurangi asupan kalori dengan memilih makanan rendah lemak dan tinggi serat. Tingkatkan aktivitas fisik menjadi 45-60 menit per hari dan hindari makanan olahan serta minuman manis.',
            ],
            [
                'name' => 'Obese',
                'tips' => 'Konsultasikan dengan dokter untuk program penurunan berat badan yang aman. Fokus pada perubahan gaya hidup jangka panjang dengan diet seimbang, olahraga teratur, dan dukungan profesional kesehatan.',
            ],
        ];

        foreach ($kategoris as $kategori) {
            Kategori::create($kategori);
        }
    }
}
