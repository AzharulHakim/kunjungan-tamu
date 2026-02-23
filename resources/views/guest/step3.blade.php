@extends('layouts.guest')

@section('content')
    <h2 class="text-xl font-bold mb-6 text-center tracking-tight uppercase">Konfirmasi Data</h2>

    <div class="space-y-6">
        <div class="flex justify-center">
            <div class="p-1 border-2 border-black rounded-full">
                <img src="{{ $photo }}" alt="Foto Tamu"
                    class="w-32 h-32 object-cover rounded-full grayscale hover:grayscale-0 transition-all duration-300">
            </div>
        </div>

        <div class="bg-gray-50 p-6 rounded-none space-y-4 border border-black/5">
            <div>
                <span class="font-bold text-gray-500 text-xs uppercase tracking-wider block mb-1">Nama</span>
                <p class="text-black font-medium text-lg">{{ $guest['name'] }}</p>
            </div>
            <div>
                <span class="font-bold text-gray-500 text-xs uppercase tracking-wider block mb-1">Nama Instansi</span>
                <p class="text-black font-medium">{{ $guest['instansi'] }}</p>
            </div>
            <div>
                <span class="font-bold text-gray-500 text-xs uppercase tracking-wider block mb-1">Alamat</span>
                <p class="text-black font-medium">{{ $guest['address'] }}</p>
            </div>
            <div>
                <span class="font-bold text-gray-500 text-xs uppercase tracking-wider block mb-1">No HP</span>
                <p class="text-black font-medium">{{ $guest['phone'] }}</p>
            </div>
            <div>
                <span class="font-bold text-gray-500 text-xs uppercase tracking-wider block mb-1">Keperluan</span>
                <p class="text-black font-medium">{{ $guest['purpose'] }}</p>
            </div>
        </div>

        <div class="space-y-3">
            <form action="{{ route('guest.store') }}" method="POST">
                @csrf
                <button type="submit"
                    class="w-full py-3 px-4 rounded-none text-white font-bold uppercase tracking-wider bg-black hover:bg-gray-800 transition-colors duration-200">
                    Konfirmasi & Simpan
                </button>
            </form>

            <a href="{{ route('guest.step1') }}"
                class="block text-center w-full py-3 px-4 rounded-none text-black font-bold uppercase tracking-wider border-2 border-black bg-white hover:bg-gray-50 transition-colors duration-200">
                Edit Data
            </a>
        </div>
    </div>
@endsection