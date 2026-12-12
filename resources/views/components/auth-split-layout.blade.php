@props([
    'title' => config('app.name', 'AntriPintar'),
    'badge' => 'AntriPintar Rumah Sakit',
    'headline' => 'Layanan Antrean Rumah Sakit Lebih Cepat & Tertib',
    'description' => 'Kelola pendaftaran dan pantau nomor antrean poli Anda secara real-time tanpa perlu menunggu lama di ruang tunggu.',
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title }} - {{ config('app.name', 'AntriPintar') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 dark:text-gray-100 antialiased">
        <div class="min-h-screen flex items-center justify-center p-4 sm:p-6 lg:p-8 bg-slate-100 dark:bg-gray-950">
            <div class="w-full max-w-5xl bg-white dark:bg-gray-900 rounded-2xl shadow-xl overflow-hidden grid grid-cols-1 lg:grid-cols-2 border border-gray-200/80 dark:border-gray-800">
                <!-- Left Panel: Kata-kata & Informasi -->
                <div class="relative bg-gradient-to-br from-teal-600 via-teal-700 to-emerald-800 dark:from-teal-800 dark:via-teal-900 dark:to-gray-900 text-white p-8 sm:p-10 lg:p-12 flex flex-col justify-between gap-8 overflow-hidden">
                    <div class="pointer-events-none absolute -top-16 -right-16 w-56 h-56 rounded-full bg-white/10 blur-2xl"></div>
                    <div class="pointer-events-none absolute -bottom-20 -left-16 w-64 h-64 rounded-full bg-emerald-400/15 blur-2xl"></div>

                    <div class="relative z-10 flex flex-col gap-6">
                        <a href="/" class="inline-flex items-center gap-3 w-fit">
                            <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-white/15 backdrop-blur-sm border border-white/20">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                            </div>
                            <span class="text-lg font-bold tracking-tight">{{ $badge }}</span>
                        </a>

                        <div class="flex flex-col gap-3">
                            <h1 class="text-2xl sm:text-3xl font-bold leading-tight tracking-tight">
                                {{ $headline }}
                            </h1>
                            <p class="text-sm sm:text-base text-teal-50/90 leading-relaxed">
                                {{ $description }}
                            </p>
                        </div>

                        <ul class="flex flex-col gap-3 text-sm text-teal-50">
                            <li class="flex items-start gap-3">
                                <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-white/20">
                                    <svg class="h-3.5 w-3.5 text-white" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                </span>
                                <span>Daftar antrean poli secara online dari mana saja.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-white/20">
                                    <svg class="h-3.5 w-3.5 text-white" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                </span>
                                <span>Pantau status panggilan antrean secara langsung.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-white/20">
                                    <svg class="h-3.5 w-3.5 text-white" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                </span>
                                <span>Riwayat kunjungan tersimpan rapi dan aman.</span>
                            </li>
                        </ul>
                    </div>

                    <div class="relative z-10 pt-4 border-t border-white/15 text-xs text-teal-100/80">
                        Sistem Pelayanan Antrean Rumah Sakit Terintegrasi
                    </div>
                </div>

                <!-- Right Panel: Form Input -->
                <div class="p-8 sm:p-10 lg:p-12 flex flex-col justify-center bg-white dark:bg-gray-900">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
