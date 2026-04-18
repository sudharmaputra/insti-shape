<?php

use App\Livewire\Dashboard;
use App\Livewire\Informasi\Informasi;
use App\Livewire\Kontak;
use App\Livewire\Monitoring\Dashboard as MonitoringDashboard;
use App\Livewire\Rekomendasi\Rekomendasi;
use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use App\Livewire\Settings\TwoFactor;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('dashboard', Dashboard::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Route::get('monitoring', MonitoringDashboard::class)->name('monitoring.dashboard');
    Route::get('rekomendasi', Rekomendasi::class)->name('rekomendasi');
    Route::get('informasi', Informasi::class)->name('informasi');
    Route::get('kontak', Kontak::class)->name('kontak');

    Route::get('settings/profile', Profile::class)->name('settings.profile');
    Route::get('settings/password', Password::class)->name('settings.password');
    Route::get('settings/appearance', Appearance::class)->name('settings.appearance');

    Route::get('settings/two-factor', TwoFactor::class)
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');
});

require __DIR__ . '/auth.php';
