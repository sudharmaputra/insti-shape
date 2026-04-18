<div class="p-4 bg-gray-50 dark:bg-[#1f2937]">
    <!-- Page Header -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Pengaturan Akun</h1>
        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Kelola informasi profil dan keamanan akun Anda</p>
    </div>

    <!-- Tab Navigation -->
    <div class="mb-6">
        <div class="border-b border-gray-200 dark:border-gray-700">
            <ul class="flex flex-wrap -mb-px text-sm font-medium text-center" role="tablist">
                <li class="mr-2" role="presentation">
                    <button
                        class="inline-block p-4 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300"
                        id="profile-tab"
                        data-tabs-target="#profile-content"
                        type="button"
                        role="tab"
                        aria-controls="profile-content"
                        aria-selected="true">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                            </svg>
                            Profil
                        </div>
                    </button>
                </li>
                <li class="mr-2" role="presentation">
                    <button
                        class="inline-block p-4 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300"
                        id="password-tab"
                        data-tabs-target="#password-content"
                        type="button"
                        role="tab"
                        aria-controls="password-content"
                        aria-selected="false">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path>
                            </svg>
                            Keamanan
                        </div>
                    </button>
                </li>
                <li role="presentation">
                    <button
                        class="inline-block p-4 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300"
                        id="account-tab"
                        data-tabs-target="#account-content"
                        type="button"
                        role="tab"
                        aria-controls="account-content"
                        aria-selected="false">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M11.49 3.17c-.38-1.56-2.6-1.56-2.98 0a1.532 1.532 0 01-2.286.948c-1.372-.836-2.942.734-2.106 2.106.54.886.061 2.042-.947 2.287-1.561.379-1.561 2.6 0 2.978a1.532 1.532 0 01.947 2.287c-.836 1.372.734 2.942 2.106 2.106a1.532 1.532 0 012.287.947c.379 1.561 2.6 1.561 2.978 0a1.533 1.533 0 012.287-.947c1.372.836 2.942-.734 2.106-2.106a1.533 1.533 0 01.947-2.287c1.561-.379 1.561-2.6 0-2.978a1.532 1.532 0 01-.947-2.287c.836-1.372-.734-2.942-2.106-2.106a1.532 1.532 0 01-2.287-.947zM10 13a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd"></path>
                            </svg>
                            Akun
                        </div>
                    </button>
                </li>
            </ul>
        </div>
    </div>

    <!-- Tab Content -->
    <div id="tabContent">

        <!-- Profile Tab Content -->
        <div class="hidden" id="profile-content" role="tabpanel" aria-labelledby="profile-tab">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <!-- Profile Photo Section -->
                <div class="lg:col-span-1">
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md border border-gray-100 dark:border-gray-700 p-6">
                        <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Foto Profil</h2>

                        <div class="flex flex-col items-center">
                            <!-- Profile Photo Display -->
                            <div class="relative mb-4">
                                @if(auth()->user()->url_photo)
                                    <img src="{{ auth()->user()->url_photo }}" alt="Profile Photo" class="w-32 h-32 rounded-full object-cover border-4 border-green-500 shadow-lg">
                                @else
                                    <div class="w-32 h-32 rounded-full bg-gradient-to-br from-green-400 to-emerald-500 flex items-center justify-center border-4 border-green-500 shadow-lg">
                                        <span class="text-4xl font-bold text-white">{{ auth()->user()->initials() }}</span>
                                    </div>
                                @endif
                            </div>

                            <!-- Upload Photo Button -->
                            <div class="w-full">
                                <label for="photo-upload" class="flex items-center justify-center w-full px-4 py-2.5 text-sm font-semibold text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600 dark:hover:bg-gray-600 cursor-pointer transition-colors">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    Pilih Foto
                                </label>
                                <input id="photo-upload" type="file" wire:model="photo" class="hidden" accept="image/*">
                            </div>

                            <p class="mt-2 text-xs text-gray-500 dark:text-gray-400 text-center">
                                JPG, PNG atau GIF (Max. 2MB)
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Profile Information Form -->
                <div class="lg:col-span-2">
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md border border-gray-100 dark:border-gray-700 p-6">
                        <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-6">Informasi Pribadi</h2>

                        <form wire:submit="updateProfileInformation" class="space-y-5">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <!-- Name -->
                                <div>
                                    <label for="name" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                                        Nama Lengkap <span class="text-red-500">*</span>
                                    </label>
                                    <input
                                        wire:model="name"
                                        type="text"
                                        id="name"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-3 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-green-500 dark:focus:border-green-500"
                                        placeholder="Masukkan nama lengkap"
                                        required>
                                    @error('name') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
                                </div>

                                <!-- Email -->
                                <div>
                                    <label for="email" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                                        Email <span class="text-red-500">*</span>
                                    </label>
                                    <input
                                        wire:model="email"
                                        type="email"
                                        id="email"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-3 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-green-500 dark:focus:border-green-500"
                                        placeholder="email@example.com"
                                        required>
                                    @error('email') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            @if (auth()->user() instanceof \Illuminate\Contracts\Auth\MustVerifyEmail &&! auth()->user()->hasVerifiedEmail())
                                <div class="p-3 bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg">
                                    <p class="text-sm text-yellow-800 dark:text-yellow-200">
                                        Email Anda belum diverifikasi.
                                        <button type="button" wire:click.prevent="resendVerificationNotification" class="font-semibold underline hover:no-underline">
                                            Klik di sini untuk mengirim ulang email verifikasi.
                                        </button>
                                    </p>
                                    @if (session('status') === 'verification-link-sent')
                                        <p class="mt-2 text-sm font-medium text-green-600 dark:text-green-400">
                                            Link verifikasi baru telah dikirim ke email Anda.
                                        </p>
                                    @endif
                                </div>
                            @endif

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <!-- Gender -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                                        Jenis Kelamin
                                    </label>
                                    <div class="flex gap-4">
                                        <div class="flex items-center">
                                            <input
                                                wire:model="gender"
                                                id="gender-male"
                                                type="radio"
                                                value="Laki-Laki"
                                                class="w-4 h-4 text-green-600 bg-gray-100 border-gray-300 focus:ring-green-500 dark:focus:ring-green-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                                            <label for="gender-male" class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-300">Laki-Laki</label>
                                        </div>
                                        <div class="flex items-center">
                                            <input
                                                wire:model="gender"
                                                id="gender-female"
                                                type="radio"
                                                value="Perempuan"
                                                class="w-4 h-4 text-green-600 bg-gray-100 border-gray-300 focus:ring-green-500 dark:focus:ring-green-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                                            <label for="gender-female" class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-300">Perempuan</label>
                                        </div>
                                    </div>
                                    @error('gender') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
                                </div>

                                <!-- Tanggal Lahir -->
                                <div>
                                    <label for="tanggal_lahir" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                                        Tanggal Lahir
                                    </label>
                                    <input
                                        wire:model="tanggal_lahir"
                                        type="date"
                                        id="tanggal_lahir"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-3 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-green-500 dark:focus:border-green-500">
                                    @error('tanggal_lahir') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <!-- Alamat -->
                            <div>
                                <label for="alamat" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                                    Alamat
                                </label>
                                <textarea
                                    wire:model="alamat"
                                    id="alamat"
                                    rows="3"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-3 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-green-500 dark:focus:border-green-500"
                                    placeholder="Masukkan alamat lengkap"></textarea>
                                @error('alamat') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
                            </div>

                            <!-- Status -->
                            <div>
                                <label for="status" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                                    Status
                                </label>
                                <select
                                    wire:model="status"
                                    id="status"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-3 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-green-500 dark:focus:border-green-500">
                                    <option value="">Pilih Status</option>
                                    <option value="Aktif">Aktif</option>
                                    <option value="Tidak Aktif">Tidak Aktif</option>
                                </select>
                                @error('status') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
                            </div>

                            <!-- Save Button -->
                            <div class="flex items-center justify-between pt-4 border-t border-gray-200 dark:border-gray-700">
                                <div>
                                    @if (session('status') === 'profile-updated')
                                        <p class="text-sm font-medium text-green-600 dark:text-green-400 flex items-center">
                                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                            </svg>
                                            Berhasil disimpan!
                                        </p>
                                    @endif
                                </div>
                                <button
                                    type="submit"
                                    class="text-white bg-gradient-to-br from-green-400 to-emerald-500 hover:from-green-500 hover:to-emerald-600 focus:ring-4 focus:outline-none focus:ring-green-300 font-semibold rounded-lg text-sm px-6 py-3 text-center dark:focus:ring-green-800 shadow-lg shadow-green-500/30 transition-all duration-300">
                                    Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Password Tab Content -->
        <div class="hidden" id="password-content" role="tabpanel" aria-labelledby="password-tab">
            <div class="max-w-2xl">
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md border border-gray-100 dark:border-gray-700 p-6">
                    <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Ganti Password</h2>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-6">Pastikan akun Anda menggunakan password yang panjang dan aman untuk tetap terlindungi</p>

                    <form wire:submit="updatePassword" class="space-y-5">
                        <!-- Current Password -->
                        <div>
                            <label for="current_password" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                                Password Saat Ini <span class="text-red-500">*</span>
                            </label>
                            <input
                                wire:model="current_password"
                                type="password"
                                id="current_password"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-3 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-green-500 dark:focus:border-green-500"
                                placeholder="Masukkan password saat ini"
                                required>
                            @error('current_password') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
                        </div>

                        <!-- New Password -->
                        <div>
                            <label for="password" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                                Password Baru <span class="text-red-500">*</span>
                            </label>
                            <input
                                wire:model="password"
                                type="password"
                                id="password"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-3 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-green-500 dark:focus:border-green-500"
                                placeholder="Masukkan password baru"
                                required>
                            @error('password') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
                        </div>

                        <!-- Confirm Password -->
                        <div>
                            <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                                Konfirmasi Password Baru <span class="text-red-500">*</span>
                            </label>
                            <input
                                wire:model="password_confirmation"
                                type="password"
                                id="password_confirmation"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-3 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-green-500 dark:focus:border-green-500"
                                placeholder="Konfirmasi password baru"
                                required>
                            @error('password_confirmation') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
                        </div>

                        <!-- Save Button -->
                        <div class="flex items-center justify-between pt-4 border-t border-gray-200 dark:border-gray-700">
                            <div>
                                @if (session('status') === 'password-updated')
                                    <p class="text-sm font-medium text-green-600 dark:text-green-400 flex items-center">
                                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                        </svg>
                                        Password berhasil diubah!
                                    </p>
                                @endif
                            </div>
                            <button
                                type="submit"
                                class="text-white bg-gradient-to-br from-green-400 to-emerald-500 hover:from-green-500 hover:to-emerald-600 focus:ring-4 focus:outline-none focus:ring-green-300 font-semibold rounded-lg text-sm px-6 py-3 text-center dark:focus:ring-green-800 shadow-lg shadow-green-500/30 transition-all duration-300">
                                Update Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Account Tab Content -->
        <div class="hidden" id="account-content" role="tabpanel" aria-labelledby="account-tab">
            <div class="max-w-2xl">
                <livewire:settings.delete-user-form />
            </div>
        </div>

    </div>
