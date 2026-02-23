<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Buku Tamu Digital</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-50 min-h-screen flex items-center justify-center font-sans antialiased text-black">
    <div class="bg-white p-8 border border-black/10 shadow-2xl w-full max-w-sm">
        <h1 class="text-2xl font-bold text-center mb-6 tracking-tight">Admin Login</h1>

        <form action="{{ route('admin.authenticate') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label for="username" class="block text-sm font-bold mb-2 uppercase tracking-wide">Username</label>
                <input type="text" name="username" id="username"
                    class="appearance-none border border-gray-300 w-full py-2 px-3 text-black leading-tight focus:outline-none focus:border-black focus:ring-1 focus:ring-black placeholder-gray-400 @error('username') border-red-500 @enderror"
                    value="{{ old('username') }}" required autofocus>
                @error('username')
                    <p class="text-red-600 text-xs italic mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="password" class="block text-sm font-bold mb-2 uppercase tracking-wide">Password</label>
                <input type="password" name="password" id="password"
                    class="appearance-none border border-gray-300 w-full py-2 px-3 text-black mb-3 leading-tight focus:outline-none focus:border-black focus:ring-1 focus:ring-black placeholder-gray-400"
                    required>
            </div>

            <div class="flex items-center justify-between">
                <button type="submit"
                    class="w-full bg-black hover:bg-gray-800 text-white font-bold py-2 px-4 focus:outline-none focus:shadow-outline transition-colors duration-200">
                    MASUK
                </button>
            </div>
        </form>
    </div>
</body>

</html>