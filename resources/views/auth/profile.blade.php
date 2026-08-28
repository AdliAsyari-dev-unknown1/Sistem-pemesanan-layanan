@extends('layouts.app')

@section('title', 'Profil Administrator')

@section('content')

<div class="max-w-3xl mx-auto space-y-6">

```
{{-- Header halaman --}}
<div>

    <h1 class="text-2xl font-bold text-gray-900">
        Profil Administrator
    </h1>

    <p class="text-sm text-gray-500 mt-1">
        Kelola informasi akun administrator.
    </p>

</div>


{{-- Notifikasi berhasil --}}
@if (session('success'))

    <div class="bg-gray-100 border border-gray-200
                text-gray-700 px-4 py-3 rounded-lg text-sm">
        {{ session('success') }}
    </div>

@endif


{{-- Error validasi --}}
@if ($errors->any())

    <div class="bg-gray-50 border border-gray-200
                text-gray-700 px-4 py-3 rounded-lg text-sm">

        <p class="font-medium mb-1">
            Periksa kembali data berikut:
        </p>

        <ul class="list-disc list-inside text-gray-600">

            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach

        </ul>

    </div>

@endif


{{-- Form profil --}}
<div class="bg-white border border-gray-200 rounded-xl">

    <form
        method="POST"
        action="/profil"
        class="p-6 space-y-6"
    >

        @csrf
        @method('PUT')


        {{-- Informasi akun --}}
        <div class="flex items-center gap-4 pb-5 border-b border-gray-100">

            <div class="w-14 h-14 rounded-full bg-gray-100
                        flex items-center justify-center">

                <svg
                    class="w-7 h-7 text-gray-500"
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

                <p class="font-semibold text-gray-900">
                    {{ $user->name }}
                </p>

                <p class="text-sm text-gray-500">
                    Administrator
                </p>

            </div>

        </div>


        {{-- Nama --}}
        <div>

            <label
                for="name"
                class="block text-sm font-medium text-gray-700 mb-2"
            >
                Nama
            </label>

            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', $user->name) }}"
                required
                class="w-full px-4 py-2.5
                       border border-gray-200 rounded-lg
                       text-sm
                       focus:outline-none
                       focus:ring-2 focus:ring-gray-200
                       focus:border-gray-400"
            >

            @error('name')
                <p class="text-xs text-red-600 mt-1">
                    {{ $message }}
                </p>
            @enderror

        </div>


        {{-- Email --}}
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
                value="{{ old('email', $user->email) }}"
                required
                class="w-full px-4 py-2.5
                       border border-gray-200 rounded-lg
                       text-sm
                       focus:outline-none
                       focus:ring-2 focus:ring-gray-200
                       focus:border-gray-400"
            >

            @error('email')
                <p class="text-xs text-red-600 mt-1">
                    {{ $message }}
                </p>
            @enderror

        </div>


        {{-- Password baru --}}
        <div>

            <label
                for="password"
                class="block text-sm font-medium text-gray-700 mb-2"
            >
                Password Baru
            </label>

            <input
                type="password"
                id="password"
                name="password"
                placeholder="Kosongkan jika tidak ingin mengubah"
                class="w-full px-4 py-2.5
                       border border-gray-200 rounded-lg
                       text-sm
                       focus:outline-none
                       focus:ring-2 focus:ring-gray-200
                       focus:border-gray-400"
            >

            <p class="text-xs text-gray-500 mt-1">
                Minimal 8 karakter.
            </p>

            @error('password')
                <p class="text-xs text-red-600 mt-1">
                    {{ $message }}
                </p>
            @enderror

        </div>


        {{-- Konfirmasi password --}}
        <div>

            <label
                for="password_confirmation"
                class="block text-sm font-medium text-gray-700 mb-2"
            >
                Konfirmasi Password Baru
            </label>

            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                placeholder="Ulangi password baru"
                class="w-full px-4 py-2.5
                       border border-gray-200 rounded-lg
                       text-sm
                       focus:outline-none
                       focus:ring-2 focus:ring-gray-200
                       focus:border-gray-400"
            >

        </div>


        {{-- Tombol --}}
        <div class="pt-4 border-t border-gray-100
                    flex justify-end gap-3">

            <a
                href="/"
                class="px-4 py-2.5
                       border border-gray-200
                       rounded-lg
                       text-sm font-medium
                       text-gray-700
                       bg-white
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