</div>

<script>
function initTabs() {
    const tabButtons = document.querySelectorAll('[role="tab"]');
    const tabContents = document.querySelectorAll('[role="tabpanel"]');

    // Set first tab as active by default
    if (tabButtons.length > 0 && tabContents.length > 0) {
        tabButtons[0].classList.add('text-green-600', 'border-green-600', 'dark:text-green-500', 'dark:border-green-500');
        tabButtons[0].setAttribute('aria-selected', 'true');
        tabContents[0].classList.remove('hidden');
    }

    tabButtons.forEach(button => {
        button.addEventListener('click', function() {
            const targetId = this.getAttribute('data-tabs-target');

            // Hide all tabs and remove active states
            tabContents.forEach(content => content.classList.add('hidden'));
            tabButtons.forEach(btn => {
                btn.classList.remove('text-green-600', 'border-green-600', 'dark:text-green-500', 'dark:border-green-500');
                btn.setAttribute('aria-selected', 'false');
            });

            // Show selected tab and add active state
            const targetContent = document.querySelector(targetId);
            if (targetContent) {
                targetContent.classList.remove('hidden');
            }
            this.classList.add('text-green-600', 'border-green-600', 'dark:text-green-500', 'dark:border-green-500');
            this.setAttribute('aria-selected', 'true');
        });
    });
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', initTabs);

// Re-initialize after Livewire updates
document.addEventListener('livewire:navigated', initTabs);
</script>
