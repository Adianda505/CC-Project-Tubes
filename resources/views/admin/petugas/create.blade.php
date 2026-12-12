
@extends('layouts.admin')

@section('content')
<div class="p-4 sm:p-6 max-w-4xl">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Tambah Petugas</h1>
        <p class="text-sm text-gray-500 mt-1">
            Tambahkan akun petugas dan tentukan poli yang ditangani.
        </p>
    </div>

    <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">

        <form action="{{ route('admin.petugas.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-900">
                        Nama Petugas
                    </label>
                    <input type="text"
                           name="name"
                           value="{{ old('name') }}"
                           required
                           class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5"
                           placeholder="Masukkan nama petugas">
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-900">
                        Email
                    </label>
                    <input type="email"
                           name="email"
                           value="{{ old('email') }}"
                           required
                           class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5"
                           placeholder="petugas@email.com">
                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-900">
                        Password
                    </label>
                    <input type="password"
                           name="password"
                           required
                           class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5"
                           placeholder="Minimal 8 karakter">
                    @error('password')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-900">
                        Konfirmasi Password
                    </label>
                    <input type="password"
                           name="password_confirmation"
                           required
                           class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5"
                           placeholder="Ulangi password">
                </div>

            </div>

            <div class="mt-6">
                <h3 class="text-sm font-semibold text-gray-900 mb-2">
                    Penempatan Poli
                </h3>

                <p class="text-sm text-gray-500 mb-4">
                    Pilih satu atau beberapa poli yang akan ditangani petugas.
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @forelse($polis as $poli)
                        <label class="flex items-center gap-3 p-3 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer">
                            <input type="checkbox"
                                   name="polis[]"
                                   value="{{ $poli->id }}"
                                   @checked(in_array($poli->id, old('polis', [])))
                                   class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500">

                            <span class="text-sm font-medium text-gray-800">
                                {{ $poli->nama_poli }}
                            </span>
                        </label>
                    @empty
                        <p class="text-sm text-red-600">
                            Belum ada poli aktif. Tambahkan poli terlebih dahulu.
                        </p>
                    @endforelse
                </div>

                @error('polis')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror

                @error('polis.*')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end gap-3 mt-8">
                <a href="{{ route('admin.petugas.index') }}"
                   class="px-4 py-2.5 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200">
                    Batal
                </a>

                <button type="submit"
                        class="px-5 py-2.5 text-sm font-medium text-white bg-blue-700 rounded-lg hover:bg-blue-800">
                    Simpan Petugas
                </button>
            </div>

        </form>
    </div>
</div>
@endsection
