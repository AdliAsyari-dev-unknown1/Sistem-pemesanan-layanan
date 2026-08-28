@extends('layouts.app')

@section('title', 'Edit Pelanggan')

@section('content')

<div class="max-w-3xl mx-auto space-y-6">

```
<div>
    <a
        href="/pelanggan"
        class="text-sm text-gray-500 hover:text-gray-900"
    >
        ← Kembali ke Pelanggan
    </a>

    <h1 class="text-2xl font-bold text-gray-900 mt-4">
        Edit Pelanggan
    </h1>

    <p class="text-sm text-gray-500 mt-1">
        Perbarui informasi pelanggan.
    </p>
</div>


<div class="bg-white border border-gray-200 rounded-xl">

    <form
        method="POST"
        action="/pelanggan/{{ $pelanggan->id }}"
        class="p-6 space-y-5"
    >

        @csrf
        @method('PUT')


        <div>
            <label
                for="nama"
                class="block text-sm font-medium text-gray-700 mb-2"
            >
                Nama Pelanggan
            </label>

            <input
                type="text"
                id="nama"
                name="nama"
                value="{{ old('nama', $pelanggan->nama) }}"
                required
                class="w-full px-4 py-2.5 border border-gray-200
                       rounded-lg text-sm focus:outline-none
                       focus:ring-2 focus:ring-gray-200
                       focus:border-gray-400"
            >

            @error('nama')
                <p class="text-xs text-red-600 mt-1">
                    {{ $message }}
                </p>
            @enderror
        </div>


        <div>
            <label
                for="email"
                class="block text-sm font-medium text-gray-700 mb-2"
            >
                Email
            </label>

            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email', $pelanggan->email) }}"
                required
                class="w-full px-4 py-2.5 border border-gray-200
                       rounded-lg text-sm focus:outline-none
                       focus:ring-2 focus:ring-gray-200
                       focus:border-gray-400"
            >

            @error('email')
                <p class="text-xs text-red-600 mt-1">
                    {{ $message }}
                </p>
            @enderror
        </div>


        <div>
            <label
                for="telepon"
                class="block text-sm font-medium text-gray-700 mb-2"
            >
                Nomor Telepon
            </label>

            <input
                type="text"
                id="telepon"
                name="telepon"
                value="{{ old('telepon', $pelanggan->telepon) }}"
                required
                class="w-full px-4 py-2.5 border border-gray-200
                       rounded-lg text-sm focus:outline-none
                       focus:ring-2 focus:ring-gray-200
                       focus:border-gray-400"
            >

            @error('telepon')
                <p class="text-xs text-red-600 mt-1">
                    {{ $message }}
                </p>
            @enderror
        </div>


        <div>
            <label
                for="alamat"
                class="block text-sm font-medium text-gray-700 mb-2"
            >
                Alamat
            </label>

            <textarea
                id="alamat"
                name="alamat"
                rows="4"
                class="w-full px-4 py-2.5 border border-gray-200
                       rounded-lg text-sm resize-none
                       focus:outline-none focus:ring-2
                       focus:ring-gray-200 focus:border-gray-400"
            >{{ old('alamat', $pelanggan->alamat) }}</textarea>

            @error('alamat')
                <p class="text-xs text-red-600 mt-1">
                    {{ $message }}
                </p>
            @enderror
        </div>


        <div class="pt-4 border-t border-gray-100 flex justify-end gap-3">

            <a
                href="/pelanggan"
                class="px-4 py-2.5 border border-gray-200
                       rounded-lg text-sm font-medium
                       text-gray-700 hover:bg-gray-50"
            >
                Batal
            </a>

            <button
                type="submit"
                class="px-4 py-2.5 bg-gray-900 text-white
                       rounded-lg text-sm font-medium
                       hover:bg-gray-800"
            >
                Simpan Perubahan
            </button>

        </div>

    </form>

</div>
```

</div>

@endsection
