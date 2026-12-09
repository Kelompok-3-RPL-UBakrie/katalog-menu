<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Mie Satirr</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-slate-50 min-h-screen" x-data="{
    openAddModal: false,
    openEditModal: false,
    editData: {
        id: '',
        name: '',
        category: 'Mie',
        badge: '',
        tags_input: '',
        price: '',
        status: 'Ready',
        description: '',
        image: '',
        gofood_url: '',
        grabfood_url: '',
        shopeefood_url: ''
    },
    openEdit(menu) {
        this.editData = {
            id: menu.id,
            name: menu.name,
            category: menu.category,
            badge: menu.badge || '',
            tags_input: Array.isArray(menu.tags) ? menu.tags.join(', ') : '',
            price: menu.price,
            status: menu.status,
            description: menu.description,
            image: menu.image,
            gofood_url: menu.gofood_url || '',
            grabfood_url: menu.grabfood_url || '',
            shopeefood_url: menu.shopeefood_url || ''
        };
        this.openEditModal = true;
    }
}">

    <!-- Navbar -->
    <nav class="bg-white border-b border-slate-200 sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-pink-600 text-white font-bold flex items-center justify-center">G</div>
                <span class="font-bold text-slate-800">Admin Panel Mie Satirr</span>
            </div>

            <div class="flex items-center gap-4">
                <div class="text-right hidden sm:block">
                    <p class="text-sm font-bold text-slate-800">{{ session('admin_nama') }}</p>
                    <p class="text-xs text-slate-500">ID: {{ session('admin_id') }} • <span class="uppercase text-pink-600 font-semibold">{{ session('admin_role') }}</span></p>
                </div>

                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-slate-100 hover:bg-red-50 hover:text-red-600 text-slate-700 text-xs font-bold px-3.5 py-2 rounded-lg transition">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Alert Success -->
        @if (session('success'))
            <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-sm font-semibold flex items-center justify-between">
                <span>✅ {{ session('success') }}</span>
            </div>
        @endif

        <!-- Alert Validation Errors -->
        @if ($errors->any())
            <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
                <p class="font-bold mb-1">Terjadi kesalahan input:</p>
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Card Tabel Menu -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 class="text-xl font-extrabold text-slate-900">Manajemen Menu Katalog</h1>
                    <p class="text-xs text-slate-500 mt-0.5">Kelola daftar menu, harga, status ketersediaan, dan link pemesanan online.</p>
                </div>

                <div class="flex items-center gap-2.5">
                    <a href="{{ route('admin.chat-logs') }}"
                       class="bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold px-4 py-2.5 rounded-xl transition">
                        Riwayat Chat
                    </a>
                    <a href="{{ route('catalog.index') }}" target="_blank"
                       class="bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold px-4 py-2.5 rounded-xl transition">
                        Lihat Katalog ↗
                    </a>
                    <button @click="openAddModal = true"
                       class="bg-pink-600 hover:bg-pink-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow-sm transition">
                        + Tambah Menu Baru
                    </button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                            <th class="py-3.5 px-5">Menu</th>
                            <th class="py-3.5 px-4">Kategori</th>
                            <th class="py-3.5 px-4">Harga</th>
                            <th class="py-3.5 px-4">Link Order</th>
                            <th class="py-3.5 px-4">Status</th>
                            <th class="py-3.5 px-5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse ($menus as $menu)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-3.5 px-5">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $menu->image }}" alt="{{ $menu->name }}" class="w-12 h-12 rounded-xl object-cover border border-slate-200">
                                    <div>
                                        <p class="font-bold text-slate-900">{{ $menu->name }}</p>
                                        @if($menu->badge)
                                            <span class="text-[11px] text-slate-500">{{ $menu->badge }}</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="bg-sky-50 text-sky-700 text-xs font-semibold px-2.5 py-1 rounded-md">
                                    {{ $menu->category }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 font-extrabold text-pink-600">
                                Rp {{ number_format($menu->price, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-1.5 text-[11px] font-bold">
                                    <span class="{{ $menu->gofood_url ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-400' }} px-2 py-0.5 rounded">GoFood</span>
                                    <span class="{{ $menu->grabfood_url ? 'bg-green-100 text-green-700' : 'bg-slate-100 text-slate-400' }} px-2 py-0.5 rounded">Grab</span>
                                    <span class="{{ $menu->shopeefood_url ? 'bg-orange-100 text-orange-700' : 'bg-slate-100 text-slate-400' }} px-2 py-0.5 rounded">Shopee</span>
                                </div>
                            </td>
                            <td class="py-3.5 px-4">
                                @if($menu->status === 'Ready')
                                    <span class="bg-emerald-50 text-emerald-700 text-xs font-bold px-2.5 py-1 rounded-full">✓ Ready</span>
                                @else
                                    <span class="bg-red-50 text-red-600 text-xs font-bold px-2.5 py-1 rounded-full">✕ Habis</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-5 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <button @click='openEdit(@json($menu))'
                                        class="bg-amber-50 hover:bg-amber-100 text-amber-700 text-xs font-bold px-3 py-1.5 rounded-lg transition">
                                        Edit
                                    </button>

                                    <form action="{{ route('admin.menus.destroy', $menu->id) }}" method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus menu {{ $menu->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="bg-red-50 hover:bg-red-100 text-red-600 text-xs font-bold px-3 py-1.5 rounded-lg transition">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-400 text-sm">
                                Belum ada menu yang ditambahkan. Klik tombol <strong>+ Tambah Menu Baru</strong>.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- MODAL TAMBAH MENU -->
    <div x-show="openAddModal" x-cloak class="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-4 overflow-y-auto">
        <div @click.away="openAddModal = false" class="bg-white rounded-2xl max-w-2xl w-full p-6 shadow-xl my-8">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-5">
                <h2 class="text-lg font-extrabold text-slate-900">Tambah Menu Baru</h2>
                <button @click="openAddModal = false" class="text-slate-400 hover:text-slate-700 font-bold">✕</button>
            </div>

            <form action="{{ route('admin.menus.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Nama Menu *</label>
                        <input type="text" name="name" required placeholder="Contoh: Mie Satirr Lv 1 - 4"
                            class="w-full px-3.5 py-2 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-pink-500 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Kategori *</label>
                        <select name="category" required class="w-full px-3.5 py-2 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-pink-500 focus:outline-none">
                            <option value="Mie">Mie</option>
                            <option value="Dimsum">Dimsum</option>
                            <option value="Minuman">Minuman</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Harga (Rp) *</label>
                        <input type="number" name="price" required placeholder="11000"
                            class="w-full px-3.5 py-2 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-pink-500 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Status *</label>
                        <select name="status" required class="w-full px-3.5 py-2 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-pink-500 focus:outline-none">
                            <option value="Ready">Ready</option>
                            <option value="Habis">Habis</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Badge Highlight</label>
                        <input type="text" name="badge" placeholder="Contoh: 🔥 Paling Diminati"
                            class="w-full px-3.5 py-2 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-pink-500 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Tags (Pisahkan dengan koma)</label>
                        <input type="text" name="tags_input" placeholder="Pedas Manis, Pangsit Goreng, Halal"
                            class="w-full px-3.5 py-2 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-pink-500 focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Deskripsi Menu *</label>
                    <textarea name="description" rows="2" required placeholder="Deskripsi singkat menu..."
                        class="w-full px-3.5 py-2 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-pink-500 focus:outline-none"></textarea>
                </div>

                <!-- Upload atau URL Gambar -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 bg-slate-50 p-3.5 rounded-xl border border-slate-200/70">
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Upload Foto Menu</label>
                        <input type="file" name="image_file" accept="image/*" class="w-full text-xs text-slate-600">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Atau Link URL Gambar</label>
                        <input type="url" name="image_url" placeholder="https://..."
                            class="w-full px-3 py-1.5 bg-white border border-slate-200 rounded-lg text-xs focus:outline-none">
                    </div>
                </div>

                <!-- Link Pemesanan -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-emerald-700 mb-1">Link GoFood</label>
                        <input type="url" name="gofood_url" placeholder="https://gofood.co.id/..."
                            class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-green-700 mb-1">Link GrabFood</label>
                        <input type="url" name="grabfood_url" placeholder="https://food.grab.com/..."
                            class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-orange-600 mb-1">Link ShopeeFood</label>
                        <input type="url" name="shopeefood_url" placeholder="https://shopee.co.id/..."
                            class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs focus:outline-none">
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-4 border-t border-slate-100">
                    <button type="button" @click="openAddModal = false" class="px-4 py-2 text-xs font-bold text-slate-600 bg-slate-100 rounded-xl">Batal</button>
                    <button type="submit" class="px-5 py-2 text-xs font-bold text-white bg-pink-600 hover:bg-pink-700 rounded-xl">Simpan Menu</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT MENU -->
    <div x-show="openEditModal" x-cloak class="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-4 overflow-y-auto">
        <div @click.away="openEditModal = false" class="bg-white rounded-2xl max-w-2xl w-full p-6 shadow-xl my-8">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-5">
                <h2 class="text-lg font-extrabold text-slate-900">Edit Menu</h2>
                <button @click="openEditModal = false" class="text-slate-400 hover:text-slate-700 font-bold">✕</button>
            </div>

            <form :action="`/admin/menus/${editData.id}`" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Nama Menu *</label>
                        <input type="text" name="name" x-model="editData.name" required
                            class="w-full px-3.5 py-2 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-pink-500 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Kategori *</label>
                        <select name="category" x-model="editData.category" required class="w-full px-3.5 py-2 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-pink-500 focus:outline-none">
                            <option value="Mie">Mie</option>
                            <option value="Dimsum">Dimsum</option>
                            <option value="Minuman">Minuman</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Harga (Rp) *</label>
                        <input type="number" name="price" x-model="editData.price" required
                            class="w-full px-3.5 py-2 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-pink-500 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Status *</label>
                        <select name="status" x-model="editData.status" required class="w-full px-3.5 py-2 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-pink-500 focus:outline-none">
                            <option value="Ready">Ready</option>
                            <option value="Habis">Habis</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Badge Highlight</label>
                        <input type="text" name="badge" x-model="editData.badge"
                            class="w-full px-3.5 py-2 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-pink-500 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Tags (Pisahkan dengan koma)</label>
                        <input type="text" name="tags_input" x-model="editData.tags_input"
                            class="w-full px-3.5 py-2 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-pink-500 focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Deskripsi Menu *</label>
                    <textarea name="description" rows="2" x-model="editData.description" required
                        class="w-full px-3.5 py-2 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-pink-500 focus:outline-none"></textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 bg-slate-50 p-3.5 rounded-xl border border-slate-200/70">
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Ganti Foto Menu (Opsional)</label>
                        <input type="file" name="image_file" accept="image/*" class="w-full text-xs text-slate-600">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Atau Ganti URL Gambar</label>
                        <input type="url" name="image_url" placeholder="Kosongkan jika tidak diubah"
                            class="w-full px-3 py-1.5 bg-white border border-slate-200 rounded-lg text-xs focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-emerald-700 mb-1">Link GoFood</label>
                        <input type="url" name="gofood_url" x-model="editData.gofood_url"
                            class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-green-700 mb-1">Link GrabFood</label>
                        <input type="url" name="grabfood_url" x-model="editData.grabfood_url"
                            class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-orange-600 mb-1">Link ShopeeFood</label>
                        <input type="url" name="shopeefood_url" x-model="editData.shopeefood_url"
                            class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs focus:outline-none">
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-4 border-t border-slate-100">
                    <button type="button" @click="openEditModal = false" class="px-4 py-2 text-xs font-bold text-slate-600 bg-slate-100 rounded-xl">Batal</button>
                    <button type="submit" class="px-5 py-2 text-xs font-bold text-white bg-pink-600 hover:bg-pink-700 rounded-xl">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>