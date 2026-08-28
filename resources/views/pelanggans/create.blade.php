@extends('layouts.app')

@section('title', 'Tambah Pelanggan')

@section('content')

<div class="max-w-2xl">

    <h1 class="text-2xl font-bold text-gray-900">
        Tambah Pelanggan
    </h1>

    <p class="text-sm text-gray-500 mt-1 mb-6">
        Tambahkan data pelanggan baru
    </p>

    <div class="bg-white border border-gray-200 rounded-xl p-6">

        <form method="POST" action="/pelanggan">

            @csrf

            <div class="space-y-5">

                {{-- Nama --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Nama
                    </label>

                    <input
                        type="text"
                        name="nama"
                        value="{{ old('nama') }}"
                        required
                        class="w-full px-4 py-2.5
                               border border-gray-200
                               rounded-lg
                               text-sm
                               focus:outline-none
                               focus:ring-2
                               focus:ring-gray-200"
                        placeholder="Masukkan nama pelanggan"
                    >
                </div>

                {{-- Email --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        class="w-full px-4 py-2.5
                               border border-gray-200
                               rounded-lg
                               text-sm
                               focus:outline-none
                               focus:ring-2
                               focus:ring-gray-200"
                        placeholder="contoh@email.com"
                    >
                </div>

                {{-- Telepon --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Telepon
                    </label>

                    <input
                        type="text"
                        name="telepon"
                        value="{{ old('telepon') }}"
                        class="w-full px-4 py-2.5
                               border border-gray-200
                               rounded-lg
                               text-sm
                               focus:outline-none
                               focus:ring-2
                               focus:ring-gray-200"
                        placeholder="Masukkan nomor telepon"
                    >
                </div>

                {{-- Alamat --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Alamat
                    </label>

                    <textarea
                        name="alamat"
                        rows="4"
                        class="w-full px-4 py-2.5
                               border border-gray-200
                               rounded-lg
                               text-sm
                               focus:outline-none
                               focus:ring-2
                               focus:ring-gray-200"
                        placeholder="Masukkan alamat pelanggan"
                    >{{ old('alamat') }}</textarea>
                </div>

            </div>

            <div class="flex items-center justify-end gap-3 mt-6">

                <a
                    href="/pelanggan"
                    class="px-4 py-2.5
                           border border-gray-200
                           rounded-lg
                           text-sm font-medium
                           text-gray-700
                           hover:bg-gray-50"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    class="px-4 py-2.5
                           bg-gray-900
                           text-white
                           rounded-lg
                           text-sm font-medium
                           hover:bg-gray-800"
                >
                    Simpan Pelanggan
                </button>

            </div>

        </form>

    </div>

</div>

@endsection