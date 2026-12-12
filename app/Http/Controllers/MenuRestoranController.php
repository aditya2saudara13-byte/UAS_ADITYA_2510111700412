<?php

namespace App\Http\Controllers;

use App\Models\MenuRestoran;
use Illuminate\Http\Request;

class MenuRestoranController extends Controller
{
    public function index(Request $request)
    {
        $kategori = $request->query('kategori');

        $menus = MenuRestoran::when(
                in_array($kategori, MenuRestoran::KATEGORI, true),
                fn ($query) => $query->where('kategori', $kategori)
            )
            ->orderBy('kategori')
            ->orderBy('nama_menu')
            ->paginate(8)
            ->withQueryString();

        return view('page.menu', [
            'menus' => $menus,
            'kategoriList' => MenuRestoran::KATEGORI,
            'kategoriAktif' => $kategori,
        ]);
    }

    public function show($id)
    {
        $menu = MenuRestoran::findOrFail($id);

        return view('page.menu-detail', compact('menu'));
    }
}