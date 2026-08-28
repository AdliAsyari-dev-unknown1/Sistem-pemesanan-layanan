@extends('layouts.app')

@section('title', 'Detail Pelanggan')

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
        Detail Pelanggan
    </h1>

    <p class="text-sm text-gray-500 mt-1">
        Informasi lengkap pelanggan.
    </p>
</div>


<div class="bg-white border border-gray-200 rounded-xl overflow-hidden">

    {{-- Identitas --}}
    <div class="px-6 py-5 border-b border-gray-200">

        <div class="flex items-center gap-4">

            <div class="w-12 h-12 rounded-full bg-gray-100
                        flex items-center justify-center">

                <svg
                    class="w-6 h-6 text-gray-500"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <circle
                        cx="12"
                        cy="8"
                        r="3.5"
                        stroke-width="1.8"
                    />

                    <path
                        stroke-linecap="round"
                        stroke-width="1.8"
                        d="M5 20a7 7 0 0114 0"
                    />

                </svg>

            </div>

            <div>

                <h2 class="font-semibold text-gray-900">
                    {{ $pelanggan->nama }}
                </h2>

                <p class="text-sm text-gray-500">
                    Pelanggan
                </p>

            </div>

        </div>

    </div>


    {{-- Informasi pelanggan --}}
    <div class="divide-y divide-gray-100">

        <div class="px-6 py-4">

            <p class="text-xs font-medium text-gray-500 uppercase">
                Nama
            </p>

            <p class="text-sm text-gray-900 mt-1">
                {{ $pelanggan->nama }}
            </p>

        </div>


        <div class="px-6 py-4">

            <p class="text-xs font-medium text-gray-500 uppercase">
                Email
            </p>

            <p class="text-sm text-gray-900 mt-1">
                {{ $pelanggan->email ?: '-' }}
            </p>

        </div>


        <div class="px-6 py-4">

            <p class="text-xs font-medium text-gray-500 uppercase">
                Nomor Telepon
            </p>

            <p class="text-sm text-gray-900 mt-1">
                {{ $pelanggan->telepon ?: '-' }}
            </p>

        </div>


        <div class="px-6 py-4">

            <p class="text-xs font-medium text-gray-500 uppercase">
                Alamat
            </p>

            <p class="text-sm text-gray-900 mt-1">
                {{ $pelanggan->alamat ?: '-' }}
            </p>

        </div>

    </div>


    {{-- Tombol --}}
    <div class="px-6 py-4 bg-gray-50 border-t border-gray-200
                flex justify-end gap-3">

        <a
            href="/pelanggan"
            class="px-4 py-2.5
                   border border-gray-200
                   rounded-lg
                   text-sm font-medium
                   text-gray-700
                   bg-white
                   hover:bg-gray-100 transition"
        >
            Kembali
        </a>

        <a
            href="/pelanggan/{{ $pelanggan->id }}/edit"
            class="px-4 py-2.5
                   bg-gray-900
                   text-white
                   rounded-lg
                   text-sm font-medium
                   hover:bg-gray-800 transition"
        >
            Edit Pelanggan
        </a>

    </div>

</div>
```

</div>

@endsection
