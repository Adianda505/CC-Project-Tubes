
@extends('layouts.admin')

@section('content')
<div class="p-4 sm:p-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Data Petugas</h1>
            <p class="text-sm text-gray-500 mt-1">
                Kelola akun petugas dan penempatan poli.
            </p>
        </div>

        <a href="{{ route('admin.petugas.create') }}"
           class="inline-flex items-center justify-center px-4 py-2.5 text-sm font-medium text-white bg-blue-700 rounded-lg hover:bg-blue-800">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor"
                 viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Petugas
        </a>
    </div>

    @if(session('success'))
        <div class="p-4 mb-5 text-sm text-green-800 rounded-lg bg-green-50">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white border border-gray-200 rounded-lg shadow-sm">

        <div class="p-4 border-b border-gray-200">
            <form action="{{ route('admin.petugas.index') }}"
                  method="GET"
                  class="flex flex-col sm:flex-row gap-3">

                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Cari nama atau email petugas..."
                       class="w-full sm:max-w-md bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg p-2.5">

                <button type="submit"
                        class="px-4 py-2.5 text-sm font-medium text-white bg-blue-700 rounded-lg hover:bg-blue-800">
                    Cari
                </button>

                <a href="{{ route('admin.petugas.index') }}"
                   class="px-4 py-2.5 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 text-center">
                    Reset
                </a>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-600">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                    <tr>
                        <th class="px-6 py-4">No.</th>
                        <th class="px-6 py-4">Nama Petugas</th>
                        <th class="px-6 py-4">Email</th>
                        <th class="px-6 py-4">Poli Ditangani</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($petugas as $index => $item)
                        <tr class="bg-white border-b hover:bg-gray-50">
                            <td class="px-6 py-4">
                                {{ $petugas->firstItem() + $index }}
                            </td>

                            <td class="px-6 py-4 font-medium text-gray-900">
                                {{ $item->name }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $item->email }}
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex flex-wrap gap-1">
                                    @forelse($item->polis as $poli)
                                        <span class="px-2 py-1 text-xs font-medium text-blue-800 bg-blue-100 rounded">
                                            {{ $poli->nama_poli }}
                                        </span>
                                    @empty
                                        <span class="text-gray-400">
                                            Belum ditugaskan
                                        </span>
                                    @endforelse
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                @if($item->is_active)
                                    <span class="px-2.5 py-1 text-xs font-medium text-green-800 bg-green-100 rounded-full">
                                        Aktif
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 text-xs font-medium text-red-800 bg-red-100 rounded-full">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-2">

                                    <a href="{{ route('admin.petugas.edit', $item->id) }}"
                                       class="px-3 py-2 text-xs font-medium text-blue-700 bg-blue-100 rounded-lg hover:bg-blue-200">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.petugas.status', $item->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin mengubah status petugas ini?')">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="px-3 py-2 text-xs font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200">
                                            {{ $item->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                Belum ada data petugas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4">
            {{ $petugas->links() }}
        </div>

    </div>
</div>
@endsection
