<x-auth-split-layout
    title="Daftar"
    headline="Buat Akun Pasien AntriPintar"
    description="Daftarkan diri Anda sekarang untuk menikmati kemudahan pendaftaran antrean rumah sakit secara online, cepat, dan tanpa ribet."
>
    <div class="flex flex-col gap-6">
        <div class="flex flex-col gap-1">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white tracking-tight">
                Daftar Akun Baru
            </h2>
            <p class="text-sm text-gray-600 dark:text-gray-400">
                Lengkapi data berikut untuk membuat akun Anda.
            </p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="flex flex-col gap-5">
            @csrf

            <!-- Name -->
            <div class="flex flex-col gap-1.5">
                <x-input-label for="name" :value="__('Name')" />
                <x-text-input
                    id="name"
                    class="block w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800 focus:border-teal-500 focus:ring-teal-500 dark:focus:border-teal-400 dark:focus:ring-teal-400"
                    type="text"
                    name="name"
                    :value="old('name')"
                    required
                    autofocus
                    autocomplete="name"
                    placeholder="Nama lengkap"
                />
                <x-input-error :messages="$errors->get('name')" />
            </div>

            <!-- Email Address -->
            <div class="flex flex-col gap-1.5">
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input
                    id="email"
                    class="block w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800 focus:border-teal-500 focus:ring-teal-500 dark:focus:border-teal-400 dark:focus:ring-teal-400"
                    type="email"
                    name="email"
                    :value="old('email')"
                    required
                    autocomplete="username"
                    placeholder="nama@email.com"
                />
                <x-input-error :messages="$errors->get('email')" />
            </div>

            <!-- Password -->
            <div class="flex flex-col gap-1.5">
                <x-input-label for="password" :value="__('Password')" />
                <x-text-input
                    id="password"
                    class="block w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800 focus:border-teal-500 focus:ring-teal-500 dark:focus:border-teal-400 dark:focus:ring-teal-400"
                    type="password"
                    name="password"
                    required
                    autocomplete="new-password"
                    placeholder="••••••••"
                />
                <x-input-error :messages="$errors->get('password')" />
            </div>

            <!-- Confirm Password -->
            <div class="flex flex-col gap-1.5">
                <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
                <x-text-input
                    id="password_confirmation"
                    class="block w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800 focus:border-teal-500 focus:ring-teal-500 dark:focus:border-teal-400 dark:focus:ring-teal-400"
                    type="password"
                    name="password_confirmation"
                    required
                    autocomplete="new-password"
                    placeholder="••••••••"
                />
                <x-input-error :messages="$errors->get('password_confirmation')" />
            </div>

            <!-- Register Button -->
            <button
                type="submit"
                class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-teal-600 hover:bg-teal-700 active:bg-teal-800 dark:bg-teal-500 dark:hover:bg-teal-400 border border-transparent rounded-lg font-semibold text-sm text-white dark:text-gray-950 tracking-wide focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2 dark:focus:ring-offset-gray-900 transition ease-in-out duration-150"
            >
                {{ __('Register') }}
            </button>
        </form>

        @if (Route::has('login'))
            <div class="relative flex items-center">
                <div class="flex-grow border-t border-gray-200 dark:border-gray-700"></div>
                <span class="px-3 text-xs uppercase tracking-wider text-gray-500 dark:text-gray-400">
                    Sudah punya akun?
                </span>
                <div class="flex-grow border-t border-gray-200 dark:border-gray-700"></div>
            </div>

            <a
                href="{{ route('login') }}"
                class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-white dark:bg-gray-800 border border-teal-600 dark:border-teal-400 rounded-lg font-semibold text-sm text-teal-700 dark:text-teal-300 hover:bg-teal-50 dark:hover:bg-teal-950/50 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2 dark:focus:ring-offset-gray-900 transition ease-in-out duration-150"
            >
                {{ __('Log in') }}
            </a>
        @endif
    </div>
</x-auth-split-layout>
