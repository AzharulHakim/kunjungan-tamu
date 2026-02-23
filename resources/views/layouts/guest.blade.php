<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Tamu Digital</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-100 text-black min-h-screen flex flex-col items-center justify-center px-4 font-sans antialiased">
    <div class="w-full max-w-md bg-white rounded-none border border-black/10 shadow-xl overflow-hidden">
        <div class="bg-black p-6 text-center">
            <h1 class="text-2xl font-bold text-white tracking-tight">Buku Tamu Digital</h1>
            <p class="text-gray-300 text-sm mt-1">Silakan isi data kunjungan Anda</p>
        </div>
        <div class="p-6">
            @if(session('success'))
                <script>
                    Swal.fire({
                        title: 'Berhasil!',
                        text: '{{ session('success') }}',
                        icon: 'success',
                        confirmButtonColor: '#000000',
                        confirmButtonText: 'OK',
                        customClass: {
                            popup: 'rounded-none border border-black'
                        }
                    });
                </script>
            @endif
            @if(session('error'))
                <div class="bg-white border border-black text-black p-4 mb-4 text-sm" role="alert">
                    <p class="font-bold">Error</p>
                    <p>{{ session('error') }}</p>
                </div>
            @endif

            @yield('content')
        </div>
    </div>
</body>

</html>