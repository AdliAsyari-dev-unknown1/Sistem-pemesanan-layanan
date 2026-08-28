@extends('layouts.app')

@section('title', 'Edit Layanan')

@section('content')

<div class="max-w-3xl mx-auto space-y-6">

```
{{-- Header --}}
<div>

    <a
        href="/layanan"
        class="text-sm text-gray-500 hover:text-gray-900"
    >
        ← Kembali ke Layanan
    </a>

    <h1 class="text-2xl font-bold text-gray-900 mt-4">
        Edit Layanan
    </h1>

    <p class="text-sm text-gray-500 mt-1">
        Perbarui informasi layanan yang dipilih.
    </p>

</div>


{{-- Form --}}
<div class="bg-white border border-gray-200 rounded-xl">

    <form
        method="POST"
        action="/layanan/{{ $layanan->id }}"
        class="p-6 space-y-5"
    >

        @csrf
        @method('PUT')


        {{-- Nama --}}
        <div>

            <label
                for="nama"
                class="block text-sm font-medium text-gray-700 mb-2"
            >
                Nama Layanan
            </label>

            <input
                type="text"
                id="nama"
                name="nama"
                value="{{ old('nama', $layanan->nama) }}"
                required
                class="w-full px-4 py-2.5
                       border border-gray-200 rounded-lg
                       text-sm
                       focus:outline-none
                       focus:ring-2
                       focus:ring-gray-200
                       focus:border-gray-400"
            >

            @error('nama')
                <p class="text-xs text-red-600 mt-1">
                    {{ $message }}
                </p>
            @enderror

        </div>


        {{-- Deskripsi --}}
        <div>

            <label
                for="deskripsi"
                class="block text-sm font-medium text-gray-700 mb-2"
            >
                Deskripsi
            </label>

            <textarea
                id="deskripsi"
                name="deskripsi"
                rows="4"
                class="w-full px-4 py-2.5
                       border border-gray-200 rounded-lg
                       text-sm resize-none
                       focus:outline-none
                       focus:ring-2
                       focus:ring-gray-200
                       focus:border-gray-400"
            >{{ old('deskripsi', $layanan->deskripsi) }}</textarea>

            @error('deskripsi')
                <p class="text-xs text-red-600 mt-1">
                    {{ $message }}
                </p>
            @enderror

        </div>


        {{-- Harga --}}
        <div>

            <label
                for="harga"
                class="block text-sm font-medium text-gray-700 mb-2"
            >
                Harga
            </label>

            <div class="relative">

                <span
                    class="absolute left-4 top-1/2
                           -translate-y-1/2
                           text-sm text-gray-500"
                >
                    Rp
                </span>

                <input
                    type="number"
                    id="harga"
                    name="harga"
                    value="{{ old('harga', $layanan->harga) }}"
                    min="0"
                    required
                    class="w-full pl-11 pr-4 py-2.5
                           border border-gray-200 rounded-lg
                           text-sm
                           focus:outline-none
                           focus:ring-2
                           focus:ring-gray-200
                           focus:border-gray-400"
                >

            </div>

            @error('harga')
                <p class="text-xs text-red-600 mt-1">
                    {{ $message }}
                </p>
            @enderror

        </div>


        {{-- Status --}}
        <div>

            <label
                for="status"
                class="block text-sm font-medium text-gray-700 mb-2"
            >
                Status
            </label>

            <select
                id="status"
                name="status"
                required
                class="w-full px-4 py-2.5
                       border border-gray-200 rounded-lg
                       text-sm bg-white
                       focus:outline-none
                       focus:ring-2
                       focus:ring-gray-200
                       focus:border-gray-400"
            >

                <option
                    value="1"
                    {{ old('status', $layanan->status) == '1' ? 'selected' : '' }}
                >
                    Aktif
                </option>

                <option
                    value="0"
                    {{ old('status', $layanan->status) == '0' ? 'selected' : '' }}
                >
                    Tidak Aktif
                </option>

            </select>

            @error('status')
                <p class="text-xs text-red-600 mt-1">
                    {{ $message }}
                </p>
            @enderror

        </div>


        {{-- Tombol --}}
        <div class="pt-4 border-t border-gray-100 flex justify-end gap-3">

            <a
                href="/layanan"
                class="px-4 py-2.5
                       border border-gray-200
                       rounded-lg
                       text-sm font-medium
                       text-gray-700
                       hover:bg-gray-50 transition"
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
                       hover:bg-gray-800 transition"
            >
                Simpan Perubahan
            </button>

        </div>

    </form>

</div>
```

</div>

@endsection
