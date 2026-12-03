<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $menus = Menu::all();
        $counts = [
            'all' => $menus->count(),
            'Mie' => $menus->where('category', 'Mie')->count(),
            'Dimsum' => $menus->where('category', 'Dimsum')->count(),
            'Minuman' => $menus->where('category', 'Minuman')->count(),
        ];

        return view('catalog', compact('menus', 'counts'));
    }
}