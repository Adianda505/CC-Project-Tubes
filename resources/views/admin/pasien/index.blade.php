@extends('layouts.admin')

@section('title', 'Data Pasien')
@section('content')

<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">
        Data Pasien
    </h1>

    <p class="mt-1 text-sm text-gray-500">
        Kelola dan pantau informasi seluruh pasien terdaftar.
    </p>
</div>

<!-- Statistik -->
<div class="grid grid-cols-1 gap-4 mb-6 sm:grid-cols-2">

    <div class="p-5 bg-white border border-gray-200 rounded-xl">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Total Pasien</p>

                <h2 class="mt-2 text-3xl font-bold text-gray-800">
                    {{ $totalPasien }}
                </h2>
            </div>

            <div class="p-3 text-blue-700 bg-blue-100 rounded-lg">
                <svg class="w-7 h-7" fill="none"
                     stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M17 20h5v-2a3 3 0 00-5.196-2.045M17 20H7m10 0v-2c0-.653-.124-1.277-.35-1.85M7 20H2v-2a3 3 0 015.196-2.045M7 20v-2c0-.653.124-1.277.35-1.85m0 0a5.002 5.002 0 019.3 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                    </path>
                </svg>
            </div>
        </div>
    </div>

    <div class="p-5 bg-white border border-gray-200 rounded-xl">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">
                    Pasien Terdaftar Hari Ini
                </p>

                <h2 class="mt-2 text-3xl font-bold text-green-600">
                    {{ $pasienTerdaftarHariIni }}
                </h2>
            </div>

            <div class="p-3 text-green-700 bg-green-100 rounded-lg">
                <svg class="w-7 h-7" fill="none"
                     stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M12 4v16m8-8H4">
                    </path>
                </svg>
            </div>
        </div>
    </div>

</div>

<!-- Pencarian -->
<div class="p-5 mb-6 bg-white border border-gray-200 rounded-xl">

    <form method="GET"
          action="{{ route('admin.pasien.index') }}"
          class="flex flex-col gap-3 sm:flex-row">

        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Cari nama atau email pasien..."
            class="flex-1 text-sm border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">

        <button type="submit"
            class="px-5 py-2 text-sm font-medium text-white bg-blue-700 rounded-lg hover:bg-blue-800">
            Cari Pasien
        </button>

        <a href="{{ route('admin.pasien.index') }}"
            class="px-5 py-2 text-sm font-medium text-center text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200">
            Reset
        </a>

    </form>

</div>

<!-- Tabel Pasien -->
<div class="overflow-hidden bg-white border border-gray-200 rounded-xl">

    <div class="p-5 border-b border-gray-200">
        <h3 class="font-semibold text-gray-800">
            Daftar Pasien
        </h3>

        <p class="mt-1 text-sm text-gray-500">
            Menampilkan {{ $pasiens->firstItem() ?? 0 }}
            - {{ $pasiens->lastItem() ?? 0 }}
            dari {{ $pasiens->total() }} pasien.
        </p>
    </div>

    <div class="overflow-x-auto">

        <table class="w-full text-sm text-left text-gray-600">

            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                <tr>
                    <th class="px-6 py-3">No.</th>
                    <th class="px-6 py-3">Nama Pasien</th>
                    <th class="px-6 py-3">Email</th>
                    <th class="px-6 py-3">Tanggal Registrasi</th>
                    <th class="px-6 py-3">Total Antrean</th>
                    <th class="px-6 py-3">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($pasiens as $index => $pasien)

                    <tr class="border-b hover:bg-gray-50">

                        <td class="px-6 py-4">
                            {{ $pasiens->firstItem() + $index }}
                        </td>

                        <td class="px-6 py-4 font-medium text-gray-900">
                            {{ $pasien->name }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $pasien->email }}
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap">
                            {{ $pasien->created_at?->format('d-m-Y') ?? '-' }}
                        </td>

                        <td class="px-6 py-4">
                            <span class="px-3 py-1 text-xs font-medium text-blue-700 bg-blue-100 rounded-full">
                                {{ $pasien->antrians_count }} antrean
                            </span>
                        </td>

                        <td class="px-6 py-4">
                            <a href="{{ route('admin.pasien.show', $pasien->id) }}"
                               class="font-medium text-blue-700 hover:underline">
                                Detail
                            </a>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="px-6 py-10 text-center text-gray-500">
                            Belum ada data pasien yang ditemukan.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="p-5">
        {{ $pasiens->links() }}
    </div>

</div>

@endsection
