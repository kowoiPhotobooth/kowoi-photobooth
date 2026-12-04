<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Photo Strip - Kowoii Photo Booth</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-pink-50 text-slate-800 min-h-screen flex flex-col">
    <header class="bg-white border-b border-pink-100 px-6 py-4 flex justify-between items-center">
        <div>
            <span class="font-bold text-lg text-pink-600">Kowoii Photo Booth</span>
            <span class="text-xs text-slate-500 ml-2">Sesi: {{ $session->session_code }}</span>
        </div>
        <a href="{{ route('booth.start') }}" class="text-sm font-medium text-pink-600 hover:underline">
            Kembali ke Awal
        </a>
    </header>

    <main class="flex-1 grid lg:grid-cols-2 gap-8 p-6 max-w-5xl w-full mx-auto items-start">
        <div class="bg-white border border-pink-100 rounded-2xl p-6 flex flex-col items-center shadow-sm">
            <h1 class="text-xl font-bold mb-4">Photo Strip Selesai</h1>

            @if ($session->strip_path)
                <img src="{{ asset('storage/' . $session->strip_path) }}" alt="Photo Strip {{ $session->session_code }}" class="max-w-xs w-full rounded-xl shadow border border-slate-200">
            @else
                <div class="p-8 text-sm text-slate-500 bg-slate-50 rounded-xl border border-slate-200">
                    Strip belum tersimpan. Silakan kembali ke halaman preview.
                </div>
            @endif
        </div>

        <div class="bg-white border border-pink-100 rounded-2xl p-6 shadow-sm space-y-5">
            <div>
                <h2 class="text-lg font-bold mb-2">Detail Sesi</h2>
                <div class="text-sm space-y-1 bg-pink-50/60 p-4 rounded-xl border border-pink-100">
                    <div>Kode Sesi: <span class="font-semibold">{{ $session->session_code }}</span></div>
                    <div>Paket: <span class="font-semibold">{{ $session->package_name }}</span></div>
                    <div>Status Pembayaran: <span class="font-semibold uppercase text-emerald-600">{{ $session->payment_status }}</span></div>
                </div>
            </div>

            <div class="flex gap-3 flex-wrap">
                @if ($session->strip_path)
                    <a href="{{ asset('storage/' . $session->strip_path) }}" download="{{ $session->session_code }}-strip.png" class="px-5 py-2.5 rounded-xl bg-pink-600 hover:bg-pink-500 text-white font-semibold text-sm">
                        Unduh Photo Strip
                    </a>
                @endif
                <a href="{{ route('booth.payment') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-sm">
                    Sesi Baru
                </a>
            </div>

            <div>
                <h3 class="text-sm font-bold text-slate-700 mb-2">Foto Per Pose</h3>
                <div class="grid grid-cols-2 gap-3">
                    @foreach ($session->photos as $photo)
                        <div class="rounded-lg overflow-hidden border border-slate-200 bg-slate-50">
                            <img src="{{ asset('storage/' . $photo->file_path) }}" alt="Pose {{ $photo->shot_order }}" class="w-full aspect-video object-cover">
                            <div class="px-2 py-1 text-xs text-slate-500">Pose {{ $photo->shot_order }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </main>
</body>
</html>