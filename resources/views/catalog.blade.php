<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Menu Mie Satirr</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body x-data="catalogPage()">

    <!-- Top Navigation Bar -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-full bg-pink-600 flex items-center justify-center text-white font-bold">G</div>
                <span class="font-bold text-slate-800 text-lg">Mie Satirr</span>
                <span class="text-xs bg-sky-100 text-sky-700 font-semibold px-2.5 py-0.5 rounded-full">Official Menu</span>
            </div>

            <div class="hidden md:flex items-center gap-2 bg-slate-50 border border-slate-200 px-3.5 py-1.5 rounded-full text-xs font-medium text-slate-600">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                Halal MUI • Buka Setiap Hari
            </div>

            <div class="flex items-center gap-3">
                <a href="#katalog" class="text-sm font-semibold text-slate-600 hover:text-pink-600 hidden sm:inline">📍 Cek Outlet</a>
                <a href="https://wa.me/6281234567890" target="_blank" class="bg-pink-600 hover:bg-pink-700 text-white text-sm font-semibold px-4 py-2 rounded-lg transition">
                    💬 Hubungi Outlet
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main id="katalog" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <!-- Header Title -->
        <div class="mb-8">
            <p class="text-xs font-bold tracking-wider text-pink-600 uppercase mb-1">KATALOG PILIHAN</p>
            <h1 class="text-3xl font-extrabold text-slate-900 mb-2">Pilih Menu Favoritmu</h1>
            <p class="text-slate-500 text-sm">Cari menu mie pedas, dimsum, dan minuman segar, lalu pesan langsung lewat aplikasi favoritmu.</p>
        </div>

        <!-- Filter Bar & Search -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-8">
            <!-- Category Pills -->
            <div class="flex flex-wrap items-center gap-2">
                <button @click="selectedCategory = 'all'"
                    :class="selectedCategory === 'all' ? 'bg-pink-600 text-white shadow-sm' : 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-50'"
                    class="px-4 py-2 rounded-full text-sm font-semibold flex items-center gap-2 transition">
                    Semua
                    <span :class="selectedCategory === 'all' ? 'bg-pink-500 text-white' : 'bg-slate-100 text-slate-600'" class="text-xs px-2 py-0.5 rounded-full">{{ $counts['all'] }}</span>
                </button>

                @foreach(['Mie', 'Dimsum', 'Minuman'] as $cat)
                <button @click="selectedCategory = '{{ $cat }}'"
                    :class="selectedCategory === '{{ $cat }}' ? 'bg-pink-600 text-white shadow-sm' : 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-50'"
                    class="px-4 py-2 rounded-full text-sm font-semibold flex items-center gap-2 transition">
                    {{ $cat }}
                    <span :class="selectedCategory === '{{ $cat }}' ? 'bg-pink-500 text-white' : 'bg-slate-100 text-slate-600'" class="text-xs px-2 py-0.5 rounded-full">{{ $counts[$cat] }}</span>
                </button>
                @endforeach
            </div>

            <!-- Search & Column Toggle -->
            <div class="flex items-center gap-3">
                <div class="relative flex-1 sm:w-64">
                    <input type="text" x-model="searchQuery" placeholder="Cari menu Satirr..."
                        class="w-full pl-9 pr-4 py-2 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-pink-500">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>

                <button @click="cols = (cols === 4 ? 2 : 4)"
                    class="hidden md:flex items-center gap-1.5 bg-white border border-slate-200 px-3.5 py-2 rounded-xl text-xs font-semibold text-slate-700 hover:bg-slate-50">
                    <span>⊞</span>
                    <span x-text="cols === 4 ? '2 Kolom' : '4 Kolom'"></span>
                </button>
            </div>
        </div>

        <!-- Product Grid -->
        <div :class="cols === 4 ? 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-4' : 'grid-cols-1 md:grid-cols-2'"
             class="grid gap-6">
            @foreach($menus as $menu)
            <div x-show="(selectedCategory === 'all' || selectedCategory === '{{ $menu->category }}') && '{{ strtolower($menu->name) }}'.includes(searchQuery.toLowerCase())"
                 x-transition
                 class="bg-white rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition flex flex-col overflow-hidden">

                <!-- Image Box -->
                <div class="relative bg-slate-100 h-56 overflow-hidden group">
                    @if($menu->badge)
                    <span class="absolute top-3 left-3 z-10 bg-white/95 backdrop-blur-sm text-slate-800 text-[11px] font-bold px-2.5 py-1 rounded-full shadow-sm">
                        {{ $menu->badge }}
                    </span>
                    @endif

                    <button @click="zoomImage = '{{ $menu->image }}'"
                        class="absolute top-3 right-3 z-10 bg-slate-800/70 hover:bg-slate-900 text-white text-[11px] font-medium px-2.5 py-1 rounded-full backdrop-blur-sm transition">
                        🔍 Tap untuk zoom
                    </button>

                    <img src="{{ $menu->image }}" alt="{{ $menu->name }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                </div>

                <!-- Card Body -->
                <div class="p-5 flex-1 flex flex-col">
                    <h2 class="font-bold text-slate-900 text-lg leading-snug mb-1.5">{{ $menu->name }}</h2>

                    <!-- Category Badge -->
                    <div class="mb-3">
                        <span class="inline-flex items-center gap-1 bg-sky-50 text-sky-700 text-xs font-semibold px-2.5 py-0.5 rounded-md">
                            🍜 {{ $menu->category }} • Halal
                        </span>
                    </div>

                    <!-- Tags / Highlights -->
                    @if($menu->tags)
                    <div class="flex flex-wrap gap-1.5 mb-4">
                        @foreach($menu->tags as $tag)
                        <span class="bg-slate-100 text-slate-600 text-[11px] font-medium px-2 py-0.5 rounded">
                            {{ $tag }}
                        </span>
                        @endforeach
                    </div>
                    @endif

                    <!-- Price & Availability -->
                    <div class="mt-auto pt-3 border-t border-slate-100">
                        <div class="flex items-end justify-between mb-2">
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">HARGA</p>
                                <p class="text-xl font-extrabold text-pink-600">
                                    Rp {{ number_format($menu->price, 0, ',', '.') }}
                                </p>
                            </div>
                            <div class="text-right">
                                <span class="inline-block bg-emerald-50 text-emerald-700 text-[11px] font-bold px-2 py-0.5 rounded-full">
                                    ✓ {{ $menu->status }}
                                </span>
                                <p class="text-[10px] text-slate-400 mt-0.5">Fresh Made</p>
                            </div>
                        </div>

                        <!-- Description -->
                        <p class="text-xs text-slate-500 line-clamp-2 mb-4">
                            {{ $menu->description }}
                        </p>

                        <!-- Delivery Order Buttons (GoFood, GrabFood, ShopeeFood) -->
                        <div class="space-y-1.5">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Pesan Online Via:</p>
                            <div class="grid grid-cols-3 gap-1.5">
                                <!-- GoFood -->
                                <a href="{{ $menu->gofood_url ?? '#' }}" target="_blank"
                                   class="flex items-center justify-center gap-1 bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-bold py-2 px-2 rounded-lg transition text-center">
                                    GoFood
                                </a>

                                <!-- GrabFood -->
                                <a href="{{ $menu->grabfood_url ?? '#' }}" target="_blank"
                                   class="flex items-center justify-center gap-1 bg-green-600 hover:bg-green-700 text-white text-[11px] font-bold py-2 px-2 rounded-lg transition text-center">
                                    GrabFood
                                </a>

                                <!-- ShopeeFood -->
                                <a href="{{ $menu->shopeefood_url ?? '#' }}" target="_blank"
                                   class="flex items-center justify-center gap-1 bg-orange-500 hover:bg-orange-600 text-white text-[11px] font-bold py-2 px-2 rounded-lg transition text-center">
                                    ShopeeFood
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card Footer -->
                <div class="bg-slate-50 px-4 py-2.5 border-t border-slate-100 text-center">
                    <p class="text-[11px] text-slate-500 font-medium">
                        🛡️ Sertifikasi Halal • Higienis • Harga Terjangkau
                    </p>
                </div>
            </div>
            @endforeach
        </div>
    </main>

    <!-- Tombol Chatbot -->
    <button x-show="!chatOpen" @click="chatOpen = true"
            class="fixed bottom-5 right-5 z-40 bg-pink-600 hover:bg-pink-700 text-white text-sm font-bold px-4 py-3 rounded-full shadow-lg transition">
        💬 Tanya Mie Satirr
    </button>

    <!-- Panel Chatbot -->
    <div x-show="chatOpen" x-cloak
         class="fixed bottom-5 right-5 z-50 w-[calc(100vw-2.5rem)] max-w-sm bg-white rounded-2xl shadow-2xl border border-slate-200 flex flex-col overflow-hidden">
        <div class="bg-pink-600 text-white px-4 py-3 flex items-center justify-between">
            <div>
                <p class="font-bold text-sm">Mie Satirr Assistant</p>
                <p class="text-[11px] text-pink-100">Tanya menu, harga, dan rekomendasi</p>
            </div>
            <button @click="chatOpen = false" class="text-pink-100 hover:text-white font-bold">✕</button>
        </div>

        <div x-ref="chatBox" class="h-80 overflow-y-auto p-4 space-y-3 bg-slate-50">
            <template x-for="(msg, index) in chatMessages" :key="index">
                <div :class="msg.role === 'user' ? 'flex justify-end' : 'flex justify-start'">
                    <div class="max-w-[85%] px-3 py-2 rounded-2xl text-xs leading-relaxed whitespace-pre-line"
                         :class="msg.role === 'user'
                            ? 'bg-pink-600 text-white rounded-br-sm'
                            : 'bg-white text-slate-700 border border-slate-200 rounded-bl-sm'"
                         x-text="msg.text"></div>
                </div>
            </template>
            <p x-show="chatLoading" class="text-[11px] text-slate-400">Asisten sedang mengetik...</p>
        </div>

        <form @submit.prevent="sendChat()" class="p-3 border-t border-slate-200 bg-white flex gap-2">
            <input type="text" x-model="chatInput" maxlength="500"
                   placeholder="Tanya menu, harga, anggaran..."
                   class="flex-1 px-3 py-2 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-pink-500">
            <button type="submit" :disabled="chatLoading"
                    class="bg-pink-600 hover:bg-pink-700 disabled:opacity-50 text-white text-xs font-bold px-4 py-2 rounded-xl">
                Kirim
            </button>
        </form>
    </div>

    <!-- Image Zoom Modal -->
    <div x-show="zoomImage" x-transition @click="zoomImage = null"
         class="fixed inset-0 z-50 bg-black/80 flex items-center justify-center p-4" style="display: none;">
        <div class="relative max-w-2xl w-full">
            <img :src="zoomImage" class="w-full rounded-2xl shadow-2xl">
            <button @click="zoomImage = null" class="absolute -top-3 -right-3 bg-white text-slate-900 w-8 h-8 rounded-full font-bold shadow">✕</button>
        </div>
    </div>

    <script>
        function catalogPage() {
            return {
                selectedCategory: 'all',
                searchQuery: '',
                cols: 4,
                zoomImage: null,
                chatOpen: false,
                chatLoading: false,
                chatInput: '',
                chatMessages: [
                    { role: 'bot', text: 'Halo! Saya Mie Satirr Assistant. Tanya menu, harga, atau anggaranmu ya.' }
                ],
                async sendChat() {
                    const text = this.chatInput.trim();
                    if (!text || this.chatLoading) return;

                    this.chatMessages.push({ role: 'user', text });
                    this.chatInput = '';
                    this.chatLoading = true;

                    try {
                        const response = await fetch('{{ route('chat.send') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({ message: text })
                        });
                        const data = await response.json();
                        if (!response.ok) throw new Error(data.message || 'Gagal');
                        this.chatMessages.push({ role: 'bot', text: data.jawaban });
                    } catch (error) {
                        this.chatMessages.push({
                            role: 'bot',
                            text: 'Maaf, asisten sedang tidak bisa dihubungi. Coba lagi sebentar.'
                        });
                    } finally {
                        this.chatLoading = false;
                        this.$nextTick(() => {
                            const box = this.$refs.chatBox;
                            if (box) box.scrollTop = box.scrollHeight;
                        });
                    }
                }
            };
        }
    </script>
</body>
</html>