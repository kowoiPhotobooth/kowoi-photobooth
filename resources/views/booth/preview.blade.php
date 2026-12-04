<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Preview Photo Strip - Kowoi Photobooth</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-image: radial-gradient(circle at 12% 15%, rgba(244, 63, 94, 0.08), transparent 42%),
                              radial-gradient(circle at 88% 20%, rgba(15, 23, 42, 0.06), transparent 42%);
        }
    </style>
</head>
<body class="bg-[#faf8f5] text-slate-800 min-h-screen flex flex-col">
    <header class="bg-white/85 backdrop-blur-md border-b border-stone-200/80 px-6 py-3.5 flex justify-between items-center gap-4">
        <div class="flex items-center gap-3">
            <img src="{{ asset('images/logo-kowoi.png') }}" alt="Kowoi Photobooth" class="w-9 h-9 rounded-xl object-cover border border-stone-200 shadow-sm">
            <div>
                <span class="font-extrabold text-base text-slate-900">Kowoi Photobooth</span>
                <span class="text-xs font-semibold text-rose-600 bg-rose-50 border border-rose-200 px-2 py-0.5 rounded-full ml-2">
                    {{ $session->session_code }}
                </span>
            </div>
        </div>
        <a href="{{ route('booth.capture', $session->session_code) }}" class="text-sm font-semibold text-rose-600 hover:underline">
            Ulang Foto
        </a>
    </header>

    <main class="flex-1 grid lg:grid-cols-12 gap-8 p-6 max-w-6xl w-full mx-auto items-start">
        <div class="lg:col-span-6 bg-white border border-stone-200/90 rounded-3xl p-6 flex flex-col items-center shadow-sm">
            <div class="w-full flex items-center justify-between mb-4">
                <h1 class="text-lg font-extrabold text-slate-900">Preview Photo Strip</h1>
                <span id="activeFrameBadge" class="text-xs font-bold px-3 py-1 rounded-full bg-stone-100 text-slate-700 border border-stone-200">
                    Bingkai: Coral Studio
                </span>
            </div>

            <canvas id="stripCanvas" class="max-w-xs w-full rounded-2xl shadow-md border border-stone-200 bg-white"></canvas>

            <div class="w-full mt-5">
                <div class="text-xs font-bold text-stone-400 uppercase tracking-wider mb-2">Foto Tersimpan di Sesi</div>
                <div class="grid grid-cols-4 gap-2">
                    @foreach ($session->photos->sortBy('shot_order') as $photo)
                        <img src="{{ asset('storage/' . $photo->file_path) }}" alt="Pose {{ $photo->shot_order }}" class="w-full aspect-video object-cover rounded-lg border border-stone-200 bg-slate-100">
                    @endforeach
                </div>
            </div>
        </div>

        <div class="lg:col-span-6 bg-white border border-stone-200/90 rounded-3xl p-6 shadow-sm space-y-5">
            <div>
                <h2 class="text-xl font-extrabold text-slate-900">Pilih Efek Bingkai Strip</h2>
                <p class="text-sm text-slate-500 mt-1">
                    Warna foto tetap natural, sedangkan bingkai di sekeliling strip langsung menyesuaikan pilihan efek.
                </p>
            </div>

            <div>
                <div class="text-xs font-bold text-stone-500 uppercase tracking-wider mb-2.5">Gaya Bingkai</div>
                <div id="frameButtons" class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                    <button type="button" data-frame="coral_studio" data-label="Coral Studio" class="frame-btn px-3.5 py-2.5 rounded-2xl border-2 border-rose-500 bg-rose-50 text-rose-700 font-bold text-xs text-left transition">
                        <div>Coral Studio</div>
                        <div class="text-[10px] font-normal text-rose-500 mt-0.5">Krem + aksen coral</div>
                    </button>
                    <button type="button" data-frame="charcoal_minimal" data-label="Charcoal Minimal" class="frame-btn px-3.5 py-2.5 rounded-2xl border border-stone-200 bg-white hover:bg-stone-50 text-slate-700 font-bold text-xs text-left transition">
                        <div>Charcoal Minimal</div>
                        <div class="text-[10px] font-normal text-stone-400 mt-0.5">Monokrom bersih</div>
                    </button>
                    <button type="button" data-frame="retro_cream" data-label="Retro Cream" class="frame-btn px-3.5 py-2.5 rounded-2xl border border-stone-200 bg-white hover:bg-stone-50 text-slate-700 font-bold text-xs text-left transition">
                        <div>Retro Cream</div>
                        <div class="text-[10px] font-normal text-stone-400 mt-0.5">Krem hangat + film edge</div>
                    </button>
                    <button type="button" data-frame="midnight_pro" data-label="Midnight Pro" class="frame-btn px-3.5 py-2.5 rounded-2xl border border-stone-200 bg-white hover:bg-stone-50 text-slate-700 font-bold text-xs text-left transition">
                        <div>Midnight Pro</div>
                        <div class="text-[10px] font-normal text-stone-400 mt-0.5">Gelap elegan + garis tegas</div>
                    </button>
                    <button type="button" data-frame="checker_grid" data-label="Checker Grid" class="frame-btn px-3.5 py-2.5 rounded-2xl border border-stone-200 bg-white hover:bg-stone-50 text-slate-700 font-bold text-xs text-left transition">
                        <div>Checker Grid</div>
                        <div class="text-[10px] font-normal text-stone-400 mt-0.5">Pola kotak tepi modern</div>
                    </button>
                </div>
            </div>

            <div class="text-sm space-y-1.5 bg-[#faf8f5] p-4 rounded-2xl border border-stone-200/90">
                <div class="flex justify-between">
                    <span class="text-stone-500">Kode Sesi</span>
                    <span class="font-bold text-slate-800">{{ $session->session_code }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-stone-500">Paket</span>
                    <span class="font-bold text-slate-800">{{ $session->package_name }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-stone-500">Jumlah Foto Tersimpan</span>
                    <span class="font-bold text-rose-600">{{ $session->photos->count() }} / 4</span>
                </div>
            </div>

            <div id="stripStatus" class="text-sm text-rose-600 font-semibold min-h-[1.25rem]">Memuat preview strip...</div>

            <div class="flex gap-3 flex-wrap pt-1">
                <button id="saveStripBtn" type="button" class="px-6 py-3 rounded-2xl bg-rose-500 hover:bg-rose-600 text-white font-bold text-sm shadow-md shadow-rose-500/20 transition">
                    Simpan & Lanjut ke Hasil
                </button>
                <a href="{{ route('booth.capture', $session->session_code) }}" class="px-5 py-3 rounded-2xl bg-stone-100 hover:bg-stone-200 text-slate-700 font-semibold text-sm transition">
                    Foto Ulang
                </a>
            </div>
        </div>
    </main>

    <script>
        const photos = @json($session->photos->sortBy('shot_order')->values()->map(fn($p) => asset('storage/' . $p->file_path)));
        const saveStripUrl = "{{ route('booth.strip.save', $session->session_code) }}";
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

        const canvas = document.getElementById('stripCanvas');
        const ctx = canvas.getContext('2d');
        const saveStripBtn = document.getElementById('saveStripBtn');
        const stripStatus = document.getElementById('stripStatus');
        const activeFrameBadge = document.getElementById('activeFrameBadge');
        const frameButtons = document.querySelectorAll('.frame-btn');

        const frameThemes = {
            coral_studio: {
                bg: '#faf8f5',
                slotBg: '#f3efe8',
                outerBorder: '#f43f5e',
                innerBorder: '#fecdd3',
                titleColor: '#0f172a',
                subColor: '#64748b',
                accentColor: '#f43f5e',
                decor: 'corner_ticks'
            },
            charcoal_minimal: {
                bg: '#ffffff',
                slotBg: '#f1f5f9',
                outerBorder: '#1e293b',
                innerBorder: '#cbd5e1',
                titleColor: '#0f172a',
                subColor: '#475569',
                accentColor: '#334155',
                decor: 'double_line'
            },
            retro_cream: {
                bg: '#f7f1e3',
                slotBg: '#ebe1cd',
                outerBorder: '#78350f',
                innerBorder: '#d6c3a5',
                titleColor: '#451a03',
                subColor: '#78350f',
                accentColor: '#b45309',
                decor: 'film_holes'
            },
            midnight_pro: {
                bg: '#0f172a',
                slotBg: '#1e293b',
                outerBorder: '#f43f5e',
                innerBorder: '#334155',
                titleColor: '#ffffff',
                subColor: '#94a3b8',
                accentColor: '#fb7185',
                decor: 'glow_dots'
            },
            checker_grid: {
                bg: '#fcfbf9',
                slotBg: '#f1f5f9',
                outerBorder: '#0f172a',
                innerBorder: '#e2e8f0',
                titleColor: '#0f172a',
                subColor: '#64748b',
                accentColor: '#f43f5e',
                decor: 'checker_edge'
            }
        };

        let currentFrame = 'coral_studio';
        let loadedImages = [];

        function loadImage(src) {
            return new Promise((resolve, reject) => {
                const img = new Image();
                img.onload = () => resolve(img);
                img.onerror = () => reject(new Error('Gagal memuat: ' + src));
                img.src = src;
            });
        }

        function drawCover(context, img, dx, dy, dWidth, dHeight) {
            const imgRatio = img.width / img.height;
            const boxRatio = dWidth / dHeight;
            let sx = 0, sy = 0, sWidth = img.width, sHeight = img.height;

            if (imgRatio > boxRatio) {
                sWidth = img.height * boxRatio;
                sx = (img.width - sWidth) / 2;
            } else {
                sHeight = img.width / boxRatio;
                sy = (img.height - sHeight) / 2;
            }

            context.drawImage(img, sx, sy, sWidth, sHeight, dx, dy, dWidth, dHeight);
        }

        function drawFrameDecoration(context, theme, width, height) {
            context.save();
            context.filter = 'none';

            context.strokeStyle = theme.outerBorder;
            context.lineWidth = 5;
            context.strokeRect(10, 10, width - 20, height - 20);

            context.strokeStyle = theme.innerBorder;
            context.lineWidth = 2;
            context.strokeRect(19, 19, width - 38, height - 38);

            if (theme.decor === 'corner_ticks') {
                context.fillStyle = theme.accentColor;
                context.fillRect(28, 26, 28, 4);
                context.fillRect(width - 56, 26, 28, 4);
                context.fillRect(28, height - 30, 28, 4);
                context.fillRect(width - 56, height - 30, 28, 4);
            } else if (theme.decor === 'double_line') {
                context.setLineDash([8, 6]);
                context.strokeStyle = theme.accentColor;
                context.lineWidth = 2;
                context.strokeRect(25, 25, width - 50, height - 50);
                context.setLineDash([]);
            } else if (theme.decor === 'film_holes') {
                context.fillStyle = theme.accentColor;
                for (let y = 44; y < height - 44; y += 36) {
                    context.fillRect(14, y, 8, 14);
                    context.fillRect(width - 22, y, 8, 14);
                }
            } else if (theme.decor === 'glow_dots') {
                context.fillStyle = theme.accentColor;
                const dots = [
                    [42, 26], [width - 42, 26],
                    [42, height - 26], [width - 42, height - 26]
                ];
                dots.forEach(([x, y]) => {
                    context.beginPath();
                    context.arc(x, y, 4.5, 0, Math.PI * 2);
                    context.fill();
                });
            } else if (theme.decor === 'checker_edge') {
                const sq = 10;
                for (let x = 20; x < width - 20; x += sq * 2) {
                    context.fillStyle = theme.accentColor;
                    context.fillRect(x, 14, sq, 5);
                    context.fillRect(x + sq, height - 19, sq, 5);
                }
            }

            context.restore();
        }

        function drawCanvasWithFrame() {
            const theme = frameThemes[currentFrame] || frameThemes.coral_studio;
            const stripWidth = 600;
            const padding = 42;
            const gap = 22;
            const footerHeight = 96;
            const photoWidth = stripWidth - (padding * 2);
            const photoHeight = 296;
            const stripHeight = padding + (4 * photoHeight) + (3 * gap) + footerHeight;

            canvas.width = stripWidth;
            canvas.height = stripHeight;

            ctx.filter = 'none';
            ctx.fillStyle = theme.bg;
            ctx.fillRect(0, 0, stripWidth, stripHeight);

            drawFrameDecoration(ctx, theme, stripWidth, stripHeight);

            let validCount = 0;

            for (let i = 0; i < 4; i++) {
                const y = padding + i * (photoHeight + gap);
                ctx.filter = 'none';
                ctx.fillStyle = theme.slotBg;
                ctx.fillRect(padding, y, photoWidth, photoHeight);

                if (loadedImages[i]) {
                    ctx.filter = 'none';
                    drawCover(ctx, loadedImages[i], padding, y, photoWidth, photoHeight);
                    validCount++;
                }

                ctx.strokeStyle = theme.outerBorder;
                ctx.lineWidth = 2;
                ctx.strokeRect(padding, y, photoWidth, photoHeight);
            }

            ctx.filter = 'none';
            ctx.fillStyle = theme.titleColor;
            ctx.font = 'bold 23px sans-serif';
            ctx.textAlign = 'center';
            ctx.fillText('KOWOI PHOTOBOOTH', stripWidth / 2, stripHeight - 46);

            ctx.fillStyle = theme.subColor;
            ctx.font = '14px sans-serif';
            ctx.fillText('{{ $session->session_code }}', stripWidth / 2, stripHeight - 20);

            stripStatus.textContent = `Foto termuat ke strip: ${validCount} / 4.`;
        }

        async function initStrip() {
            loadedImages = await Promise.all(
                photos.map((src) => src ? loadImage(src).catch(() => null) : Promise.resolve(null))
            );
            drawCanvasWithFrame();
        }

        frameButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                currentFrame = btn.dataset.frame;
                activeFrameBadge.textContent = `Bingkai: ${btn.dataset.label}`;

                frameButtons.forEach((b) => {
                    b.classList.remove('border-2', 'border-rose-500', 'bg-rose-50', 'text-rose-700');
                    b.classList.add('border', 'border-stone-200', 'bg-white', 'text-slate-700');
                });

                btn.classList.remove('border', 'border-stone-200', 'bg-white', 'text-slate-700');
                btn.classList.add('border-2', 'border-rose-500', 'bg-rose-50', 'text-rose-700');

                drawCanvasWithFrame();
            });
        });

        saveStripBtn.addEventListener('click', async () => {
            saveStripBtn.disabled = true;
            saveStripBtn.classList.add('opacity-50', 'cursor-not-allowed');
            stripStatus.textContent = 'Menyimpan photo strip...';

            try {
                const stripDataUrl = canvas.toDataURL('image/png');
                const res = await fetch(saveStripUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        strip_base64: stripDataUrl
                    })
                });

                const data = await res.json().catch(() => ({}));
                if (!res.ok || !data.ok) {
                    throw new Error(data.message || `Gagal menyimpan strip (HTTP ${res.status}).`);
                }

                window.location.href = data.redirect_url;
            } catch (err) {
                stripStatus.textContent = err.message;
                saveStripBtn.disabled = false;
                saveStripBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            }
        });

        initStrip();
    </script>
</body>
</html>