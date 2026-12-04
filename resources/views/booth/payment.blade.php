<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Paket & Pembayaran - Kowoii Photo Booth</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-pink-50 text-slate-800 min-h-screen flex flex-col">
    <nav class="bg-white border-b border-pink-100 px-6 py-4 flex justify-between items-center">
        <a href="{{ route('booth.start') }}" class="font-bold text-lg text-pink-600">Kowoii Photo Booth</a>
        <div class="text-sm text-slate-600">
            @if (session()->has('booth_user'))
                Member: <span class="font-semibold">{{ session('booth_user.full_name') }}</span>
            @else
                Mode: <span class="font-semibold">Tamu</span>
            @endif
        </div>
    </nav>

    <main class="flex-1 flex items-center justify-center p-6">
        <div class="bg-white border border-pink-100 rounded-2xl p-8 max-w-2xl w-full shadow-sm">
            <h1 class="text-2xl font-bold mb-2">Pilih Paket & Simulasi QRIS</h1>
            <p class="text-slate-600 text-sm mb-6">
                Pilih paket sesi foto lalu konfirmasi pembayaran untuk membuka kamera photo booth.
            </p>

            <form method="POST" action="{{ route('booth.session.create') }}" class="space-y-6">
                @csrf

                <div class="grid sm:grid-cols-2 gap-4">
                    <label class="border-2 border-pink-200 has-[:checked]:border-pink-600 has-[:checked]:bg-pink-50/60 rounded-xl p-4 cursor-pointer block">
                        <input type="radio" name="package_option" value="Single Strip|15000" checked class="sr-only package-radio">
                        <div class="font-bold text-lg">Single Strip</div>
                        <div class="text-sm text-slate-500 mb-2">1 lembar strip • 4 pose</div>
                        <div class="font-bold text-pink-600">Rp 15.000</div>
                    </label>

                    <label class="border-2 border-pink-200 has-[:checked]:border-pink-600 has-[:checked]:bg-pink-50/60 rounded-xl p-4 cursor-pointer block">
                        <input type="radio" name="package_option" value="Double Strip|25000" class="sr-only package-radio">
                        <div class="font-bold text-lg">Double Strip</div>
                        <div class="text-sm text-slate-500 mb-2">2 lembar strip • 4 pose</div>
                        <div class="font-bold text-pink-600">Rp 25.000</div>
                    </label>
                </div>

                <input type="hidden" name="package_name" id="package_name" value="Single Strip">
                <input type="hidden" name="price" id="price" value="15000">

                <div class="border border-dashed border-pink-300 rounded-xl p-5 flex flex-col sm:flex-row items-center gap-5 bg-pink-50/40">
                    <div class="w-32 h-32 bg-white border border-slate-200 rounded-xl flex flex-col items-center justify-center shrink-0">
                        <div class="grid grid-cols-3 gap-1 w-16 h-16 p-1">
                            <span class="bg-slate-800 rounded-xs"></span>
                            <span class="bg-slate-800 rounded-xs"></span>
                            <span class="bg-slate-800 rounded-xs"></span>
                            <span class="bg-slate-800 rounded-xs"></span>
                            <span class="bg-pink-500 rounded-xs"></span>
                            <span class="bg-slate-800 rounded-xs"></span>
                            <span class="bg-slate-800 rounded-xs"></span>
                            <span class="bg-slate-800 rounded-xs"></span>
                            <span class="bg-slate-800 rounded-xs"></span>
                        </div>
                        <span class="text-[11px] font-semibold text-slate-500 mt-1">QRIS KOWOII</span>
                    </div>
                    <div>
                        <div class="font-semibold text-base mb-1">Simulasi Pembayaran QRIS</div>
                        <p class="text-sm text-slate-600 mb-2">
                            Nominal tagihan: <span id="price_label" class="font-bold text-pink-600">Rp 15.000</span>
                        </p>
                        <p class="text-xs text-slate-500">
                            Klik tombol di bawah untuk mensimulasikan pembayaran berhasil dan masuk ke kamera.
                        </p>
                    </div>
                </div>

                <button type="submit" class="w-full py-3 rounded-xl bg-pink-600 text-white font-semibold">
                    Konfirmasi Pembayaran & Buka Kamera
                </button>
            </form>
        </div>
    </main>

    <script>
        const radios = document.querySelectorAll('.package-radio');
        const pkgInput = document.getElementById('package_name');
        const priceInput = document.getElementById('price');
        const priceLabel = document.getElementById('price_label');

        radios.forEach((radio) => {
            radio.addEventListener('change', () => {
                const [pkgName, pkgPrice] = radio.value.split('|');
                pkgInput.value = pkgName;
                priceInput.value = pkgPrice;
                priceLabel.textContent = 'Rp ' + Number(pkgPrice).toLocaleString('id-ID');
            });
        });
    </script>
</body>
</html>