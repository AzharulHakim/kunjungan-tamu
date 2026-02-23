<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Buku Tamu Digital</title>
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
                        <h1 class="text-xl font-bold tracking-tight">Admin Panel</h1>
                    </div>
                </div>
                <div class="flex items-center gap-6">
                    <a href="{{ route('admin.dashboard') }}"
                        class="text-sm font-bold underline underline-offset-4">DASHBOARD</a>
                    <a href="{{ route('admin.profile') }}"
                        class="text-sm font-bold hover:underline underline-offset-4">PROFIL</a>
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="text-sm font-medium hover:underline underline-offset-4">LOGOUT</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden sm:rounded-none">
            <div class="p-0 bg-white">
                <div
                    class="flex flex-col xl:flex-row justify-between items-end mb-8 border-b border-black/10 pb-6 gap-6">
                    <h2 class="text-2xl font-bold tracking-tight w-full xl:w-auto">Daftar Kunjungan</h2>

                    <div class="flex flex-col md:flex-row gap-4 w-full xl:w-auto items-end">
                        <!-- Export Form -->
                        <form action="{{ route('admin.guests.export') }}" method="POST"
                            class="flex flex-col sm:flex-row gap-2 w-full md:w-auto">
                            @csrf
                            <div class="flex items-center gap-2">
                                <input type="date" name="start_date" required
                                    class="border-black border-2 rounded-none shadow-none text-sm focus:ring-0 focus:outline-none h-10 px-3 uppercase">
                                <span class="text-gray-400">-</span>
                                <input type="date" name="end_date" required
                                    class="border-black border-2 rounded-none shadow-none text-sm focus:ring-0 focus:outline-none h-10 px-3 uppercase">
                            </div>
                            <button type="submit"
                                class="bg-white border-2 border-black text-black px-6 py-2 rounded-none text-sm font-bold hover:bg-gray-50 transition h-10 uppercase tracking-wider whitespace-nowrap">
                                Export Excel
                            </button>
                        </form>

                        <!-- Delete Form -->
                        <form action="{{ route('admin.guests.destroyDateRange') }}" method="POST"
                            class="flex flex-col sm:flex-row gap-2 w-full md:w-auto" id="bulk-delete-form"
                            onsubmit="return confirmBulkDelete(event)">
                            @csrf
                            <div class="flex items-center gap-2">
                                <input type="date" name="start_date" required
                                    class="border-black border-2 rounded-none shadow-none text-sm focus:ring-0 focus:outline-none h-10 px-3 uppercase">
                                <span class="text-gray-400">-</span>
                                <input type="date" name="end_date" required
                                    class="border-black border-2 rounded-none shadow-none text-sm focus:ring-0 focus:outline-none h-10 px-3 uppercase">
                            </div>
                            <button type="submit"
                                class="bg-black text-white px-6 py-2 rounded-none text-sm font-bold hover:bg-gray-800 transition h-10 uppercase tracking-wider whitespace-nowrap">
                                Hapus Data
                            </button>
                        </form>
                    </div>
                </div>

                @if($errors->any())
                    <div class="border border-black p-4 mb-6 text-sm" role="alert">
                        <p class="font-bold border-b border-black/10 pb-2 mb-2">ERROR</p>
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-black/10 border-t border-black/10">
                        <thead class="bg-white">
                            <tr>
                                <th scope="col"
                                    class="hidden md:table-cell px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-gray-500">
                                    Waktu</th>
                                <th scope="col"
                                    class="hidden sm:table-cell px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-gray-500">
                                    Foto</th>
                                <th scope="col"
                                    class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-gray-500">
                                    Nama</th>
                                <th scope="col"
                                    class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-gray-500">
                                    Instansi</th>
                                <th scope="col"
                                    class="hidden xl:table-cell px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-gray-500">
                                    Alamat</th>
                                <th scope="col"
                                    class="hidden lg:table-cell px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-gray-500">
                                    No HP</th>
                                <th scope="col"
                                    class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-gray-500">
                                    Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @foreach($guests as $guest)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td
                                        class="hidden md:table-cell px-6 py-4 whitespace-nowrap text-sm text-gray-600 font-mono">
                                        {{ $guest->created_at->setTimezone('Asia/Jakarta')->format('d/m/Y H:i') }}
                                    </td>
                                    <td class="hidden sm:table-cell px-6 py-4 whitespace-nowrap">
                                        <div class="h-10 w-10 overflow-hidden bg-gray-100 border border-gray-200">
                                            <img src="{{ Storage::url($guest->photo_path) }}" alt="Foto"
                                                class="h-full w-full object-cover transition-all duration-300 cursor-pointer"
                                                onclick="window.open(this.src, '_blank')">
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-black">
                                        {{ Str::limit($guest->name, 20) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                        {{ Str::limit($guest->instansi, 20) }}
                                    </td>
                                    <td class="hidden xl:table-cell px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                        {{ Str::limit($guest->address, 20) }}
                                    </td>
                                    <td
                                        class="hidden lg:table-cell px-6 py-4 whitespace-nowrap text-sm text-gray-600 font-mono">
                                        {{ $guest->phone }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium flex items-center gap-4">
                                        <!-- View Button -->
                                        <button
                                            onclick="showDetails('{{ addslashes(preg_replace('/[\r\n]+/', ' ', $guest->name)) }}', '{{ addslashes(preg_replace('/[\r\n]+/', ' ', $guest->instansi)) }}', '{{ addslashes(preg_replace('/[\r\n]+/', ' ', $guest->address ?? '-')) }}', '{{ addslashes(preg_replace('/[\r\n]+/', ' ', $guest->purpose)) }}')"
                                            class="text-black underline underline-offset-2 hover:no-underline text-xs uppercase font-bold tracking-wide"
                                            title="Lihat Detail">
                                            Detail
                                        </button>

                                        <!-- Delete Button -->
                                        <form action="{{ route('admin.guests.destroy', $guest->id) }}" method="POST"
                                            class="inline-block" id="delete-form-{{ $guest->id }}"
                                            onsubmit="return confirmDelete(event, '{{ $guest->id }}')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-gray-400 hover:text-black transition-colors"
                                                title="Hapus Data">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                    stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                                </svg>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script>
        const swalConfig = {
            confirmButtonColor: '#000000',
            cancelButtonColor: '#ffffff',
            background: '#ffffff',
            color: '#000000',
            borderRadius: '0',
            customClass: {
                popup: 'rounded-none border border-black',
                confirmButton: 'rounded-none border border-black px-6 py-2 font-bold uppercase text-sm',
                cancelButton: 'rounded-none border border-black text-black px-6 py-2 font-bold uppercase text-sm hover:bg-gray-100'
            }
        };

        function showDetails(name, instansi, address, purpose) {
            Swal.fire({
                ...swalConfig,
                title: 'DETAIL',
                html: `
                    <div class="text-left mt-4 border-t border-black/10 pt-4">
                        <div class="mb-4">
                            <p class="text-xs text-gray-500 uppercase tracking-wide">Nama</p>
                            <p class="font-bold text-lg">${name}</p>
                        </div>
                        <div class="mb-4">
                            <p class="text-xs text-gray-500 uppercase tracking-wide">Instansi</p>
                            <p class="font-medium">${instansi}</p>
                        </div>
                        <div class="mb-4">
                            <p class="text-xs text-gray-500 uppercase tracking-wide">Alamat</p>
                            <p class="font-medium">${address}</p>
                        </div>
                        <div class="mb-2">
                            <p class="text-xs text-gray-500 uppercase tracking-wide">Keperluan</p>
                            <p class="bg-gray-50 p-4 border border-black/5 text-sm mt-1">${purpose}</p>
                        </div>
                    </div>
                `,
                confirmButtonText: 'TUTUP'
            });
        }

        function confirmDelete(event, id) {
            event.preventDefault();
            Swal.fire({
                ...swalConfig,
                title: 'HAPUS DATA?',
                text: "Data ini tidak dapat dikembalikan.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'YA, HAPUS',
                cancelButtonText: 'BATAL',
                iconColor: '#000'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }

        function confirmBulkDelete(event) {
            event.preventDefault();
            Swal.fire({
                ...swalConfig,
                title: 'HAPUS DATA?',
                text: "Semua data dalam rentang terpilih akan dihapus.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'YA, HAPUS SEMUA',
                cancelButtonText: 'BATAL',
                iconColor: '#000'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('bulk-delete-form').submit();
                }
            });
        }

        @if(session('success'))
            Swal.fire({
                ...swalConfig,
                title: 'BERHASIL',
                text: "{{ session('success') }}",
                icon: 'success',
                confirmButtonText: 'OK',
                iconColor: '#000'
            });
        @endif
    </script>
</body>

</html>