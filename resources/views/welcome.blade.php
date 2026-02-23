<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>

<body
    class="bg-white text-black font-sans antialiased min-h-screen flex flex-col selection:bg-black selection:text-white">
    <header class="w-full max-w-7xl mx-auto px-6 py-6 flex justify-between items-center">
        <div class="text-xl font-bold tracking-tighter">Buku Tamu</div>
        <nav class="flex gap-4 text-sm font-medium">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="hover:underline underline-offset-4 decoration-2">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="hover:underline underline-offset-4 decoration-2">Log in</a>
                @endauth
            @endif
        </nav>
    </header>

    <main class="flex-grow flex flex-col items-center justify-center px-6 text-center">
        <h1 class="text-5xl md:text-7xl font-bold tracking-tighter mb-6 relative">
            Selamat Datang.
            <span class="absolute -bottom-2 left-0 w-full h-1 bg-black hidden md:block"></span>
        </h1>
        <p class="text-lg md:text-xl text-neutral-600 max-w-2xl mx-auto mb-10 leading-relaxed">
            Sistem buku tamu digital yang modern, cepat, dan efisien. Silakan isi data kunjungan Anda.
        </p>

        <div class="flex flex-col sm:flex-row gap-4">
            <a href="{{ url('/guest/step1') }}"
                class="group relative inline-flex h-12 items-center justify-center overflow-hidden rounded-none border border-black bg-black px-8 font-medium text-white transition-all duration-300 hover:bg-white hover:text-black focus:outline-none focus:ring-2 focus:ring-black focus:ring-offset-2">
                <span class="mr-2">Mulai Isi Buku Tamu</span>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="h-4 w-4 transition-transform duration-300 group-hover:translate-x-1">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                </svg>
            </a>
            @if (Route::has('login'))
                @auth
                @else
                    <a href="{{ route('login') }}"
                        class="inline-flex h-12 items-center justify-center rounded-none border border-gray-200 bg-white px-8 font-medium text-black transition-colors hover:border-black hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-black focus:ring-offset-2">
                        Admin Login
                    </a>
                @endauth
            @endif
        </div>
    </main>

    <footer class="w-full max-w-7xl mx-auto px-6 py-6 text-center text-xs text-neutral-400">
        &copy; {{ date('Y') }} Buku Tamu Digital. All rights reserved.
    </footer>
</body>

</html>