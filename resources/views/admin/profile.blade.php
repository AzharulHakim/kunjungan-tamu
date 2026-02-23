<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Admin - Buku Tamu Digital</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-white min-h-screen text-black font-sans antialiased">
    <nav class="bg-white border-b border-black/10 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex">
                    <div class="flex-shrink-0 flex items-center">
                        <a href="{{ route('admin.dashboard') }}"
                            class="text-xl font-bold tracking-tight hover:underline underline-offset-4">Admin Panel</a>
                    </div>
                </div>
                <div class="flex items-center gap-6">
                    <a href="{{ route('admin.dashboard') }}"
                        class="text-sm font-bold hover:underline underline-offset-4">DASHBOARD</a>
                    <a href="{{ route('admin.profile') }}"
                        class="text-sm font-bold underline underline-offset-4">PROFIL</a>
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="text-sm font-medium hover:underline underline-offset-4">LOGOUT</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8 text-black">

        <h2 class="text-2xl font-bold tracking-tight mb-8 uppercase border-b border-black/10 pb-4">Pengaturan Profil
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
            <!-- Change Password -->
            <div class="border border-black/10 p-6">
                <h3 class="text-lg font-bold mb-4 uppercase tracking-wide">Ganti Password Saya</h3>
                <form action="{{ route('admin.updatePassword') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block text-xs font-bold uppercase tracking-wide mb-2">Password Saat Ini</label>
                        <input type="password" name="current_password" required
                            class="w-full border border-gray-300 p-3 rounded-none focus:border-black focus:ring-1 focus:ring-black outline-none transition">
                        @error('current_password') <p class="text-red-600 text-xs mt-1 font-bold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-xs font-bold uppercase tracking-wide mb-2">Password Baru</label>
                        <input type="password" name="password" required
                            class="w-full border border-gray-300 p-3 rounded-none focus:border-black focus:ring-1 focus:ring-black outline-none transition">
                        @error('password') <p class="text-red-600 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-6">
                        <label class="block text-xs font-bold uppercase tracking-wide mb-2">Konfirmasi Password
                            Baru</label>
                        <input type="password" name="password_confirmation" required
                            class="w-full border border-gray-300 p-3 rounded-none focus:border-black focus:ring-1 focus:ring-black outline-none transition">
                    </div>

                    <button type="submit"
                        class="bg-black text-white px-6 py-3 text-sm font-bold uppercase tracking-wider hover:bg-gray-800 transition w-full">Simpan
                        Password</button>
                </form>
            </div>

            <!-- Add Admin -->
            <div class="border border-black/10 p-6">
                <h3 class="text-lg font-bold mb-4 uppercase tracking-wide">Tambah Admin Baru</h3>
                <form action="{{ route('admin.storeAdmin') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label class="block text-xs font-bold uppercase tracking-wide mb-2">Username</label>
                        <input type="text" name="username" required
                            class="w-full border border-gray-300 p-3 rounded-none focus:border-black focus:ring-1 focus:ring-black outline-none transition">
                        @error('username') <p class="text-red-600 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-6">
                        <label class="block text-xs font-bold uppercase tracking-wide mb-2">Password</label>
                        <input type="password" name="password" required
                            class="w-full border border-gray-300 p-3 rounded-none focus:border-black focus:ring-1 focus:ring-black outline-none transition">
                        @error('password') <p class="text-red-600 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit"
                        class="bg-black text-white px-6 py-3 text-sm font-bold uppercase tracking-wider hover:bg-gray-800 transition w-full">Tambah
                        Admin</button>
                </form>
            </div>
        </div>

        <!-- Admin Management -->
        <div class="mt-10 border border-black/10 p-6">
            <h3 class="text-lg font-bold mb-6 uppercase tracking-wide">Manajemen Admin Lain</h3>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-black/10 border-t border-black/10">
                    <thead>
                        <tr class="text-left">
                            <th class="px-4 py-3 text-xs font-bold uppercase tracking-wider text-gray-500">Username</th>
                            <th class="px-4 py-3 text-xs font-bold uppercase tracking-wider text-gray-500">Tanggal
                                Dibuat</th>
                            <th class="px-4 py-3 text-xs font-bold uppercase tracking-wider text-gray-500 text-right">
                                Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($admins as $admin)
                            <tr>
                                <td class="px-4 py-3 font-bold uppercase">
                                    {{ $admin->username }}
                                    @if($admin->id === Auth::id())
                                        <span
                                            class="ml-2 bg-black text-white text-[10px] px-2 py-0.5 rounded-none font-bold tracking-wider">ANDA</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-600 font-mono">
                                    {{ $admin->created_at->format('d/m/Y') }}
                                </td>
                                <td class="px-4 py-3 flex justify-end gap-3">
                                    @if($admin->id !== Auth::id())
                                        <form id="reset-form-{{ $admin->id }}"
                                            action="{{ route('admin.resetAdminPassword', $admin->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <button type="button"
                                                onclick="confirmReset('{{ $admin->id }}', '{{ $admin->username }}')"
                                                class="text-xs font-bold uppercase bg-gray-100 px-3 py-2 hover:bg-gray-200 transition">Reset
                                                Password</button>
                                        </form>

                                        <form action="{{ route('admin.deleteAdmin', $admin->id) }}" method="POST"
                                            onsubmit="return confirm('Hapus admin ini secara permanen?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="text-xs font-bold uppercase bg-red-600 text-white px-3 py-2 hover:bg-red-700 transition">Hapus</button>
                                        </form>
                                    @else
                                        <span class="text-xs text-gray-400 font-medium italic">Sedang Digunakan</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-4 py-6 text-center text-gray-400 text-sm">Tidak ada admin lain.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    @if(session('success'))
        <script>
            Swal.fire({
                title: 'SUKSES',
                text: "{{ session('success') }}",
                icon: 'success',
                confirmButtonColor: '#000000',
                confirmButtonText: 'OK',
                customClass: { popup: 'rounded-none border border-black', confirmButton: 'rounded-none' }
            });
        </script>
    @endif

    @if(session('error'))
        <script>
            Swal.fire({
                title: 'ERROR',
                text: "{{ session('error') }}",
                icon: 'error',
                confirmButtonColor: '#000000',
                confirmButtonText: 'OK',
                customClass: { popup: 'rounded-none border border-black', confirmButton: 'rounded-none' }
            });
        </script>
    @endif

    @if(session('generated_password'))
        <script>
            Swal.fire({
                title: 'PASSWORD DIRESET',
                html: `Password baru untuk <b>{{ session('reset_user') }}</b> adalah:<br><br><span class="text-2xl font-mono font-bold">{{ session('generated_password') }}</span><br><br>Harap dicatat karena tidak akan muncul lagi.`,
                icon: 'success',
                confirmButtonColor: '#000000',
                confirmButtonText: 'OK',
                customClass: { popup: 'rounded-none border border-black', confirmButton: 'rounded-none' }
            });
        </script>
    @endif

    <script>
        function confirmReset(id, username) {
            Swal.fire({
                title: 'KONFIRMASI RESET',
                text: `Reset password untuk admin ${username}?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#000000',
                cancelButtonColor: '#ffffff',
                confirmButtonText: 'YA, RESET',
                cancelButtonText: 'BATAL',
                reverseButtons: true,
                customClass: {
                    popup: 'rounded-none border border-black',
                    confirmButton: 'rounded-none border border-black px-6 py-2 font-bold uppercase text-sm',
                    cancelButton: 'rounded-none border border-black text-black px-6 py-2 font-bold uppercase text-sm hover:bg-gray-100'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('reset-form-' + id).submit();
                }
            });
        }
    </script>
</body>

</html>