<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Artisan;

class MenuController extends Controller
{
    public function index()
    {
        // Mengambil semua menu root beserta seluruh anak-anaknya secara eksplisit menghindari lazy loading
        $menus = Menu::whereNull('parent_id')
            ->with(['children.children.children'])
            ->orderBy('order')
            ->get();
        return view('admin.menu.index', compact('menus'));
    }

    public function create()
    {
        // PERBAIKAN: Ambil semua menu agar user bisa memilih Parent dari level manapun (L1, L2, atau L3)
        // Kita gunakan orderBy agar mudah dicari di dropdown
        $allMenus = Menu::orderBy('name')->get();
        return view('admin.menu.create', compact('allMenus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'url' => 'nullable|string',
            'icon' => 'nullable|string',
            'order' => 'required|integer', // Pastikan order divalidasi
        ]);

        $data = $request->only(['name', 'url', 'icon', 'parent_id', 'order', 'target']);
        $data['is_active'] = $request->has('is_active');
        if (empty($data['parent_id'])) {
            $data['parent_id'] = null;
        }

        Menu::create($data);
        Cache::forget('public_menus_tree');
        Cache::forget('navbar_menus');

        return redirect()->route('admin.menu.index')->with('success', 'Menu berhasil ditambahkan ke Draft!');
    }

    public function edit($id)
    {
        $menu = Menu::findOrFail($id);
        
        // Ambil semua menu untuk pilihan Parent, kecuali menu itu sendiri agar tidak terjadi circular reference
        $allMenus = Menu::where('id', '!=', $id)->orderBy('name')->get();
        
        return view('admin.menu.edit', compact('menu', 'allMenus'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'url' => 'required',
            'order' => 'required|integer',
        ]);

        $menu = Menu::findOrFail($id);
        
        $data = $request->only(['name', 'url', 'icon', 'parent_id', 'order', 'target']);
        $data['is_active'] = $request->has('is_active');
        
        // Menangani jika parent_id kosong (diubah jadi Root)
        if (empty($data['parent_id'])) {
            $data['parent_id'] = null;
        }

        $menu->update($data);

        Cache::forget('public_menus_tree');
        Cache::forget('navbar_menus');

        return redirect()->route('admin.menu.index')->with('success', 'Menu berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $menu = Menu::findOrFail($id);
        
        // Hapus anak-anaknya terlebih dahulu untuk menghindari orphan data
        $menu->children()->delete(); 
        $menu->delete();

        Cache::forget('public_menus_tree');
        Cache::forget('navbar_menus');

        return back()->with('success', 'Menu berhasil dihapus.');
    }

    public function deploy()
    {
        Cache::forget('public_menus_tree');
        Cache::forget('navbar_menus');
        Artisan::call('view:clear');

        return back()->with('success', 'Arsitektur Navigasi berhasil dideploy ke website utama!');
    }
}