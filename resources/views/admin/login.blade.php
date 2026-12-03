<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Mie Satirr</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center p-4">

    <div class="max-w-md w-full bg-white rounded-2xl border border-slate-200/80 shadow-lg p-8">
        <!-- Header Logo -->
        <div class="text-center mb-8">
            <div class="w-12 h-12 rounded-full bg-pink-600 text-white font-extrabold text-xl flex items-center justify-center mx-auto mb-3 shadow-md shadow-pink-200">
                G
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900">Admin Panel</h1>
            <p class="text-sm text-slate-500 mt-1">Masuk menggunakan ID Admin untuk mengelola katalog Mie Satirr</p>
        </div>

        <!-- Alert Error -->
        @if ($errors->any())
            <div class="mb-5 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Alert Success (Logout) -->
        @if (session('success'))
            <div class="mb-5 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        <!-- Form Login -->
        <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="id_admin" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">
                    ID Admin
                </label>
                <input type="text" name="id_admin" id="id_admin" value="{{ old('id_admin') }}"
                    placeholder="Contoh: 1252001002" required autofocus
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-pink-500 transition">
            </div>

            <div>
                <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">
                    Password
                </label>
                <input type="password" name="password" id="password"
                    placeholder="Masukkan password" required
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-pink-500 transition">
            </div>

            <button type="submit"
                class="w-full bg-pink-600 hover:bg-pink-700 text-white font-bold py-2.5 px-4 rounded-xl shadow-sm transition duration-200">
                Masuk sebagai Admin
            </button>
        </form>

        <!-- Back to Catalog -->
        <div class="mt-6 pt-5 border-t border-slate-100 text-center">
            <a href="{{ route('catalog.index') }}" class="text-xs font-semibold text-slate-500 hover:text-pink-600 transition">
                ← Kembali ke Halaman Katalog
            </a>
        </div>
    </div>

</body>
</html>