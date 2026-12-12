
@extends('layouts.admin')

@section('content')
<div class="p-4 sm:p-6 max-w-4xl">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Edit Petugas</h1>
        <p class="text-sm text-gray-500 mt-1">
            Perbarui informasi akun dan penempatan poli.
        </p>
    </div>

    <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">

        <form action="{{ route('admin.petugas.update', $petuga->id) }}"
              method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-900">
                        Nama Petugas
                    </label>
                    <input type="text"
                           name="name"
                           value="{{ old('name', $petuga->name) }}"
                           required
                           class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5">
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
                           value="{{ old('email', $petuga->email) }}"
                           required
                           class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5">
                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-900">
                        Password Baru
                    </label>
                    <input type="password"
                           name="password"
                           class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5"
                           placeholder="Kosongkan jika tidak diubah">
                    @error('password')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-900">
                        Konfirmasi Password Baru
                    </label>
                    <input type="password"
                           name="password_confirmation"
                           class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5"
                           placeholder="Ulangi password baru">
                </div>

            </div>

            <div class="mt-6">
                <h3 class="text-sm font-semibold text-gray-900 mb-2">
                    Penempatan Poli
                </h3>

                <p class="text-sm text-gray-500 mb-4">
                    Centang poli yang menjadi tanggung jawab petugas.
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @foreach($polis as $poli)
                        <label class="flex items-center gap-3 p-3 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer">
                            <input type="checkbox"
                                   name="polis[]"
                                   value="{{ $poli->id }}"
                                   @checked(in_array(
                                       $poli->id,
                                       old('polis', $poliTerpilih)
                                   ))
                                   class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500">

                            <span class="text-sm font-medium text-gray-800">
                                {{ $poli->nama_poli }}
                            </span>
                        </label>
                    @endforeach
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
                    Simpan Perubahan
                </button>
            </div>

        </form>
    </div>
</div>
@endsection
