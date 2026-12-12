<x-auth-split-layout
    title="Masuk"
    headline="Selamat Datang Kembali di AntriPintar"
    description="Masuk ke akun Anda untuk mengambil nomor antrean poli, memantau giliran secara real-time, dan mengakses layanan rumah sakit dengan lebih mudah."
>
    <div class="flex flex-col gap-6">
        <div class="flex flex-col gap-1">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white tracking-tight">
                Masuk ke Akun
            </h2>
            <p class="text-sm text-gray-600 dark:text-gray-400">
                Masukkan email dan kata sandi Anda untuk melanjutkan.
            </p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="flex flex-col gap-5">
            @csrf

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
                    autofocus
                    autocomplete="username"
                    placeholder="nama@email.com"
                />
                <x-input-error :messages="$errors->get('email')" />
            </div>

            <!-- Password -->
            <div class="flex flex-col gap-1.5">
                <div class="flex items-center justify-between gap-2">
                    <x-input-label for="password" :value="__('Password')" />
                    @if (Route::has('password.request'))
                        <a
                            class="text-xs font-medium text-teal-600 dark:text-teal-400 hover:text-teal-700 dark:hover:text-teal-300 underline-offset-4 hover:underline rounded focus:outline-none focus:ring-2 focus:ring-teal-500"
                            href="{{ route('password.request') }}"
                        >
                            {{ __('Forgot your password?') }}
                        </a>
                    @endif
                </div>

                <x-text-input
                    id="password"
                    class="block w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800 focus:border-teal-500 focus:ring-teal-500 dark:focus:border-teal-400 dark:focus:ring-teal-400"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    placeholder="••••••••"
                />
                <x-input-error :messages="$errors->get('password')" />
            </div>

            <!-- Remember Me -->
            <div class="flex items-center">
                <label for="remember_me" class="inline-flex items-center gap-2 cursor-pointer">
                    <input
                        id="remember_me"
                        type="checkbox"
                        class="rounded border-gray-300 dark:border-gray-700 dark:bg-gray-800 text-teal-600 shadow-sm focus:ring-teal-500 dark:focus:ring-teal-400 dark:focus:ring-offset-gray-900"
                        name="remember"
                    >
                    <span class="text-sm text-gray-600 dark:text-gray-400">{{ __('Remember me') }}</span>
                </label>
            </div>

            <!-- Login Button -->
            <button
                type="submit"
                class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-teal-600 hover:bg-teal-700 active:bg-teal-800 dark:bg-teal-500 dark:hover:bg-teal-400 border border-transparent rounded-lg font-semibold text-sm text-white dark:text-gray-950 tracking-wide focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2 dark:focus:ring-offset-gray-900 transition ease-in-out duration-150"
            >
                {{ __('Log in') }}
            </button>
        </form>

        @if (Route::has('register'))
            <div class="relative flex items-center">
                <div class="flex-grow border-t border-gray-200 dark:border-gray-700"></div>
                <span class="px-3 text-xs uppercase tracking-wider text-gray-500 dark:text-gray-400">
                    Belum punya akun?
                </span>
                <div class="flex-grow border-t border-gray-200 dark:border-gray-700"></div>
            </div>

            <a
                href="{{ route('register') }}"
                class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-white dark:bg-gray-800 border border-teal-600 dark:border-teal-400 rounded-lg font-semibold text-sm text-teal-700 dark:text-teal-300 hover:bg-teal-50 dark:hover:bg-teal-950/50 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2 dark:focus:ring-offset-gray-900 transition ease-in-out duration-150"
            >
                {{ __('Register') }}
            </a>
        @endif
    </div>
</x-auth-split-layout>
