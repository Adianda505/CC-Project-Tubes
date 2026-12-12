<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard Admin') - SmartQueue</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50">

    {{-- SIDEBAR --}}
    <aside id="logo-sidebar"
        class="fixed top-0 left-0 z-40 w-64 h-screen transition-transform
        -translate-x-full sm:translate-x-0"
        aria-label="Sidebar">

        <div class="h-full px-3 py-4 overflow-y-auto bg-white border-r border-gray-200">

            <a href="{{ route('admin.dashboard') }}"
                class="flex items-center gap-3 px-3 mb-8">

                <div class="flex items-center justify-center w-10 h-10
                    bg-blue-600 rounded-xl text-white font-bold text-lg">
                    S
                </div>

                <div>
                    <span class="text-xl font-bold text-gray-900">
                        SmartQueue
                    </span>
                    <p class="text-xs text-gray-500">Hospital Management</p>
                </div>
            </a>

            <div class="px-3 mb-3 text-xs font-semibold text-gray-400 uppercase">
                Menu Utama
            </div>

            <ul class="space-y-2 font-medium">

                <li>
                    <a href="{{ route('admin.dashboard') }}"
                        class="flex items-center p-3 rounded-lg
                        {{ request()->routeIs('admin.dashboard')
                            ? 'bg-blue-50 text-blue-700'
                            : 'text-gray-700 hover:bg-gray-100' }}">

                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M3 13h8V3H3v10zm10 8h8V11h-8v10zM3 21h8v-6H3v6zm10-12h8V3h-8v6z"/>
                        </svg>

                        <span class="ms-3">Dashboard</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.poli.index') }}"
                        class="flex items-center p-3 rounded-lg
                        {{ request()->routeIs('admin.poli.*')
                            ? 'bg-blue-50 text-blue-700'
                            : 'text-gray-700 hover:bg-gray-100' }}">

                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M12 4v16m8-8H4"/>
                        </svg>

                        <span class="ms-3">Data Poli</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.dokter.index') }}"
                        class="flex items-center p-3 rounded-lg text-gray-700 hover:bg-gray-100">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M12 4v16m8-8H4"/>
                        </svg>
                        <span class="ms-3">Data Dokter</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.petugas.index') }}"
                        class="flex items-center p-3 rounded-lg text-gray-700 hover:bg-gray-100">
                       <svg class="w-5 h-5" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M12 4v16m8-8H4"/>
                        </svg>
                        <span class="ms-3">Data Petugas</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.pasien.index') }}"
                        class="flex items-center p-3 rounded-lg text-gray-700 hover:bg-gray-100">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M12 4v16m8-8H4"/>
                        </svg>
                        <span class="ms-3">Data Pasien</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.antrian.index') }}"
                        class="flex items-center p-3 rounded-lg text-gray-700 hover:bg-gray-100">
                         <svg class="w-5 h-5" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M12 4v16m8-8H4"/>
                        </svg>
                        <span class="ms-3">Data Antrean</span>
                    </a>
                </li>

            </ul>

            <div class="px-3 mt-8 mb-3 text-xs font-semibold text-gray-400 uppercase">
                Akun
            </div>

            <ul class="space-y-2 font-medium">
                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="flex items-center w-full p-3 text-red-600
                            rounded-lg hover:bg-red-50">
                            <span>↪</span>
                            <span class="ms-3">Logout</span>
                        </button>
                    </form>
                </li>
            </ul>

        </div>
    </aside>

    {{-- MAIN CONTENT --}}
    <div class="sm:ml-64">

        {{-- HEADER --}}
        <nav class="bg-white border-b border-gray-200 px-4 py-3">
            <div class="flex items-center justify-between">

                <button data-drawer-target="logo-sidebar"
                    data-drawer-toggle="logo-sidebar"
                    aria-controls="logo-sidebar"
                    type="button"
                    class="sm:hidden p-2 text-gray-600 rounded-lg hover:bg-gray-100">
                    <span class="text-xl">☰</span>
                </button>

                <div>
                    <h1 class="text-lg font-semibold text-gray-800">
                        @yield('page-title', 'Dashboard')
                    </h1>
                    <p class="text-xs text-gray-500">
                        Sistem Antrean Rumah Sakit
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <div class="text-right hidden sm:block">
                        <p class="text-sm font-semibold text-gray-800">
                            {{ auth()->user()->name }}
                        </p>
                        <p class="text-xs text-gray-500">Administrator</p>
                    </div>

                    <div class="w-10 h-10 flex items-center justify-center
                        rounded-full bg-blue-100 text-blue-700 font-bold">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                </div>

            </div>
        </nav>

        <main class="p-4 md:p-6 lg:p-8">

            {{-- SUCCESS MESSAGE --}}
            @if(session('success'))
                <div class="flex items-center p-4 mb-5 text-green-800
                    rounded-lg bg-green-50 border border-green-200"
                    role="alert">

                    <span class="font-medium">
                        {{ session('success') }}
                    </span>
                </div>
            @endif

            {{-- ERROR MESSAGE --}}
            @if(session('error'))
                <div class="flex items-center p-4 mb-5 text-red-800
                    rounded-lg bg-red-50 border border-red-200"
                    role="alert">

                    <span class="font-medium">
                        {{ session('error') }}
                    </span>
                </div>
            @endif

            @yield('content')

        </main>

        <footer class="px-6 py-4 text-center text-xs text-gray-400">
            © {{ date('Y') }} SmartQueue Hospital. All rights reserved.
        </footer>

    </div>

    {{-- POP UP KONFIRMASI HAPUS / UBAH STATUS (tidak default browser) --}}
    @include('admin.partials.delete-modal')

 @stack('scripts')
</body>
</html>