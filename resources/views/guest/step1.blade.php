@extends('layouts.guest')

@section('content')
    <form action="{{ route('guest.postStep1') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label for="name" class="block text-sm font-medium text-black uppercase tracking-wide">Nama Lengkap</label>
            <input type="text" name="name" id="name" maxlength="25" required
                value="{{ old('name', session('guest.name')) }}"
                class="mt-1 block w-full rounded-none border-gray-300 shadow-sm focus:border-black focus:ring focus:ring-black focus:ring-opacity-50 p-3 border text-black placeholder-gray-400 @error('name') border-red-500 @enderror"
                placeholder="NAMA ANDA">
            <p class="text-xs text-gray-500 mt-1">Maksimal 25 karakter</p>
            @error('name')
                <p class="text-red-600 text-xs mt-1 font-bold">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="instansi" class="block text-sm font-medium text-black uppercase tracking-wide">Nama Instansi</label>
            <input type="text" name="instansi" id="instansi" required maxlength="25"
                value="{{ old('instansi', session('guest.instansi')) }}"
                class="mt-1 block w-full rounded-none border-gray-300 shadow-sm focus:border-black focus:ring focus:ring-black focus:ring-opacity-50 p-3 border text-black placeholder-gray-400 @error('instansi') border-red-500 @enderror"
                placeholder="ASAL INSTANSI ANDA">
            <p class="text-xs text-gray-500 mt-1">Maksimal 25 karakter</p>
            @error('instansi')
                <p class="text-red-600 text-xs mt-1 font-bold">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="address" class="block text-sm font-medium text-black uppercase tracking-wide">Alamat</label>
            <textarea name="address" id="address" rows="2" maxlength="50" required
                class="mt-1 block w-full rounded-none border-gray-300 shadow-sm focus:border-black focus:ring focus:ring-black focus:ring-opacity-50 p-3 border text-black placeholder-gray-400 @error('address') border-red-500 @enderror"
                placeholder="ALAMAT ANDA">{{ old('address', session('guest.address')) }}</textarea>
            <p class="text-xs text-gray-500 mt-1">Maksimal 50 karakter</p>
            @error('address')
                <p class="text-red-600 text-xs mt-1 font-bold">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="phone" class="block text-sm font-medium text-black uppercase tracking-wide">Nomor HP
                (WhatsApp)</label>
            <input type="tel" name="phone" id="phone" maxlength="13" required
                value="{{ old('phone', session('guest.phone')) }}"
                class="mt-1 block w-full rounded-none border-gray-300 shadow-sm focus:border-black focus:ring focus:ring-black focus:ring-opacity-50 p-3 border text-black placeholder-gray-400 @error('phone') border-red-500 @enderror"
                placeholder="08...">
            <p class="text-xs text-gray-500 mt-1">Maksimal 13 angka</p>
            <p id="phone-error" class="text-red-600 text-xs mt-1 hidden font-medium">Hanya bisa diisi dengan angka</p>
            @error('phone')
                <p class="text-red-600 text-xs mt-1 font-bold">{{ $message }}</p>
            @enderror
            <script>
                document.getElementById('phone').addEventListener('input', function (e) {
                    const originalValue = this.value;
                    const numericValue = originalValue.replace(/[^0-9]/g, '');

                    if (originalValue !== numericValue) {
                        this.value = numericValue;
                        const errorMsg = document.getElementById('phone-error');
                        errorMsg.classList.remove('hidden');

                        // Clear timeout if exists to prevent early hiding
                        if (this.errorTimeout) clearTimeout(this.errorTimeout);

                        this.errorTimeout = setTimeout(() => {
                            errorMsg.classList.add('hidden');
                        }, 3000);
                    }
                });
            </script>
        </div>

        <div>
            <label for="purpose" class="block text-sm font-medium text-black uppercase tracking-wide">Keperluan
                Kunjungan</label>
            <textarea name="purpose" id="purpose" rows="3" maxlength="50" required
                class="mt-1 block w-full rounded-none border-gray-300 shadow-sm focus:border-black focus:ring focus:ring-black focus:ring-opacity-50 p-3 border text-black placeholder-gray-400 @error('purpose') border-red-500 @enderror"
                placeholder="TUJUAN KUNJUNGAN ANDA">{{ old('purpose', session('guest.purpose')) }}</textarea>
            <p class="text-xs text-gray-500 mt-1">Maksimal 50 karakter</p>
            @error('purpose')
                <p class="text-red-600 text-xs mt-1 font-bold">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit"
            class="w-full flex justify-center py-3 px-4 border border-transparent rounded-none shadow-sm text-sm font-bold uppercase tracking-wider text-white bg-black hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-black transition-colors duration-200">
            Lanjut
        </button>
    </form>

    <div class="mt-10">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Riwayat Kunjungan Terakhir</h3>
        <div class="flex flex-col">
            <div class="-my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                <div class="py-2 align-middle inline-block min-w-full sm:px-6 lg:px-8">
                    <div class="shadow overflow-hidden border-b border-gray-200 sm:rounded-lg">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        No
                                    </th>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Nama
                                    </th>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Instansi
                                    </th>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Keperluan
                                    </th>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Waktu
                                    </th>
                                    <th scope="col"
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Detail
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($guests as $index => $guest)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $index + 1 }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            {{ Str::limit($guest->name, 6) }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ Str::limit($guest->instansi, 6) }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ Str::limit($guest->purpose, 6) }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $guest->created_at->format('d/m/Y H:i') }} WIB
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            <button type="button"
                                                onclick="showGuestDetail('{{ addslashes(preg_replace('/[\r\n]+/', ' ', $guest->name)) }}', '{{ addslashes(preg_replace('/[\r\n]+/', ' ', $guest->instansi)) }}', '{{ addslashes(preg_replace('/[\r\n]+/', ' ', $guest->address ?? '-')) }}', '{{ addslashes(preg_replace('/[\r\n]+/', ' ', $guest->purpose)) }}', '{{ $guest->created_at->format('d/m/Y H:i') }}')"
                                                class="text-black underline text-xs font-bold uppercase hover:no-underline">
                                                LIHAT
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                                            Belum ada data kunjungan.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function showGuestDetail(name, instansi, address, purpose, time) {
            Swal.fire({
                confirmButtonColor: '#000000',
                background: '#ffffff',
                color: '#000000',
                borderRadius: '0',
                customClass: {
                    popup: 'rounded-none border border-black',
                    confirmButton: 'rounded-none border border-black px-6 py-2 font-bold uppercase text-sm'
                },
                title: 'DETAIL KUNJUNGAN',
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
                                    <div class="mb-4">
                                        <p class="text-xs text-gray-500 uppercase tracking-wide">Waktu</p>
                                        <p class="font-medium font-mono text-sm">${time}</p>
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
    </script>
@endsection