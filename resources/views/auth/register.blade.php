<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Member - Kowoii Photo Booth</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-pink-50 text-slate-800 min-h-screen flex items-center justify-center p-6">
    <div class="bg-white border border-pink-100 rounded-2xl p-8 max-w-md w-full shadow-sm">
        <h1 class="text-2xl font-bold mb-4">Daftar Member</h1>

        @if ($errors->any())
            <div class="mb-4 p-3 rounded-lg bg-red-50 text-red-700 text-sm">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('auth.register.post') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium mb-1">Nama Lengkap</label>
                <input type="text" name="full_name" value="{{ old('full_name') }}" required class="w-full px-3 py-2 border rounded-lg">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full px-3 py-2 border rounded-lg">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Password</label>
                <input type="password" name="password" required class="w-full px-3 py-2 border rounded-lg">
            </div>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-pink-600 text-white font-semibold">Daftar</button>
        </form>

        <p class="mt-4 text-sm text-center text-slate-600">
            Sudah punya akun? <a href="{{ route('auth.login') }}" class="text-pink-600 font-semibold">Login</a>
        </p>
    </div>
</body>
</html>