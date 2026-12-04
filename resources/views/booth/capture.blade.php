<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kamera Photo Booth - Kowoi Photobooth</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>
<body class="bg-slate-950 text-white min-h-screen flex flex-col">
    <header class="px-6 py-3.5 border-b border-slate-800 bg-slate-900/90 backdrop-blur-md flex justify-between items-center gap-4">
        <div class="flex items-center gap-3">
            <img src="{{ asset('images/logo-kowoi.png') }}" alt="Kowoi Photobooth" class="w-9 h-9 rounded-xl object-cover border border-slate-700 shadow-sm">
            <div>
                <span class="font-extrabold text-rose-400">Kowoi Photobooth</span>
                <span class="text-xs text-slate-400 ml-2">Kode Sesi: {{ $session->session_code }}</span>
            </div>
        </div>
        <div class="text-sm text-slate-300">
            Paket: <span class="font-semibold text-white">{{ $session->package_name }}</span>
        </div>
    </header>

    <main class="flex-1 grid lg:grid-cols-3 gap-6 p-6 max-w-6xl w-full mx-auto items-start">
        <div class="lg:col-span-2 bg-slate-900 border border-slate-800 rounded-2xl p-5 shadow-lg">
            <div class="flex justify-between items-center mb-3 gap-4">
                <div id="statusText" class="text-sm font-semibold text-rose-300">Memuat kamera...</div>
                <div id="shotCounter" class="text-sm font-bold text-slate-300 shrink-0 px-3 py-1 rounded-full bg-slate-800 border border-slate-700">
                    Pose 0 / 4
                </div>
            </div>

            <div class="relative aspect-video bg-black rounded-xl overflow-hidden flex items-center justify-center border border-slate-800">
                <video id="video" autoplay playsinline muted class="w-full h-full object-cover scale-x-[-1]"></video>
                <div id="countdownOverlay" class="hidden absolute inset-0 bg-black/45 flex items-center justify-center">
                    <span id="countdownNumber" class="text-7xl font-extrabold text-rose-400">3</span>
                </div>
            </div>

            <canvas id="canvas" class="hidden"></canvas>

            <div class="mt-4 flex gap-3 flex-wrap">
                <button id="startBtn" type="button" class="px-5 py-2.5 rounded-xl bg-rose-500 hover:bg-rose-600 font-bold text-sm shadow-md shadow-rose-500/20 transition">
                    Mulai Foto Otomatis
                </button>
                <button id="retryCamBtn" type="button" class="px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 font-semibold text-sm border border-slate-700 transition">
                    Aktifkan Ulang Kamera
                </button>
                <a id="toPreviewBtn" href="{{ route('booth.preview', $session->session_code) }}" class="hidden px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 font-bold text-sm transition">
                    Lanjut ke Preview Strip
                </a>
            </div>
        </div>

        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5 shadow-lg">
            <h2 class="font-bold text-base mb-3 text-white">Hasil Jepretan (4 Pose)</h2>
            <div id="thumbnails" class="grid grid-cols-2 gap-3">
                @for ($i = 1; $i <= 4; $i++)
                    <div id="slot-{{ $i }}" class="aspect-video bg-slate-800/90 rounded-lg border border-slate-700 flex items-center justify-center text-xs font-medium text-slate-400 overflow-hidden">
                        Pose {{ $i }}
                    </div>
                @endfor
            </div>
        </div>
    </main>

    <script>
        const totalShots = 4;
        const uploadUrl = "{{ route('booth.photo.store', $session->session_code) }}";
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

        const video = document.getElementById('video');
        const canvas = document.getElementById('canvas');
        const startBtn = document.getElementById('startBtn');
        const retryCamBtn = document.getElementById('retryCamBtn');
        const toPreviewBtn = document.getElementById('toPreviewBtn');
        const statusText = document.getElementById('statusText');
        const shotCounter = document.getElementById('shotCounter');
        const countdownOverlay = document.getElementById('countdownOverlay');
        const countdownNumber = document.getElementById('countdownNumber');

        let isCapturing = false;

        function stopCurrentStream() {
            if (video.srcObject) {
                video.srcObject.getTracks().forEach((track) => track.stop());
                video.srcObject = null;
            }
        }

        async function initCamera() {
            stopCurrentStream();
            statusText.textContent = 'Mengakses kamera...';

            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                statusText.textContent = 'Browser tidak mendukung getUserMedia pada konteks ini.';
                return;
            }

            try {
                let stream;
                try {
                    stream = await navigator.mediaDevices.getUserMedia({
                        video: { width: { ideal: 1280 }, height: { ideal: 720 } },
                        audio: false
                    });
                } catch (_) {
                    stream = await navigator.mediaDevices.getUserMedia({
                        video: true,
                        audio: false
                    });
                }

                video.srcObject = stream;
                await video.play();
                statusText.textContent = 'Kamera aktif! Klik Mulai Foto Otomatis.';
            } catch (err) {
                statusText.textContent = `Gagal membuka kamera (${err.name}): ${err.message}`;
            }
        }

        function sleep(ms) {
            return new Promise((resolve) => setTimeout(resolve, ms));
        }

        async function runCountdown(seconds = 3) {
            countdownOverlay.classList.remove('hidden');
            for (let s = seconds; s >= 1; s--) {
                countdownNumber.textContent = s;
                await sleep(1000);
            }
            countdownOverlay.classList.add('hidden');
        }

        async function captureAndUpload(shotOrder) {
            const width = video.videoWidth || 640;
            const height = video.videoHeight || 480;
            canvas.width = width;
            canvas.height = height;

            const ctx = canvas.getContext('2d');
            ctx.save();
            ctx.translate(width, 0);
            ctx.scale(-1, 1);
            ctx.drawImage(video, 0, 0, width, height);
            ctx.restore();

            const dataUrl = canvas.toDataURL('image/png');

            const slot = document.getElementById(`slot-${shotOrder}`);
            slot.innerHTML = `<img src="${dataUrl}" alt="Pose ${shotOrder}" class="w-full h-full object-cover">`;

            const res = await fetch(uploadUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    shot_order: shotOrder,
                    image_base64: dataUrl
                })
            });

            if (!res.ok) {
                const errData = await res.json().catch(() => ({}));
                throw new Error(errData.message || `Gagal menyimpan pose ke-${shotOrder}`);
            }
        }

        retryCamBtn.addEventListener('click', () => {
            if (!isCapturing) {
                initCamera();
            }
        });

        startBtn.addEventListener('click', async () => {
            if (isCapturing) return;

            if (!video.srcObject) {
                await initCamera();
                if (!video.srcObject) return;
            }

            isCapturing = true;
            startBtn.disabled = true;
            retryCamBtn.disabled = true;
            startBtn.classList.add('opacity-50', 'cursor-not-allowed');

            try {
                for (let shot = 1; shot <= totalShots; shot++) {
                    shotCounter.textContent = `Pose ${shot} / ${totalShots}`;
                    statusText.textContent = `Bersiap untuk pose ke-${shot}...`;
                    await runCountdown(3);

                    statusText.textContent = `Mengambil & menyimpan pose ke-${shot}...`;
                    await captureAndUpload(shot);
                    await sleep(600);
                }

                statusText.textContent = 'Semua 4 pose selesai diambil!';
                toPreviewBtn.classList.remove('hidden');
            } catch (err) {
                statusText.textContent = err.message;
                startBtn.disabled = false;
                retryCamBtn.disabled = false;
                startBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            } finally {
                isCapturing = false;
            }
        });

        window.addEventListener('beforeunload', stopCurrentStream);
        initCamera();
    </script>
</body>
</html>