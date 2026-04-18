<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-gradient-to-br from-green-50 to-emerald-50 dark:from-gray-900 dark:to-gray-800 antialiased">
        <div class="relative grid min-h-screen flex-col items-center justify-center px-4 sm:px-6 lg:max-w-none lg:grid-cols-2 lg:px-0">
            <!-- Left Side - Branding & Info -->
            <div class="relative hidden h-full flex-col bg-gradient-to-br from-green-600 to-emerald-600 p-10 text-white lg:flex">
                <div class="absolute inset-0 bg-gradient-to-br from-green-600 to-emerald-600"></div>

                <!-- Logo & Brand -->
                <a href="{{ route('home') }}" class="relative z-20 flex items-center text-2xl font-bold" wire:navigate>
                    <img src="{{url('/logo.png')}}" class="h-10 w-10 mr-3" alt="InstiShape Logo" />
                    InstiShape
                </a>

                <!-- Center Content -->
                <div class="relative z-20 my-auto">
                    <div class="space-y-6">
                        <h2 class="text-4xl font-bold">Pantau Kesehatan BMI Anda</h2>
                        <p class="text-xl text-green-50">
                            Kelola berat badan ideal dengan mudah. Dapatkan rekomendasi personal dan capai target kesehatan Anda.
                        </p>

                        <!-- Features -->
                        <div class="space-y-4 pt-8">
                            <div class="flex items-start gap-3">
                                <div class="flex-shrink-0 w-6 h-6 bg-white/20 rounded-full flex items-center justify-center mt-1">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-lg">Tracking BMI Otomatis</h3>
                                    <p class="text-green-50 text-sm">Monitor perubahan berat badan dengan grafik yang mudah dipahami</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <div class="flex-shrink-0 w-6 h-6 bg-white/20 rounded-full flex items-center justify-center mt-1">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-lg">Rekomendasi Personal</h3>
                                    <p class="text-green-50 text-sm">Dapatkan saran diet dan olahraga sesuai kondisi Anda</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <div class="flex-shrink-0 w-6 h-6 bg-white/20 rounded-full flex items-center justify-center mt-1">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-lg">Artikel Kesehatan</h3>
                                    <p class="text-green-50 text-sm">Akses tips dan panduan untuk hidup lebih sehat</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer Quote -->
                <div class="relative z-20 mt-auto">
                    <blockquote class="space-y-2 border-l-4 border-white/30 pl-4">
                        <p class="text-lg italic">"Kesehatan adalah kekayaan sejati, bukan emas atau perak."</p>
                        <footer class="text-sm text-green-100">— Mahatma Gandhi</footer>
                    </blockquote>
                </div>
            </div>

            <!-- Right Side - Form -->
            <div class="w-full lg:p-8">
                <div class="mx-auto flex w-full flex-col justify-center space-y-6 sm:w-[400px]">
                    <!-- Mobile Logo -->
                    <a href="{{ route('home') }}" class="z-20 flex flex-col items-center gap-3 font-medium lg:hidden" wire:navigate>
                        <img src="{{url('/logo.png')}}" class="h-12 w-12" alt="InstiShape Logo" />
                        <span class="text-2xl font-bold bg-gradient-to-r from-green-600 to-emerald-600 bg-clip-text text-transparent">
                            InstiShape
                        </span>
                    </a>

                    <!-- Form Content -->
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-8">
                        {{ $slot }}
                    </div>

                    <!-- Back to Home -->
                    <div class="text-center">
                        <a href="{{ route('home') }}" class="text-sm text-gray-600 dark:text-gray-400 hover:text-green-600 dark:hover:text-green-400 transition-colors" wire:navigate>
                            ← Kembali ke Beranda
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @fluxScripts
    </body>
</html>
