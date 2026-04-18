<div class="p-4 bg-gray-50 dark:bg-gray-900">
    <!-- Page Header with Welcome Message -->
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Selamat Datang, {{ auth()->user()->name }}! 👋</h1>
        <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Pantau kesehatan dan perkembangan tubuh Anda hari ini</p>
    </div>

    <!-- Quick Stats Overview -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <!-- BMI Card -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md border border-gray-100 dark:border-gray-700 p-6 hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
            <div class="flex items-start justify-between mb-4">
                <div class="flex-shrink-0">
                    <div class="flex justify-center items-center w-14 h-14 rounded-xl bg-gradient-to-br from-green-400 to-emerald-500 shadow-lg shadow-green-500/30">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                </div>
            </div>
            <div class="space-y-3">
                <div>
                    <p class="text-sm font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide mb-2">Body Mass Index</p>
                    <h3 class="text-4xl font-extrabold text-gray-900 dark:text-white mb-1">{{ $latestMeasurement ? $latestMeasurement->bmi : '-' }}</h3>
                </div>
                @if($latestMeasurement)
                <div class="pt-3 border-t border-gray-100 dark:border-gray-700">
                    <span class="inline-flex items-center px-3 py-1.5 rounded-lg text-sm font-semibold
                        @if($latestMeasurement->bmi < 18.5) bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-300
                        @elseif($latestMeasurement->bmi >= 18.5 && $latestMeasurement->bmi < 25) bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300
                        @elseif($latestMeasurement->bmi >= 25 && $latestMeasurement->bmi < 30) bg-orange-100 dark:bg-orange-900/30 text-orange-700 dark:text-orange-300
                        @else bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300
                        @endif">
                        <svg class="w-4 h-4 mr-1.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        {{ $latestMeasurement->kategori->name ?? 'Normal' }}
                    </span>
                </div>
                @endif
            </div>
        </div>

        <!-- Berat Badan Card -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md border border-gray-100 dark:border-gray-700 p-6 hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
            <div class="flex items-start justify-between mb-4">
                <div class="flex-shrink-0">
                    <div class="flex justify-center items-center w-14 h-14 rounded-xl bg-gradient-to-br from-green-400 to-emerald-500 shadow-lg shadow-green-500/30">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path>
                        </svg>
                    </div>
                </div>
            </div>
            <div class="space-y-3">
                <div>
                    <p class="text-sm font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide mb-2">Berat Badan</p>
                    <h3 class="text-4xl font-extrabold text-gray-900 dark:text-white mb-1">{{ $latestMeasurement ? $latestMeasurement->berat : '-' }} <span class="text-2xl font-bold text-gray-500 dark:text-gray-400">kg</span></h3>
                </div>
                <div class="pt-3 border-t border-gray-100 dark:border-gray-700">
                    <span class="inline-flex items-center px-3 py-1.5 rounded-lg text-sm font-semibold bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300">
                        <svg class="w-4 h-4 mr-1.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                        </svg>
                        {{ $totalMeasurements }} pengukuran
                    </span>
                </div>
            </div>
        </div>

        <!-- Tinggi Badan Card -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md border border-gray-100 dark:border-gray-700 p-6 hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
            <div class="flex items-start justify-between mb-4">
                <div class="flex-shrink-0">
                    <div class="flex justify-center items-center w-14 h-14 rounded-xl bg-gradient-to-br from-green-400 to-emerald-500 shadow-lg shadow-green-500/30">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                </div>
            </div>
            <div class="space-y-3">
                <div>
                    <p class="text-sm font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide mb-2">Tinggi Badan</p>
                    <h3 class="text-4xl font-extrabold text-gray-900 dark:text-white mb-1">{{ $latestMeasurement ? $latestMeasurement->tinggi : '-' }} <span class="text-2xl font-bold text-gray-500 dark:text-gray-400">cm</span></h3>
                </div>
                <div class="pt-3 border-t border-gray-100 dark:border-gray-700">
                    <span class="inline-flex items-center px-3 py-1.5 rounded-lg text-sm font-semibold bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300">
                        <svg class="w-4 h-4 mr-1.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        {{ $latestMeasurement ? $latestMeasurement->created_at->format('d M Y') : 'Belum ada data' }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Kalori Hari Ini Card -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md border border-gray-100 dark:border-gray-700 p-6 hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
            <div class="flex items-start justify-between mb-4">
                <div class="flex-shrink-0">
                    <div class="flex justify-center items-center w-14 h-14 rounded-xl bg-gradient-to-br from-green-400 to-emerald-500 shadow-lg shadow-green-500/30">
                        <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z"></path>
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                </div>
            </div>
            <div class="space-y-3">
                <div>
                    <p class="text-sm font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide mb-2">Kalori Hari Ini</p>
                    <h3 class="text-4xl font-extrabold text-gray-900 dark:text-white mb-1">1,850 <span class="text-xl font-bold text-gray-500 dark:text-gray-400">kkal</span></h3>
                </div>
                <div class="pt-3 border-t border-gray-100 dark:border-gray-700">
                    <span class="inline-flex items-center px-3 py-1.5 rounded-lg text-sm font-semibold bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-300">
                        Target: 2,200 kkal
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Weight Progress Chart -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md border border-gray-100 dark:border-gray-700 p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Progress Berat Badan</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">6 bulan terakhir</p>
                </div>
                <button class="text-sm text-green-600 dark:text-green-400 hover:underline font-semibold">Lihat Detail</button>
            </div>
            <div id="weightChart" class="h-64"></div>
        </div>

        <!-- Activity Chart -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md border border-gray-100 dark:border-gray-700 p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Aktivitas Mingguan</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Ringkasan 7 hari terakhir</p>
                </div>
                <button class="text-sm text-green-600 dark:text-green-400 hover:underline font-semibold">Lihat Detail</button>
            </div>
            <div id="activityChart" class="h-64"></div>
        </div>
    </div>

    <!-- Recent Health Records Table -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md border border-gray-100 dark:border-gray-700">
        <!-- Table Header -->
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Riwayat Pemeriksaan Kesehatan</h3>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Data pemeriksaan kesehatan terbaru Anda</p>
        </div>

        <!-- Table Content -->
        <div class="relative overflow-x-auto">
            <table id="health-table" class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                    <tr>
                        <th scope="col" class="px-6 py-3">Tanggal</th>
                        <th scope="col" class="px-6 py-3">Jenis Pemeriksaan</th>
                        <th scope="col" class="px-6 py-3">Hasil</th>
                        <th scope="col" class="px-6 py-3">Status</th>
                        <th scope="col" class="px-6 py-3">Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentMeasurements as $measurement)
                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">
                        <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">{{ $measurement->created_at->format('d M Y') }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="w-8 h-8 rounded-lg bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center mr-3">
                                    <svg class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path>
                                    </svg>
                                </div>
                                <span class="font-medium">Pengukuran Kesehatan</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 font-semibold text-gray-900 dark:text-white">
                            <div>BB: {{ $measurement->berat }} kg</div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">TB: {{ $measurement->tinggi }} cm</div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">BP: {{ $measurement->sistolik }}/{{ $measurement->diastolik }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                @if($measurement->bmi < 18.5) bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300
                                @elseif($measurement->bmi >= 18.5 && $measurement->bmi < 25) bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300
                                @elseif($measurement->bmi >= 25 && $measurement->bmi < 30) bg-orange-100 text-orange-800 dark:bg-orange-900/30 dark:text-orange-300
                                @else bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300
                                @endif">
                                {{ $measurement->kategori->name ?? 'Normal' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-gray-600 dark:text-gray-400">BMI: {{ $measurement->bmi }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">
                            Belum ada data pemeriksaan kesehatan
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@9.0.3"></script>
@endpush

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Weight Progress Chart (Line Chart) with real data
        const weightChartElement = document.getElementById("weightChart");
        if (weightChartElement) {
            const weightChartData = @json($weightChartData);
            const categories = weightChartData.map(item => item.date);
            const weights = weightChartData.map(item => item.weight);

            const weightOptions = {
                series: [{
                    name: 'Berat Badan',
                    data: weights
                }],
                chart: {
                    type: 'line',
                    height: 256,
                    toolbar: {
                        show: false
                    }
                },
                stroke: {
                    curve: 'smooth',
                    width: 3
                },
                markers: {
                    size: 5,
                    colors: ['#10b981'],
                    strokeColors: '#fff',
                    strokeWidth: 2,
                    hover: {
                        size: 7
                    }
                },
                xaxis: {
                    categories: categories,
                    labels: {
                        style: {
                            colors: '#9ca3af',
                            fontSize: '12px'
                        }
                    }
                },
                yaxis: {
                    labels: {
                        style: {
                            colors: '#9ca3af',
                            fontSize: '12px'
                        },
                        formatter: function(val) {
                            return val + " kg"
                        }
                    }
                },
                grid: {
                    borderColor: '#e5e7eb',
                    strokeDashArray: 4
                },
                colors: ['#10b981'],
                tooltip: {
                    y: {
                        formatter: function(val) {
                            return val + " kg"
                        }
                    }
                }
            };

            const weightChart = new ApexCharts(weightChartElement, weightOptions);
            weightChart.render();
        }

        // Activity Chart (Bar Chart)
        const activityChartElement = document.getElementById("activityChart");
        if (activityChartElement) {
            const activityOptions = {
                series: [{
                    name: 'Langkah Kaki',
                    data: [8500, 12000, 9500, 11000, 13500, 10500, 12500]
                }],
                chart: {
                    type: 'bar',
                    height: 256,
                    toolbar: {
                        show: false
                    }
                },
                plotOptions: {
                    bar: {
                        borderRadius: 8,
                        dataLabels: {
                            position: 'top',
                        },
                    }
                },
                dataLabels: {
                    enabled: false
                },
                xaxis: {
                    categories: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
                    labels: {
                        style: {
                            colors: '#9ca3af',
                            fontSize: '12px'
                        }
                    }
                },
                yaxis: {
                    labels: {
                        style: {
                            colors: '#9ca3af',
                            fontSize: '12px'
                        },
                        formatter: function(val) {
                            return (val/1000).toFixed(1) + "k"
                        }
                    }
                },
                grid: {
                    borderColor: '#e5e7eb',
                    strokeDashArray: 4
                },
                colors: ['#10b981'],
                tooltip: {
                    y: {
                        formatter: function(val) {
                            return val.toLocaleString() + " langkah"
                        }
                    }
                }
            };

            const activityChart = new ApexCharts(activityChartElement, activityOptions);
            activityChart.render();
        }

        // DataTable for Health Records
        const tableElement = document.getElementById("health-table");
        if (tableElement && typeof simpleDatatables !== 'undefined') {
            const dataTable = new simpleDatatables.DataTable("#health-table", {
                searchable: true,
                sortable: true,
                perPage: 5,
                perPageSelect: [5, 10, 15, 20],
                labels: {
                    placeholder: "Cari riwayat pemeriksaan...",
                    perPage: "data per halaman",
                    noRows: "Tidak ada data",
                    info: "Menampilkan {start} sampai {end} dari {rows} data"
                }
            });
        }
    });
</script>
