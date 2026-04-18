<x-layouts.app :title="__('Dashboard')">
    <div class="p-4 bg-gray-50 dark:bg-gray-900 min-h-screen">
        <!-- Welcome Header -->
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Selamat Datang, {{ auth()->user()->name }}! 👋</h1>
            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Sudahkah Anda menimbang hari ini? Pantau kesehatan Anda secara rutin</p>
        </div>

        <!-- Main Grid Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- Left Column (2/3) -->
            <div class="lg:col-span-2 space-y-6">

                <!-- Current Measurements Card -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md border border-gray-100 dark:border-gray-700 p-6">
                    <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Hasil Pengukuran Saat Ini</h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <!-- Berat Badan -->
                        <div class="flex items-center p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                            <div class="flex-shrink-0">
                                <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-green-400 to-emerald-500 flex items-center justify-center shadow-lg shadow-green-500/30">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Berat Badan</p>
                                <p class="text-2xl font-bold text-gray-900 dark:text-white">68 <span class="text-sm">kg</span></p>
                            </div>
                        </div>

                        <!-- Tinggi Badan -->
                        <div class="flex items-center p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                            <div class="flex-shrink-0">
                                <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-green-400 to-emerald-500 flex items-center justify-center shadow-lg shadow-green-500/30">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Tinggi Badan</p>
                                <p class="text-2xl font-bold text-gray-900 dark:text-white">175 <span class="text-sm">cm</span></p>
                            </div>
                        </div>

                        <!-- Tekanan Darah -->
                        <div class="flex items-center p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                            <div class="flex-shrink-0">
                                <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-green-400 to-emerald-500 flex items-center justify-center shadow-lg shadow-green-500/30">
                                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Tekanan Darah</p>
                                <p class="text-2xl font-bold text-gray-900 dark:text-white">120/80</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Health Summary Card -->
                <div class="bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl shadow-lg p-6 text-white">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <h3 class="text-xl font-bold mb-2">Ringkasan Kesehatan Anda</h3>
                            <p class="text-green-50 mb-4">BMI Anda saat ini berada dalam kategori normal. Pertahankan pola hidup sehat dengan rutin berolahraga dan menjaga asupan nutrisi.</p>
                            <div class="flex items-center space-x-4">
                                <div>
                                    <p class="text-sm text-green-100">BMI</p>
                                    <p class="text-2xl font-bold">22.4</p>
                                </div>
                                <div class="h-12 w-px bg-green-400"></div>
                                <div>
                                    <p class="text-sm text-green-100">Status</p>
                                    <p class="text-lg font-semibold">Normal</p>
                                </div>
                            </div>
                        </div>
                        <div class="hidden md:block">
                            <svg class="w-24 h-24 text-green-300 opacity-50" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1v-2.065a8.935 8.935 0 00-2-.712V17a1 1 0 001 1z"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- BMI Trend Chart -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md border border-gray-100 dark:border-gray-700 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 dark:text-white">Tren Body Mass Index</h3>
                            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">6 bulan terakhir</p>
                        </div>
                        <div class="flex items-center px-3 py-1.5 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300 rounded-lg text-sm font-semibold">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 5.414V17a1 1 0 11-2 0V5.414L6.707 7.707a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            12% Membaik
                        </div>
                    </div>
                    <div id="bmi-line-chart" class="h-64"></div>
                    <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                        <a href="#" class="inline-flex items-center text-sm font-semibold text-green-600 hover:text-green-700 dark:text-green-400 dark:hover:text-green-300">
                            Lihat Laporan BMI Lengkap
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Bottom Grid: Rekomendasi & Stats -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Rekomendasi Makanan -->
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md border border-gray-100 dark:border-gray-700 p-6">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Rekomendasi Makanan</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">Dapatkan rekomendasi makanan yang sesuai dengan kebutuhan kalori dan nutrisi harian Anda.</p>
                        <ul class="space-y-2 mb-4">
                            <li class="flex items-center text-sm text-gray-700 dark:text-gray-300">
                                <svg class="w-4 h-4 mr-2 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                </svg>
                                Disesuaikan dengan BMI
                            </li>
                            <li class="flex items-center text-sm text-gray-700 dark:text-gray-300">
                                <svg class="w-4 h-4 mr-2 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                </svg>
                                Menu sarapan, makan siang & malam
                            </li>
                            <li class="flex items-center text-sm text-gray-700 dark:text-gray-300">
                                <svg class="w-4 h-4 mr-2 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                </svg>
                                Informasi kalori & nutrisi
                            </li>
                        </ul>
                        <a href="{{ route('rekomendasi') }}" class="inline-flex items-center justify-center w-full px-5 py-2.5 text-sm font-semibold text-white bg-gradient-to-br from-green-400 to-emerald-500 hover:from-green-500 hover:to-emerald-600 rounded-lg shadow-lg shadow-green-500/30 transition-all duration-300">
                            Lihat Rekomendasi
                            <svg class="w-4 h-4 ml-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                            </svg>
                        </a>
                    </div>

                    <!-- Activity Chart -->
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md border border-gray-100 dark:border-gray-700 p-6">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Aktivitas Mingguan</h3>
                        <div id="column-chart" class="h-64"></div>
                    </div>
                </div>

            </div>

            <!-- Right Column (1/3) -->
            <div class="space-y-6">

                <!-- Health Tips Card -->
                <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg p-6 text-white">
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1v-2.065a8.935 8.935 0 00-2-.712V17a1 1 0 001 1z"></path>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-xl font-bold mb-2">Tips Kesehatan Hari Ini</h3>
                            <p class="text-blue-50 text-sm mb-4">Minum air putih minimal 8 gelas sehari untuk menjaga hidrasi tubuh dan melancarkan metabolisme.</p>
                            <a href="{{ route('informasi') }}" class="inline-block text-white bg-white/20 hover:bg-white/30 backdrop-blur-sm font-medium rounded-lg text-sm px-4 py-2 transition-colors">
                                Lihat Tips Lainnya
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Recent Measurements Table -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md border border-gray-100 dark:border-gray-700 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white">Pengukuran Terakhir</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Riwayat 5 pengukuran terbaru</p>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                <tr>
                                    <th class="px-4 py-3 text-left">Tanggal</th>
                                    <th class="px-4 py-3 text-left">Berat</th>
                                    <th class="px-4 py-3 text-left">BMI</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="px-4 py-3 text-gray-900 dark:text-white font-medium">25 Jan</td>
                                    <td class="px-4 py-3 text-gray-600 dark:text-gray-400">68 kg</td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300">
                                            22.4
                                        </span>
                                    </td>
                                </tr>
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="px-4 py-3 text-gray-900 dark:text-white font-medium">20 Jan</td>
                                    <td class="px-4 py-3 text-gray-600 dark:text-gray-400">68.5 kg</td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300">
                                            22.6
                                        </span>
                                    </td>
                                </tr>
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="px-4 py-3 text-gray-900 dark:text-white font-medium">15 Jan</td>
                                    <td class="px-4 py-3 text-gray-600 dark:text-gray-400">69 kg</td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300">
                                            22.8
                                        </span>
                                    </td>
                                </tr>
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="px-4 py-3 text-gray-900 dark:text-white font-medium">10 Jan</td>
                                    <td class="px-4 py-3 text-gray-600 dark:text-gray-400">70 kg</td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300">
                                            23.1
                                        </span>
                                    </td>
                                </tr>
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="px-4 py-3 text-gray-900 dark:text-white font-medium">05 Jan</td>
                                    <td class="px-4 py-3 text-gray-600 dark:text-gray-400">71 kg</td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300">
                                            23.4
                                        </span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">
                        <a href="#" class="inline-flex items-center justify-center w-full px-4 py-2 text-sm font-semibold text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600 dark:hover:bg-gray-600 transition-colors">
                            Lihat Semua Riwayat
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // BMI Line Chart
            const bmiOptions = {
                chart: {
                    type: "area",
                    height: 256,
                    fontFamily: "Inter, sans-serif",
                    toolbar: {
                        show: false
                    },
                    dropShadow: {
                        enabled: false
                    },
                },
                series: [{
                    name: "BMI",
                    data: [24.8, 25.3, 23.9, 22.5, 23.7, 22.4],
                    color: "#10b981",
                }],
                xaxis: {
                    categories: ["Agu", "Sep", "Okt", "Nov", "Des", "Jan"],
                    labels: {
                        style: {
                            colors: "#9ca3af",
                            fontSize: "12px"
                        },
                    },
                    axisBorder: {
                        show: false
                    },
                    axisTicks: {
                        show: false
                    },
                },
                yaxis: {
                    min: 20,
                    max: 28,
                    labels: {
                        style: {
                            colors: "#9ca3af",
                            fontSize: "12px"
                        },
                    },
                },
                grid: {
                    strokeDashArray: 4,
                    borderColor: "#e5e7eb",
                },
                stroke: {
                    width: 3,
                    curve: "smooth",
                },
                markers: {
                    size: 5,
                    colors: ["#10b981"],
                    strokeColors: "#fff",
                    strokeWidth: 2,
                },
                dataLabels: {
                    enabled: false
                },
                fill: {
                    type: "gradient",
                    gradient: {
                        shadeIntensity: 1,
                        opacityFrom: 0.4,
                        opacityTo: 0,
                        stops: [0, 90, 100],
                    },
                },
                tooltip: {
                    enabled: true,
                    y: {
                        formatter: function(value) {
                            return value.toFixed(1) + " BMI";
                        },
                    },
                },
            };

            const bmiChartElement = document.querySelector("#bmi-line-chart");
            if (bmiChartElement && typeof ApexCharts !== 'undefined') {
                const bmiChart = new ApexCharts(bmiChartElement, bmiOptions);
                bmiChart.render();
            }

            // Activity Column Chart
            const activityOptions = {
                colors: ["#10b981"],
                series: [{
                    name: "Langkah Kaki",
                    color: "#10b981",
                    data: [
                        { x: "Sen", y: 8500 },
                        { x: "Sel", y: 12200 },
                        { x: "Rab", y: 9300 },
                        { x: "Kam", y: 11000 },
                        { x: "Jum", y: 13500 },
                        { x: "Sab", y: 10200 },
                        { x: "Min", y: 7800 },
                    ],
                }],
                chart: {
                    type: "bar",
                    height: 256,
                    fontFamily: "Inter, sans-serif",
                    toolbar: {
                        show: false,
                    },
                },
                plotOptions: {
                    bar: {
                        horizontal: false,
                        columnWidth: "70%",
                        borderRadiusApplication: "end",
                        borderRadius: 8,
                    },
                },
                tooltip: {
                    shared: true,
                    intersect: false,
                    y: {
                        formatter: function(val) {
                            return val.toLocaleString() + " langkah";
                        },
                    },
                },
                states: {
                    hover: {
                        filter: {
                            type: "darken",
                            value: 0.9,
                        },
                    },
                },
                stroke: {
                    show: true,
                    width: 0,
                    colors: ["transparent"],
                },
                grid: {
                    show: false,
                    strokeDashArray: 4,
                },
                dataLabels: {
                    enabled: false,
                },
                legend: {
                    show: false,
                },
                xaxis: {
                    labels: {
                        style: {
                            colors: "#9ca3af",
                            fontSize: "12px"
                        }
                    },
                    axisBorder: {
                        show: false,
                    },
                    axisTicks: {
                        show: false,
                    },
                },
                yaxis: {
                    show: false,
                },
                fill: {
                    opacity: 1,
                },
            };

            const activityChartElement = document.getElementById("column-chart");
            if (activityChartElement && typeof ApexCharts !== 'undefined') {
                const activityChart = new ApexCharts(activityChartElement, activityOptions);
                activityChart.render();
            }
        });
    </script>
</x-layouts.app>
