@extends('layouts.admin')

@section('title', 'Edit Poli')
@section('page-title', 'Edit Poli')

@section('content')

<div class="max-w-3xl">

    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-900">
            Edit Data Poli
        </h2>
        <p class="text-sm text-gray-500 mt-1">
            Perbarui informasi poli rumah sakit.
        </p>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6">

        <form action="{{ route('admin.poli.update', $poli) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-5">
                <label class="block mb-2 text-sm font-medium text-gray-900">
                    Kode Poli
                </label>

                <input type="text"
                    name="kode_poli"
                    value="{{ old('kode_poli', $poli->kode_poli) }}"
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
                    value="{{ old('nama_poli', $poli->nama_poli) }}"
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
                    class="w-full p-2.5 text-sm border border-gray-300
                    rounded-lg focus:ring-blue-500 focus:border-blue-500">{{ old('deskripsi', $poli->deskripsi) }}</textarea>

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
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </div>

</div>

@endsection