<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminMenuController extends Controller
{
    // READ: Tampilkan Dashboard & Daftar Menu
    public function index()
    {
        $menus = Menu::latest()->get();
        return view('admin.dashboard', compact('menus'));
    }

    // CREATE: Simpan Menu Baru
    public function store(Request $request)
    {
        $request->validate([
            'name'           => 'required|string|max:255',
            'category'       => 'required|string|in:Mie,Dimsum,Minuman',
            'badge'          => 'nullable|string|max:100',
            'tags_input'     => 'nullable|string',
            'price'          => 'required|integer|min:0',
            'status'         => 'required|string|in:Ready,Habis',
            'description'    => 'required|string',
            'image_file'     => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'image_url'      => 'nullable|url',
            'gofood_url'     => 'nullable|url',
            'grabfood_url'   => 'nullable|url',
            'shopeefood_url' => 'nullable|url',
        ]);

        // Handle Upload Gambar atau URL Gambar
        $imagePath = 'https://images.unsplash.com/photo-1612929633738-8fe44f7ec841?auto=format&fit=crop&w=600&q=80';
        if ($request->hasFile('image_file')) {
            $path = $request->file('image_file')->store('menus', 'public');
            $imagePath = '/storage/' . $path;
        } elseif ($request->filled('image_url')) {
            $imagePath = $request->image_url;
        }

        // Ubah string tags dipisah koma menjadi array
        $tags = $request->filled('tags_input')
            ? array_map('trim', explode(',', $request->tags_input))
            : [];

        Menu::create([
            'name'           => $request->name,
            'category'       => $request->category,
            'badge'          => $request->badge,
            'tags'           => $tags,
            'price'          => $request->price,
            'status'         => $request->status,
            'description'    => $request->description,
            'image'          => $imagePath,
            'gofood_url'     => $request->gofood_url,
            'grabfood_url'   => $request->grabfood_url,
            'shopeefood_url' => $request->shopeefood_url,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Menu "' . $request->name . '" berhasil ditambahkan!');
    }

    // UPDATE: Perbarui Data Menu
    public function update(Request $request, Menu $menu)
    {
        $request->validate([
            'name'           => 'required|string|max:255',
            'category'       => 'required|string|in:Mie,Dimsum,Minuman',
            'badge'          => 'nullable|string|max:100',
            'tags_input'     => 'nullable|string',
            'price'          => 'required|integer|min:0',
            'status'         => 'required|string|in:Ready,Habis',
            'description'    => 'required|string',
            'image_file'     => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'image_url'      => 'nullable|url',
            'gofood_url'     => 'nullable|url',
            'grabfood_url'   => 'nullable|url',
            'shopeefood_url' => 'nullable|url',
        ]);

        $imagePath = $menu->image;
        if ($request->hasFile('image_file')) {
            // Hapus file lama jika berasal dari storage lokal
            if (str_starts_with($menu->image, '/storage/')) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $menu->image));
            }
            $path = $request->file('image_file')->store('menus', 'public');
            $imagePath = '/storage/' . $path;
        } elseif ($request->filled('image_url')) {
            $imagePath = $request->image_url;
        }

        $tags = $request->filled('tags_input')
            ? array_map('trim', explode(',', $request->tags_input))
            : [];

        $menu->update([
            'name'           => $request->name,
            'category'       => $request->category,
            'badge'          => $request->badge,
            'tags'           => $tags,
            'price'          => $request->price,
            'status'         => $request->status,
            'description'    => $request->description,
            'image'          => $imagePath,
            'gofood_url'     => $request->gofood_url,
            'grabfood_url'   => $request->grabfood_url,
            'shopeefood_url' => $request->shopeefood_url,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Menu "' . $menu->name . '" berhasil diperbarui!');
    }

    // DELETE: Hapus Menu
    public function destroy(Menu $menu)
    {
        if (str_starts_with($menu->image, '/storage/')) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $menu->image));
        }

        $menuName = $menu->name;
        $menu->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Menu "' . $menuName . '" berhasil dihapus!');
    }
}