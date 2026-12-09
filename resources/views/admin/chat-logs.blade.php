<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Chat - Mie Satirr</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
    </style>
</head>
<body class="min-h-screen">

    <header class="bg-white border-b border-slate-200 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.dashboard') }}" class="text-slate-500 hover:text-pink-600 text-sm font-semibold">← Dashboard</a>
                <span class="text-slate-300">|</span>
                <h1 class="font-bold text-slate-800">Riwayat Chatbot</h1>
            </div>
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold px-4 py-2.5 rounded-xl">
                    Logout
                </button>
            </form>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200">
                <h2 class="text-lg font-extrabold text-slate-900">200 Percakapan Terakhir</h2>
                <p class="text-xs text-slate-500 mt-0.5">Sumber <span class="font-semibold">ai</span> berarti dijawab model, <span class="font-semibold">fallback</span> berarti memakai template atau penolakan filter.</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                            <th class="py-3.5 px-5">Waktu</th>
                            <th class="py-3.5 px-4">Pertanyaan</th>
                            <th class="py-3.5 px-4">Jawaban</th>
                            <th class="py-3.5 px-4">Sumber</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse ($logs as $log)
                        <tr class="hover:bg-slate-50/80 transition align-top">
                            <td class="py-3.5 px-5 text-xs text-slate-500 whitespace-nowrap">
                                {{ $log->created_at?->format('d M Y H:i') }}
                            </td>
                            <td class="py-3.5 px-4 text-slate-700 max-w-xs">{{ $log->pertanyaan }}</td>
                            <td class="py-3.5 px-4 text-slate-600 max-w-md whitespace-pre-line">{{ $log->jawaban }}</td>
                            <td class="py-3.5 px-4">
                                <span class="text-[11px] font-bold px-2 py-0.5 rounded-full {{ $log->sumber === 'ai' ? 'bg-sky-50 text-sky-700' : 'bg-amber-50 text-amber-700' }}">
                                    {{ $log->sumber }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="py-10 text-center text-sm text-slate-400">Belum ada percakapan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>

</body>
</html>
