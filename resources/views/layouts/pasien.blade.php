
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SmartQueue Pasien')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">

<div class="min-h-screen flex">

    <!-- Sidebar -->
    <aside class="hidden md:flex w-64 flex-col bg-white border-r border-gray-200">
        <div class="h-16 flex items-center px-6 border-b border-gray-200">
            <span class="text-xl font-bold text-blue-700">SmartQueue</span>
        </div>

        <div class="px-4 py-5">
            <p class="px-3 mb-3 text-xs font-semibold text-gray-400 uppercase">
                Menu Pasien
            </p>

            <nav class="space-y-2">
                <a href="{{ route('pasien.dashboard') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('pasien.dashboard') ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-100' }}">
                    <span>⌂</span>
                    Dashboard
                </a>

                <a href="{{ route('pasien.antrian.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('pasien.antrian.index') ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-100' }}">
                    <span>＋</span>
                    Ambil Antrean
                </a>

                <a href="{{ route('pasien.antrian.riwayat') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('pasien.antrian.riwayat') ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-100' }}">
                    <span>▤</span>
                    Riwayat Antrean
                </a>
            </nav>
        </div>

        <div class="mt-auto p-4 border-t border-gray-200">
            <div class="mb-3">
                <p class="font-semibold text-sm text-gray-800">
                    {{ auth()->user()->name }}
                </p>
                <p class="text-xs text-gray-500">Pasien</p>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                        class="w-full text-left px-3 py-2 text-sm text-red-600 rounded-lg hover:bg-red-50">
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    <!-- Main content -->
    <div class="flex-1 min-w-0">

        <header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-4 md:px-8">
            <div class="font-semibold text-gray-800">
                SmartQueue Rumah Sakit
            </div>

            <div class="text-sm text-gray-600">
                Halo, {{ auth()->user()->name }}
            </div>
        </header>

        <!-- Mobile navigation -->
        <nav class="md:hidden flex gap-2 overflow-x-auto bg-white border-b px-4 py-3">
            <a href="{{ route('pasien.dashboard') }}" class="text-sm whitespace-nowrap text-blue-700">Dashboard</a>
            <a href="{{ route('pasien.antrian.index') }}" class="text-sm whitespace-nowrap text-gray-600">Ambil Antrean</a>
            <a href="{{ route('pasien.antrian.riwayat') }}" class="text-sm whitespace-nowrap text-gray-600">Riwayat</a>
        </nav>

        <main class="p-4 md:p-8">
            @if(session('success'))
                <div class="mb-5 p-4 text-sm text-green-800 bg-green-50 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('warning'))
                <div class="mb-5 p-4 text-sm text-yellow-800 bg-yellow-50 rounded-lg">
                    {{ session('warning') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-5 p-4 text-sm text-red-800 bg-red-50 rounded-lg">
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>

    </div>
</div>

</body>
</html>
