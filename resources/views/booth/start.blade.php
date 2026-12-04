<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kowoi Photobooth — Self-Photo Kiosk</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-image: radial-gradient(circle at 12% 15%, rgba(244, 63, 94, 0.08), transparent 42%),
                              radial-gradient(circle at 88% 20%, rgba(15, 23, 42, 0.06), transparent 42%),
                              radial-gradient(circle at 50% 95%, rgba(251, 146, 60, 0.08), transparent 50%);
        }
    </style>
</head>
<body class="bg-[#faf8f5] text-slate-800 min-h-screen flex flex-col selection:bg-rose-500 selection:text-white">
    <header class="sticky top-0 z-20 bg-white/85 backdrop-blur-md border-b border-stone-200/80">
        <div class="max-w-6xl mx-auto px-6 py-3.5 flex items-center justify-between gap-4">
            <a href="{{ route('booth.start') }}" class="flex items-center gap-3 group">
                <img src="{{ asset('images/logo-kowoi.png') }}" alt="Kowoi Photobooth" class="w-10 h-10 rounded-xl object-cover border border-stone-200 shadow-xs group-hover:scale-105 transition">
                <div>
                    <div class="font-extrabold text-lg tracking-tight text-slate-900 leading-none">
                        Kowoi <span class="text-rose-500">Photobooth</span>
                    </div>
                    <div class="text-[11px] font-medium text-stone-500 mt-0.5">Self-Photo Kiosk • 4-Pose Strip</div>
                </div>
            </a>

            <nav class="flex items-center gap-2 sm:gap-3">
                @if (session('user_id') || session('auth_user'))
                    <span class="hidden sm:inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        Member Aktif
                    </span>
                @else
                    <a href="{{ url('/login') }}" class="px-4 py-2 rounded-xl text-sm font-semibold text-slate-600 hover:text-rose-600 hover:bg-stone-100 transition">
                        Masuk
                    </a>
                    <a href="{{ url('/register') }}" class="px-4 py-2 rounded-xl text-sm font-semibold bg-slate-900 hover:bg-slate-800 text-white transition shadow-xs">
                        Daftar Member
                    </a>
                @endif
            </nav>
        </div>
    </header>

    <main class="flex-1 max-w-6xl w-full mx-auto px-6 py-10 lg:py-14 grid lg:grid-cols-12 gap-10 items-center">
        <div class="lg:col-span-7 space-y-6">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white border border-stone-200 shadow-2xs text-xs font-semibold text-slate-700">
                <span class="px-2 py-0.5 rounded-full bg-rose-500 text-white text-[10px] uppercase tracking-wider">Kiosk Ready</span>
                <span>Kamera Instan • Hitung Mundur Otomatis • Unduh Strip PNG</span>
            </div>

            <h1 class="text-4xl sm:text-5xl lg:text-[3.3rem] font-extrabold text-slate-900 tracking-tight leading-[1.12]">
                Abadikan <span class="text-rose-500">4 Pose Terbaikmu</span> dalam Satu Photo Strip.
            </h1>

            <p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-xl">
                Pilih paket sesi, bayar secara instan, berpose dengan hitungan mundur otomatis di depan kamera, lalu pilih bingkai dan simpan hasil photo strip beresolusi tinggi.
            </p>

            <div class="flex flex-wrap items-center gap-3.5 pt-1">
                <a href="{{ route('booth.payment') }}" class="inline-flex items-center justify-center gap-2.5 px-7 py-3.5 rounded-2xl bg-rose-500 hover:bg-rose-600 text-white font-bold text-sm sm:text-base shadow-lg shadow-rose-500/20 hover:-translate-y-0.5 transition">
                    <span>Mulai Sesi Photo Booth</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                    </svg>
                </a>

                <a href="{{ url('/login') }}" class="inline-flex items-center justify-center px-5 py-3.5 rounded-2xl bg-white hover:bg-stone-100 text-slate-800 font-semibold text-sm sm:text-base border border-stone-200 transition">
                    Login Akun Member
                </a>
            </div>

            <div class="grid sm:grid-cols-3 gap-3.5 pt-4">
                <div class="bg-white border border-stone-200/90 rounded-2xl p-4 shadow-2xs">
                    <div class="text-xs font-extrabold text-rose-500 uppercase tracking-wider">Langkah 01</div>
                    <div class="font-bold text-slate-900 text-sm mt-1">Pilih Paket & Bayar</div>
                    <p class="text-xs text-slate-500 mt-1">Aktifkan kode sesi booth secara instan sebelum masuk kamera.</p>
                </div>
                <div class="bg-white border border-stone-200/90 rounded-2xl p-4 shadow-2xs">
                    <div class="text-xs font-extrabold text-slate-800 uppercase tracking-wider">Langkah 02</div>
                    <div class="font-bold text-slate-900 text-sm mt-1">Jepret 4 Pose</div>
                    <p class="text-xs text-slate-500 mt-1">Countdown otomatis 3 detik tiap pose dengan pratinjau langsung.</p>
                </div>
                <div class="bg-white border border-stone-200/90 rounded-2xl p-4 shadow-2xs">
                    <div class="text-xs font-extrabold text-rose-500 uppercase tracking-wider">Langkah 03</div>
                    <div class="font-bold text-slate-900 text-sm mt-1">Bingkai & Unduh</div>
                    <p class="text-xs text-slate-500 mt-1">Atur gaya bingkai strip di canvas lalu simpan hasil akhirnya.</p>
                </div>
            </div>
        </div>

        <div class="lg:col-span-5 flex justify-center">
            <div class="w-full max-w-sm bg-white rounded-3xl p-5 border border-stone-200/90 shadow-xl shadow-slate-900/5">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-1.5">
                        <span class="w-3 h-3 rounded-full bg-rose-500"></span>
                        <span class="w-3 h-3 rounded-full bg-amber-400"></span>
                        <span class="w-3 h-3 rounded-full bg-slate-800"></span>
                    </div>
                    <span class="text-[11px] font-bold px-2.5 py-1 rounded-full bg-stone-100 text-slate-700 border border-stone-200">
                        STRIP PREVIEW
                    </span>
                </div>

                <div class="bg-[#faf8f5] border-2 border-stone-200 rounded-2xl p-3.5 space-y-2.5">
                    <div class="grid grid-cols-2 gap-2.5">
                        <div class="aspect-[4/3] rounded-xl bg-stone-200/70 flex flex-col items-center justify-center border border-stone-200">
                            <span class="text-xs font-extrabold text-slate-800">POSE 01</span>
                            <span class="text-[10px] text-stone-500">Ready</span>
                        </div>
                        <div class="aspect-[4/3] rounded-xl bg-rose-500/10 flex flex-col items-center justify-center border border-rose-200/70">
                            <span class="text-xs font-extrabold text-rose-600">POSE 02</span>
                            <span class="text-[10px] text-rose-500">Smile</span>
                        </div>
                        <div class="aspect-[4/3] rounded-xl bg-rose-500/10 flex flex-col items-center justify-center border border-rose-200/70">
                            <span class="text-xs font-extrabold text-rose-600">POSE 03</span>
                            <span class="text-[10px] text-rose-500">Fun</span>
                        </div>
                        <div class="aspect-[4/3] rounded-xl bg-stone-200/70 flex flex-col items-center justify-center border border-stone-200">
                            <span class="text-xs font-extrabold text-slate-800">POSE 04</span>
                            <span class="text-[10px] text-stone-500">Done</span>
                        </div>
                    </div>

                    <div class="pt-2 pb-1 text-center border-t border-stone-200">
                        <div class="text-xs font-extrabold tracking-widest text-slate-900">KOWOI PHOTOBOOTH</div>
                        <div class="text-[10px] text-stone-400 mt-0.5">KWO-XXXXXX • 4-SHOT EDITION</div>
                    </div>
                </div>

                <div class="mt-4 flex items-center justify-between text-xs text-stone-500 px-1">
                    <span>Format output: <strong class="text-slate-800">PNG Strip</strong></span>
                    <span class="text-emerald-600 font-semibold">● Ready</span>
                </div>
            </div>
        </div>
    </main>

    <footer class="border-t border-stone-200/80 bg-white/80 py-4 px-6 text-center text-xs text-stone-400">
        Kowoi Photobooth • Laravel & Tailwind CSS
    </footer>
</body>
</html>