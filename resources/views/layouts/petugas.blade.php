
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Panel Petugas') - SmartQueue</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50">

    <div class="min-h-screen md:flex">

        <!-- Sidebar -->
        <aside class="w-full bg-white border-r border-gray-200 md:w-64">
            <div class="px-6 py-5 border-b border-gray-200">
                <h1 class="text-2xl font-bold text-blue-700">
                    SmartQueue
                </h1>
                <p class="text-sm text-gray-500">Panel Petugas</p>
            </div>

            <nav class="p-4 space-y-2">

                <a href="{{ route('petugas.dashboard') }}"
                   class="flex items-center px-4 py-3 rounded-lg
                   {{ request()->routeIs('petugas.dashboard') ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">
                    Dashboard
                </a>

                <a href="{{ route('petugas.antrian.index') }}"
                   class="flex items-center px-4 py-3 rounded-lg
                   {{ request()->routeIs('petugas.antrian.*') ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-gray-700 hover:bg-gray-100' }}">
                    Daftar Antrean
                </a>

            </nav>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 min-w-0">

            <header class="flex items-center justify-between px-6 py-4 bg-white border-b border-gray-200">
                <div>
                    <h2 class="font-semibold text-gray-800">
                        @yield('page-heading', 'Panel Petugas')
                    </h2>
                    <p class="text-sm text-gray-500">
                        Sistem Antrean Rumah Sakit
                    </p>
                </div>

                <div class="flex items-center gap-4">
                    <span class="text-sm font-medium text-gray-700">
                        {{ auth()->user()->name }}
                    </span>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="px-3 py-2 text-sm text-red-600 rounded-lg hover:bg-red-50">
                            Keluar
                        </button>
                    </form>
                </div>
            </header>

            <main class="p-6">
                @if(session('success'))
                    <div class="p-4 mb-5 text-sm text-green-800 bg-green-100 rounded-lg">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="p-4 mb-5 text-sm text-red-800 bg-red-100 rounded-lg">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>

        </div>
    </div>

</body>
</html>
