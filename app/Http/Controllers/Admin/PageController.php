<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PageController extends Controller
{
    public function index()
    {
        // Menampilkan daftar menu yang bisa diisi kontennya (Hanya root menu, dan load children + page)
        $menus = Menu::whereNull('parent_id')
            ->with([
                'page',
                'children.page',
                'children.children.page',
                'children.children.children.page'
            ])
            ->orderBy('order')
            ->get();
        return view('admin.pages.index', compact('menus'));
    }

    public function create(Request $request)
    {
        $selectedMenu = Menu::findOrFail($request->menu_id);
        return view('admin.pages.create', compact('selectedMenu'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'menu_id' => 'required|exists:menus,id',
            'content' => 'required',
        ]);

        $menu = Menu::find($request->menu_id);

        Page::updateOrCreate(
            ['menu_id' => $menu->id], // Jika sudah ada, diupdate
            [
                'title'   => $menu->name,
                'slug'    => Str::slug($menu->url), // Gunakan URL menu sebagai slug
                'content' => clean($request->content),
            ]
        );

        return redirect()->route('admin.pages.index')->with('success', 'Konten halaman berhasil disimpan!');
    }
}