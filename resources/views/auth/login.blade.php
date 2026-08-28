<!DOCTYPE html>

<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

```
<title>Login - Sistem Pemesanan Layanan</title>

@vite(['resources/css/app.css', 'resources/js/app.js'])
```

</head>

<body class="min-h-screen bg-gray-50 flex items-center justify-center px-4">

```
<div class="w-full max-w-md">

    {{-- Logo --}}
    <div class="text-center mb-8">

        <div class="w-12 h-12 bg-gray-900 rounded-xl
                    flex items-center justify-center mx-auto mb-4">

            <svg
                class="w-6 h-6 text-white"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="1.8"
                    d="M20 7h-4V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v2H4a2 2 0 00-2 2v9a2 2 0 002 2h16a2 2 0 002-2V9a2 2 0 00-2-2z"
                />

                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="1.8"
                    d="M8 7h8"
                />
            </svg>

        </div>

        <h1 class="text-xl font-bold text-gray-900">
            Sistem Pemesanan Layanan
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            Masuk ke akun administrator
        </p>

    </div>


    {{-- Login Card --}}
    <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm">

        <h2 class="text-lg font-semibold text-gray-900 mb-1">
            Login
        </h2>

        <p class="text-sm text-gray-500 mb-6">
            Silakan masukkan email dan password Anda.
        </p>


        {{-- Error --}}
        @if ($errors->any())

            <div class="mb-5 bg-red-50 border border-red-200
                        rounded-lg p-3">

                @foreach ($errors->all() as $error)

                    <p class="text-sm text-red-600">
                        {{ $error }}
                    </p>

                @endforeach

            </div>

        @endif


        <form method="POST" action="/login">

            @csrf

            {{-- Email --}}
            <div class="mb-5">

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
                    value="{{ old('email') }}"
                    placeholder="admin@layanan.com"
                    required
                    autofocus
                    class="w-full px-4 py-2.5 border border-gray-200
                           rounded-lg text-sm
                           focus:outline-none focus:ring-2
                           focus:ring-gray-200 focus:border-gray-400"
                >

            </div>


            {{-- Password --}}
            <div class="mb-6">

                <label
                    for="password"
                    class="block text-sm font-medium text-gray-700 mb-2"
                >
                    Password
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password"
                    required
                    class="w-full px-4 py-2.5 border border-gray-200
                           rounded-lg text-sm
                           focus:outline-none focus:ring-2
                           focus:ring-gray-200 focus:border-gray-400"
                >

            </div>


            {{-- Button --}}
            <button
                type="submit"
                class="w-full bg-gray-900 text-white
                       py-2.5 rounded-lg text-sm font-medium
                       hover:bg-gray-800 transition"
            >
                Masuk
            </button>

        </form>

    </div>


    {{-- Footer --}}
    <p class="text-center text-xs text-gray-400 mt-6">
        Sistem Pemesanan Layanan
    </p>

</div>
```

</body>

</html>
