<div class="p-4 bg-gray-50 dark:bg-gray-900">
    <!-- Page Header -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Rekomendasi Makanan</h1>
        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Dapatkan rekomendasi makanan sehat berdasarkan kebutuhan kalori Anda</p>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Form Input Section (Left) -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md border border-gray-100 dark:border-gray-700 p-6">
            <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Input Data Anda</h2>

            <form wire:submit.prevent="calculate" class="space-y-4">
                <!-- Checkbox untuk data terkini -->
                <div class="flex items-center">
                    <input wire:model="useLatestData" type="checkbox" id="useLatestData" class="w-4 h-4 text-green-600 bg-gray-100 border-gray-300 rounded focus:ring-green-500 dark:focus:ring-green-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                    <label for="useLatestData" class="ml-2 text-sm font-medium text-gray-700 dark:text-gray-300">Apakah kamu ingin menggunakan data yang terkini yang disimpan di akun?</label>
                </div>

                <!-- Gender Selection -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Jenis Kelamin</label>
                    <div class="flex gap-4">
                        <div class="flex items-center">
                            <input wire:model="gender" type="radio" id="male" name="gender" value="male" class="w-4 h-4 text-green-600 bg-gray-100 border-gray-300 focus:ring-green-500 dark:focus:ring-green-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                            <label for="male" class="ml-2 text-sm font-medium text-gray-700 dark:text-gray-300">Laki-Laki</label>
                        </div>
                        <div class="flex items-center">
                            <input wire:model="gender" type="radio" id="female" name="gender" value="female" class="w-4 h-4 text-green-600 bg-gray-100 border-gray-300 focus:ring-green-500 dark:focus:ring-green-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                            <label for="female" class="ml-2 text-sm font-medium text-gray-700 dark:text-gray-300">Perempuan</label>
                        </div>
                    </div>
                </div>

                <!-- Input Usia -->
                <div>
                    <label for="age" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Usia (tahun)</label>
                    <input wire:model="age" type="number" id="age" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-green-500 dark:focus:border-green-500" placeholder="25" required>
                </div>

                <!-- Input Berat Badan -->
                <div>
                    <label for="weight" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Berat Badan (kg)</label>
                    <input wire:model="weight" type="number" id="weight" step="0.1" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-green-500 dark:focus:border-green-500" placeholder="Berat badan" required>
                </div>

                <!-- Input Tinggi Badan -->
                <div>
                    <label for="height" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Tinggi Badan (cm)</label>
                    <input wire:model="height" type="number" id="height" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-green-500 dark:focus:border-green-500" placeholder="170" required>
                </div>

                <!-- Dropdown Aktivitas Harian -->
                <div>
                    <label for="activity" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Aktivitas Harian</label>
                    <select wire:model="activity" id="activity" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-green-500 dark:focus:border-green-500" required>
                        <option value="">Pilih aktivitas</option>
                        <option value="1.2">Sangat Ringan (tidak berolahraga)</option>
                        <option value="1.375">Ringan (olahraga 1-3 hari/minggu)</option>
                        <option value="1.55">Sedang (olahraga 3-5 hari/minggu)</option>
                        <option value="1.725">Berat (olahraga 6-7 hari/minggu)</option>
                        <option value="1.9">Sangat Berat (atlet profesional)</option>
                    </select>
                </div>

                <!-- Tombol Hitung -->
                <button type="submit" class="w-full text-white bg-gradient-to-br from-green-400 to-emerald-500 hover:from-green-500 hover:to-emerald-600 focus:ring-4 focus:outline-none focus:ring-green-300 font-semibold rounded-lg text-sm px-5 py-3 text-center dark:focus:ring-green-800 shadow-lg shadow-green-500/30 transition-all duration-300">
                    Hitung Rekomendasi
                </button>
            </form>
        </div>

        <!-- Result Panel (Right) -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md border border-gray-100 dark:border-gray-700 p-6">
            <div class="bg-gradient-to-br from-green-50 to-emerald-50 dark:from-green-900/20 dark:to-emerald-900/20 border border-green-200 dark:border-green-700 rounded-xl p-6">
                <h2 class="text-lg font-bold text-green-900 dark:text-green-100 mb-4">Hasil Perhitungan Rekomendasi</h2>

                @if(isset($calculated) && $calculated)
                    <div class="space-y-4">
                        <!-- BMI Display -->
                        <div class="bg-white dark:bg-gray-800 rounded-lg p-4 shadow-sm">
                            <p class="text-sm font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide mb-1">Body Mass Index (BMI)</p>
                            <h3 class="text-3xl font-extrabold text-gray-900 dark:text-white">{{ number_format($bmi ?? 0, 2) }}</h3>
                            <p class="text-sm text-green-600 dark:text-green-400 mt-1">{{ $bmiCategory ?? '-' }}</p>
                        </div>

                        <!-- Kalori Harian Display -->
                        <div class="bg-white dark:bg-gray-800 rounded-lg p-4 shadow-sm">
                            <p class="text-sm font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide mb-1">Kalori Harian yang Disarankan</p>
                            <h3 class="text-3xl font-extrabold text-gray-900 dark:text-white">{{ number_format($dailyCalories ?? 0, 0) }} <span class="text-xl font-bold text-gray-500 dark:text-gray-400">kkal</span></h3>
                        </div>
                    </div>
                @else
                    <div class="text-center py-8">
                        <svg class="w-16 h-16 mx-auto text-gray-300 dark:text-gray-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                        </svg>
                        <p class="text-gray-500 dark:text-gray-400">Isi form dan klik tombol "Hitung Rekomendasi" untuk melihat hasil</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Food Recommendations Section -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md border border-gray-100 dark:border-gray-700 p-6">
        <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-6">Rekomendasi Makanan Harian</h2>

        <div class="space-y-8">
            <!-- Makan Pagi -->
            <div>
                <div class="flex items-center mb-4">
                    <div class="flex justify-center items-center w-10 h-10 rounded-lg bg-gradient-to-br from-green-400 to-emerald-500 shadow-lg shadow-green-500/30 mr-3">
                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3zM16 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM6.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Makan Pagi</h3>
                </div>

                <!-- Food Items -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                    <!-- Nasi Goreng -->
                    <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 hover:shadow-md transition-shadow">
                        <div class="flex items-start justify-between mb-2">
                            <h4 class="font-semibold text-gray-900 dark:text-white">Nasi Goreng</h4>
                            <button class="text-gray-400 hover:text-green-500 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                </svg>
                            </button>
                        </div>
                        <p class="text-sm font-bold text-green-600 dark:text-green-400 mb-2">168 kkal/100 gram</p>
                        <div class="text-xs text-gray-600 dark:text-gray-400 space-y-1">
                            <p>Protein: 6,3g</p>
                            <p>Lemak: 6,23g</p>
                            <p>Karbohidrat: 21,06g</p>
                        </div>
                    </div>

                    <!-- Mie Telur -->
                    <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 hover:shadow-md transition-shadow">
                        <div class="flex items-start justify-between mb-2">
                            <h4 class="font-semibold text-gray-900 dark:text-white">Mie Telur</h4>
                            <button class="text-gray-400 hover:text-green-500 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                </svg>
                            </button>
                        </div>
                        <p class="text-sm font-bold text-green-600 dark:text-green-400 mb-2">168 kkal/100 gram</p>
                        <div class="text-xs text-gray-600 dark:text-gray-400 space-y-1">
                            <p>Protein: 6,3g</p>
                            <p>Lemak: 6,23g</p>
                            <p>Karbohidrat: 21,06g</p>
                        </div>
                    </div>

                    <!-- Roti Gandum + Telur -->
                    <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 hover:shadow-md transition-shadow">
                        <div class="flex items-start justify-between mb-2">
                            <h4 class="font-semibold text-gray-900 dark:text-white">Roti Gandum + Telur</h4>
                            <button class="text-gray-400 hover:text-green-500 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                </svg>
                            </button>
                        </div>
                        <p class="text-sm font-bold text-green-600 dark:text-green-400 mb-2">245 kkal/100 gram</p>
                        <div class="text-xs text-gray-600 dark:text-gray-400 space-y-1">
                            <p>Protein: 12,5g</p>
                            <p>Lemak: 8,4g</p>
                            <p>Karbohidrat: 28,3g</p>
                        </div>
                    </div>

                    <!-- Bubur Ayam -->
                    <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 hover:shadow-md transition-shadow">
                        <div class="flex items-start justify-between mb-2">
                            <h4 class="font-semibold text-gray-900 dark:text-white">Bubur Ayam</h4>
                            <button class="text-gray-400 hover:text-green-500 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                </svg>
                            </button>
                        </div>
                        <p class="text-sm font-bold text-green-600 dark:text-green-400 mb-2">150 kkal/100 gram</p>
                        <div class="text-xs text-gray-600 dark:text-gray-400 space-y-1">
                            <p>Protein: 5,8g</p>
                            <p>Lemak: 3,2g</p>
                            <p>Karbohidrat: 24,1g</p>
                        </div>
                    </div>

                    <!-- Oatmeal + Pisang -->
                    <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 hover:shadow-md transition-shadow">
                        <div class="flex items-start justify-between mb-2">
                            <h4 class="font-semibold text-gray-900 dark:text-white">Oatmeal + Pisang</h4>
                            <button class="text-gray-400 hover:text-green-500 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                </svg>
                            </button>
                        </div>
                        <p class="text-sm font-bold text-green-600 dark:text-green-400 mb-2">195 kkal/100 gram</p>
                        <div class="text-xs text-gray-600 dark:text-gray-400 space-y-1">
                            <p>Protein: 6,2g</p>
                            <p>Lemak: 3,8g</p>
                            <p>Karbohidrat: 35,7g</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Makan Siang -->
            <div>
                <div class="flex items-center mb-4">
                    <div class="flex justify-center items-center w-10 h-10 rounded-lg bg-gradient-to-br from-green-400 to-emerald-500 shadow-lg shadow-green-500/30 mr-3">
                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Makan Siang</h3>
                </div>

                <!-- Food Items -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                    <!-- Nasi Goreng -->
                    <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 hover:shadow-md transition-shadow">
                        <div class="flex items-start justify-between mb-2">
                            <h4 class="font-semibold text-gray-900 dark:text-white">Nasi Goreng</h4>
                            <button class="text-gray-400 hover:text-green-500 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                </svg>
                            </button>
                        </div>
                        <p class="text-sm font-bold text-green-600 dark:text-green-400 mb-2">168 kkal/100 gram</p>
                        <div class="text-xs text-gray-600 dark:text-gray-400 space-y-1">
                            <p>Protein: 6,3g</p>
                            <p>Lemak: 6,23g</p>
                            <p>Karbohidrat: 21,06g</p>
                        </div>
                    </div>

                    <!-- Mie Telur -->
                    <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 hover:shadow-md transition-shadow">
                        <div class="flex items-start justify-between mb-2">
                            <h4 class="font-semibold text-gray-900 dark:text-white">Mie Telur</h4>
                            <button class="text-gray-400 hover:text-green-500 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                </svg>
                            </button>
                        </div>
                        <p class="text-sm font-bold text-green-600 dark:text-green-400 mb-2">168 kkal/100 gram</p>
                        <div class="text-xs text-gray-600 dark:text-gray-400 space-y-1">
                            <p>Protein: 4,54g</p>
                            <p>Lemak: 2,07g</p>
                            <p>Karbohidrat: 21,06g</p>
                        </div>
                    </div>

                    <!-- Nasi Putih + Ayam Bakar -->
                    <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 hover:shadow-md transition-shadow">
                        <div class="flex items-start justify-between mb-2">
                            <h4 class="font-semibold text-gray-900 dark:text-white">Nasi Putih + Ayam Bakar</h4>
                            <button class="text-gray-400 hover:text-green-500 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                </svg>
                            </button>
                        </div>
                        <p class="text-sm font-bold text-green-600 dark:text-green-400 mb-2">285 kkal/100 gram</p>
                        <div class="text-xs text-gray-600 dark:text-gray-400 space-y-1">
                            <p>Protein: 18,2g</p>
                            <p>Lemak: 5,8g</p>
                            <p>Karbohidrat: 38,5g</p>
                        </div>
                    </div>

                    <!-- Gado-Gado -->
                    <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 hover:shadow-md transition-shadow">
                        <div class="flex items-start justify-between mb-2">
                            <h4 class="font-semibold text-gray-900 dark:text-white">Gado-Gado</h4>
                            <button class="text-gray-400 hover:text-green-500 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                </svg>
                            </button>
                        </div>
                        <p class="text-sm font-bold text-green-600 dark:text-green-400 mb-2">220 kkal/100 gram</p>
                        <div class="text-xs text-gray-600 dark:text-gray-400 space-y-1">
                            <p>Protein: 8,5g</p>
                            <p>Lemak: 12,3g</p>
                            <p>Karbohidrat: 18,7g</p>
                        </div>
                    </div>

                    <!-- Soto Ayam -->
                    <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 hover:shadow-md transition-shadow">
                        <div class="flex items-start justify-between mb-2">
                            <h4 class="font-semibold text-gray-900 dark:text-white">Soto Ayam</h4>
                            <button class="text-gray-400 hover:text-green-500 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                </svg>
                            </button>
                        </div>
                        <p class="text-sm font-bold text-green-600 dark:text-green-400 mb-2">178 kkal/100 gram</p>
                        <div class="text-xs text-gray-600 dark:text-gray-400 space-y-1">
                            <p>Protein: 12,4g</p>
                            <p>Lemak: 6,1g</p>
                            <p>Karbohidrat: 15,8g</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Makan Malam -->
            <div>
                <div class="flex items-center mb-4">
                    <div class="flex justify-center items-center w-10 h-10 rounded-lg bg-gradient-to-br from-green-400 to-emerald-500 shadow-lg shadow-green-500/30 mr-3">
                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM4.332 8.027a6.012 6.012 0 011.912-2.706C6.512 5.73 6.974 6 7.5 6A1.5 1.5 0 019 7.5V8a2 2 0 004 0 2 2 0 011.523-1.943A5.977 5.977 0 0116 10c0 .34-.028.675-.083 1H15a2 2 0 00-2 2v.878A2.25 2.25 0 0110.75 16h-1.5A2.25 2.25 0 017 13.878V13a2 2 0 00-2-2v-.025c-.163-.512-.398-1.002-.668-1.948z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Makan Malam</h3>
                </div>

                <!-- Food Items -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                    <!-- Nasi Goreng -->
                    <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 hover:shadow-md transition-shadow">
                        <div class="flex items-start justify-between mb-2">
                            <h4 class="font-semibold text-gray-900 dark:text-white">Nasi Goreng</h4>
                            <button class="text-gray-400 hover:text-green-500 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                </svg>
                            </button>
                        </div>
                        <p class="text-sm font-bold text-green-600 dark:text-green-400 mb-2">168 kkal/100 gram</p>
                        <div class="text-xs text-gray-600 dark:text-gray-400 space-y-1">
                            <p>Protein: 6,3g</p>
                            <p>Lemak: 6,23g</p>
                            <p>Karbohidrat: 21,06g</p>
                        </div>
                    </div>

                    <!-- Pecel Lele -->
                    <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 hover:shadow-md transition-shadow">
                        <div class="flex items-start justify-between mb-2">
                            <h4 class="font-semibold text-gray-900 dark:text-white">Pecel Lele</h4>
                            <button class="text-gray-400 hover:text-green-500 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                </svg>
                            </button>
                        </div>
                        <p class="text-sm font-bold text-green-600 dark:text-green-400 mb-2">210 kkal/100 gram</p>
                        <div class="text-xs text-gray-600 dark:text-gray-400 space-y-1">
                            <p>Protein: 14,2g</p>
                            <p>Lemak: 8,5g</p>
                            <p>Karbohidrat: 16,8g</p>
                        </div>
                    </div>

                    <!-- Sayur Asem + Tempe -->
                    <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 hover:shadow-md transition-shadow">
                        <div class="flex items-start justify-between mb-2">
                            <h4 class="font-semibold text-gray-900 dark:text-white">Sayur Asem + Tempe</h4>
                            <button class="text-gray-400 hover:text-green-500 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                </svg>
                            </button>
                        </div>
                        <p class="text-sm font-bold text-green-600 dark:text-green-400 mb-2">145 kkal/100 gram</p>
                        <div class="text-xs text-gray-600 dark:text-gray-400 space-y-1">
                            <p>Protein: 9,1g</p>
                            <p>Lemak: 5,2g</p>
                            <p>Karbohidrat: 14,3g</p>
                        </div>
                    </div>

                    <!-- Nasi Putih + Ikan Bakar -->
                    <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 hover:shadow-md transition-shadow">
                        <div class="flex items-start justify-between mb-2">
                            <h4 class="font-semibold text-gray-900 dark:text-white">Nasi Putih + Ikan Bakar</h4>
                            <button class="text-gray-400 hover:text-green-500 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                </svg>
                            </button>
                        </div>
                        <p class="text-sm font-bold text-green-600 dark:text-green-400 mb-2">265 kkal/100 gram</p>
                        <div class="text-xs text-gray-600 dark:text-gray-400 space-y-1">
                            <p>Protein: 19,5g</p>
                            <p>Lemak: 4,2g</p>
                            <p>Karbohidrat: 38,1g</p>
                        </div>
                    </div>

                    <!-- Sup Sayuran -->
                    <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 hover:shadow-md transition-shadow">
                        <div class="flex items-start justify-between mb-2">
                            <h4 class="font-semibold text-gray-900 dark:text-white">Sup Sayuran</h4>
                            <button class="text-gray-400 hover:text-green-500 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                </svg>
                            </button>
                        </div>
                        <p class="text-sm font-bold text-green-600 dark:text-green-400 mb-2">95 kkal/100 gram</p>
                        <div class="text-xs text-gray-600 dark:text-gray-400 space-y-1">
                            <p>Protein: 3,8g</p>
                            <p>Lemak: 2,1g</p>
                            <p>Karbohidrat: 15,6g</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>