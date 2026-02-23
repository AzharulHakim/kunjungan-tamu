@extends('layouts.guest')

@section('content')
    <div class="text-center">
        <h2 class="text-xl font-bold mb-6 tracking-tight">AMBIL FOTO SELFIE</h2>

        <div id="camera-container"
            class="mb-6 relative rounded-none overflow-hidden bg-gray-100 aspect-[4/3] flex items-center justify-center border-2 border-black/10">
            <!-- Video Element -->
            <video id="video" class="w-full h-full object-cover absolute inset-0 z-10 bg-black" autoplay playsinline
                muted></video>
            <canvas id="canvas" class="hidden"></canvas>
            <img id="photo-preview" class="hidden w-full h-full object-cover absolute inset-0 z-20" alt="Preview">

            <!-- Safe Area Guide -->
            <div
                class="absolute inset-0 border-2 border-white/50 pointer-events-none m-8 rounded-full border-dashed z-30 opacity-50">
            </div>

            <!-- Loading State (visible behind video/when video loading) -->
            <div id="camera-placeholder" class="text-gray-400 z-0 flex flex-col items-center">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="w-12 h-12 mb-2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z" />
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0ZM18.75 10.5h.008v.008h-.008V10.5Z" />
                </svg>
                <p class="text-sm font-medium">Menghubungkan Kamera...</p>
            </div>

            <!-- Error Message Overlay -->
            <div id="error-message"
                class="hidden absolute inset-0 bg-white z-50 flex flex-col items-center justify-center p-6 text-center border-2 border-red-500">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="red"
                    class="w-10 h-10 mb-3">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                </svg>
                <p class="text-red-600 font-bold mb-2 uppercase">Kamera Tidak Dapat Diakses</p>
                <p class="text-sm text-gray-800 mb-6 leading-relaxed" id="error-text">Browser memblokir akses kamera.</p>
                <button type="button" onclick="location.reload()"
                    class="bg-black text-white px-6 py-3 text-sm font-bold hover:bg-gray-800 transition rounded-none uppercase">Coba
                    Lagi</button>
            </div>
        </div>

        <div class="space-y-4">
            <button id="snap-btn"
                class="w-full text-white py-3 rounded-none font-bold uppercase tracking-wider bg-black hover:bg-gray-800 transition-colors duration-200 disabled:opacity-50 disabled:cursor-not-allowed">
                AMBIL FOTO
            </button>
            <button id="retake-btn"
                class="hidden w-full text-black py-3 rounded-none font-bold uppercase tracking-wider border-2 border-black bg-white hover:bg-gray-50 transition-colors duration-200">
                ULANGI FOTO
            </button>
        </div>

        <form action="{{ route('guest.postStep2') }}" method="POST" id="photo-form" class="mt-4 hidden">
            @csrf
            <input type="hidden" name="photo" id="photo-input">
            <button type="submit"
                class="w-full text-white py-3 rounded-none font-bold uppercase tracking-wider bg-black hover:bg-gray-800 transition-colors duration-200">
                LANJUT
            </button>
        </form>
    </div>

    <script>
        const video = document.getElementById('video');
        const canvas = document.getElementById('canvas');
        const photoPreview = document.getElementById('photo-preview');
        const snapBtn = document.getElementById('snap-btn');
        const retakeBtn = document.getElementById('retake-btn');
        const photoForm = document.getElementById('photo-form');
        const photoInput = document.getElementById('photo-input');
        const errorDiv = document.getElementById('error-message');
        const errorText = document.getElementById('error-text');

        function showError(message) {
            console.error(message);
            errorDiv.classList.remove('hidden');
            errorText.innerHTML = message; // Use innerHTML to allow line breaks
            snapBtn.disabled = true;
            // Ensure video doesn't overlap error
            video.classList.add('hidden');
        }

        function checkRequirements() {
            // 1. Check for Secure Context
            if (!window.isSecureContext &&
                window.location.hostname !== 'localhost' &&
                window.location.hostname !== '127.0.0.1') {

                showError(`
                        Fitur kamera memerlukan koneksi aman (HTTPS).<br><br>
                        <strong>Solusi:</strong><br>
                        1. Gunakan <code>http://localhost</code> atau <code>http://127.0.0.1</code><br>
                        2. Atau aktifkan SSL/HTTPS pada server Anda.
                    `);
                return false;
            }

            // 2. Check Browser Support
            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                showError("Browser Anda tidak mendukung akses kamera. Silakan gunakan Chrome, Firefox, atau Safari terbaru.");
                return false;
            }

            return true;
        }

        async function initCamera() {
            if (!checkRequirements()) return;

            try {
                const stream = await navigator.mediaDevices.getUserMedia({
                    video: {
                        facingMode: "user",
                        width: { ideal: 1280 },
                        height: { ideal: 720 }
                    }
                });

                video.srcObject = stream;

                // Explicitly play content
                try {
                    await video.play();
                } catch (playError) {
                    console.warn("Autoplay blocked, attempting interaction", playError);
                }

            } catch (err) {
                let msg = "Pastikan izin kamera diberikan dan tidak sedang digunakan aplikasi lain.";

                if (err.name === 'NotAllowedError' || err.name === 'PermissionDeniedError') {
                    msg = "<strong>Izin Ditolak:</strong><br>Silakan klik ikon kunci/kamera di address bar dan izinkan akses kamera.";
                } else if (err.name === 'NotFoundError' || err.name === 'DevicesNotFoundError') {
                    msg = "Tidak ada kamera yang terdeteksi pada perangkat ini.";
                } else if (err.name === 'NotReadableError' || err.name === 'TrackStartError') {
                    msg = "Kamera sedang digunakan oleh aplikasi lain.";
                } else if (err.name === 'OverconstrainedError') {
                    msg = "Kamera tidak memenuhi persyaratan resolusi.";
                }

                showError(msg);
            }
        }

        // Add event listeners
        snapBtn.addEventListener('click', () => {
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            const ctx = canvas.getContext('2d');

            // Flip horizontal if using user facing mode (mirror effect)
            // ctx.translate(canvas.width, 0);
            // ctx.scale(-1, 1);

            ctx.drawImage(video, 0, 0);

            const dataUrl = canvas.toDataURL('image/jpeg', 0.8);
            photoInput.value = dataUrl;
            photoPreview.src = dataUrl;

            video.classList.add('hidden');
            photoPreview.classList.remove('hidden');

            snapBtn.classList.add('hidden');
            retakeBtn.classList.remove('hidden');
            photoForm.classList.remove('hidden');
        });

        retakeBtn.addEventListener('click', () => {
            video.classList.remove('hidden');
            photoPreview.classList.add('hidden');

            snapBtn.classList.remove('hidden');
            retakeBtn.classList.add('hidden');
            photoForm.classList.add('hidden');

            photoInput.value = '';
        });

        // Initialize on load
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initCamera);
        } else {
            initCamera();
        }
    </script>
@endsection