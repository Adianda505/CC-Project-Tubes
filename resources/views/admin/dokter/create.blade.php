@extends('layouts.admin')

@section('title', 'Tambah Dokter')
@section('page-title', 'Tambah Dokter')

@section('content')

    <div class="max-w-3xl">

        <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-900">
                Tambah Data Dokter
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Masukkan data dokter dan tentukan poli tempat bertugas.
            </p>
        </div>

        <div class="bg-white border border-gray-200
        rounded-xl shadow-sm p-6">

            <form action="{{ route('admin.dokter.store') }}" method="POST">

                @csrf

                {{-- NAMA --}}
                <div class="mb-5">

                    <label class="block mb-2 text-sm font-medium text-gray-900">
                        Nama Dokter
                    </label>

                    <input type="text" name="nama_dokter" value="{{ old('nama_dokter') }}"
                        placeholder="Contoh: Dr. Andi Saputra"
                        class="w-full p-2.5 text-sm border border-gray-300
                    rounded-lg focus:ring-blue-500 focus:border-blue-500">

                    @error('nama_dokter')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror

                </div>

                {{-- JADWAL PRAKTIK --}}
                <div class="mb-5">

                    <label class="block mb-2 text-sm font-medium text-gray-900">
                        Jadwal Praktik
                    </label>

                    <input type="text" name="jadwal_praktik" value="{{ old('jadwal_praktik') }}"
                        placeholder="Contoh: Senin - Jumat, 08.00 - 12.00"
                        class="w-full p-2.5 text-sm border border-gray-300
        rounded-lg focus:ring-blue-500 focus:border-blue-500">

                    @error('jadwal_praktik')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror

                </div>

                {{-- NOMOR TELEPON --}}
                <div class="mb-5">

                    <label class="block mb-2 text-sm font-medium text-gray-900">
                        Nomor Telepon
                    </label>

                    <input type="text" name="nomor_telepon" value="{{ old('nomor_telepon') }}"
                        placeholder="Contoh: 081234567890"
                        class="w-full p-2.5 text-sm border border-gray-300
                    rounded-lg focus:ring-blue-500 focus:border-blue-500">

                    @error('nomor_telepon')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror

                </div>

                {{-- PILIH POLI --}}
                <div class="mb-6">

                    <label class="block mb-2 text-sm font-medium text-gray-900">
                        Poli Tempat Bertugas
                    </label>

                    <select name="poli_id"
                        class="w-full p-2.5 text-sm border border-gray-300
                    rounded-lg focus:ring-blue-500 focus:border-blue-500">

                        <option value="">-- Pilih Poli --</option>

                        @forelse($polis as $poli)
                            <option value="{{ $poli->id }}" @selected(old('poli_id') == $poli->id)>
                                {{ $poli->nama_poli }} ({{ $poli->kode_poli }})
                            </option>
                        @empty
                            <option value="" disabled>
                                Belum ada poli aktif
                            </option>
                        @endforelse

                    </select>

                    @error('poli_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror

                </div>

                {{-- BUTTON --}}
                <div class="flex justify-end gap-3">

                    <a href="{{ route('admin.dokter.index') }}"
                        class="px-5 py-2.5 text-sm font-medium
                    text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200">
                        Batal
                    </a>

                    <button type="submit"
                        class="px-5 py-2.5 text-sm font-medium text-white
                    bg-blue-700 rounded-lg hover:bg-blue-800">
                        Simpan Dokter
                    </button>

                </div>

            </form>

        </div>

    </div>

@endsection
