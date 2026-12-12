@extends('layouts.admin')

@section('title', 'Tambah Poli')
@section('page-title', 'Tambah Poli')

@section('content')

<div class="max-w-3xl">

    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-900">
            Tambah Data Poli
        </h2>
        <p class="text-sm text-gray-500 mt-1">
            Masukkan informasi poli baru.
        </p>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6">

        <form action="{{ route('admin.poli.store') }}" method="POST">
            @csrf

            <div class="mb-5">
                <label class="block mb-2 text-sm font-medium text-gray-900">
                    Kode Poli
                </label>

                <input type="text"
                    name="kode_poli"
                    value="{{ old('kode_poli') }}"
                    placeholder="Contoh: UMUM"
                    class="w-full p-2.5 text-sm border border-gray-300
                    rounded-lg focus:ring-blue-500 focus:border-blue-500">

                @error('kode_poli')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-5">
                <label class="block mb-2 text-sm font-medium text-gray-900">
                    Nama Poli
                </label>

                <input type="text"
                    name="nama_poli"
                    value="{{ old('nama_poli') }}"
                    placeholder="Contoh: Poli Umum"
                    class="w-full p-2.5 text-sm border border-gray-300
                    rounded-lg focus:ring-blue-500 focus:border-blue-500">

                @error('nama_poli')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block mb-2 text-sm font-medium text-gray-900">
                    Deskripsi
                </label>

                <textarea name="deskripsi" rows="4"
                    placeholder="Keterangan mengenai poli..."
                    class="w-full p-2.5 text-sm border border-gray-300
                    rounded-lg focus:ring-blue-500 focus:border-blue-500">{{ old('deskripsi') }}</textarea>

                @error('deskripsi')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end gap-3">

                <a href="{{ route('admin.poli.index') }}"
                    class="px-5 py-2.5 text-sm font-medium text-gray-700
                    bg-gray-100 rounded-lg hover:bg-gray-200">
                    Batal
                </a>

                <button type="submit"
                    class="px-5 py-2.5 text-sm font-medium text-white
                    bg-blue-700 rounded-lg hover:bg-blue-800">
                    Simpan Poli
                </button>

            </div>

        </form>

    </div>

</div>

@endsection