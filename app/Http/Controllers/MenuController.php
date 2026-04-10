<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        // Mengambil menu utama (L1) yang tidak punya parent_id
        // 'children.children.children' adalah cara memanggil L2, L3, dan L4
        $public_menus = Menu::whereNull('parent_id')
            ->with(['children.children.children']) 
            ->where('is_active', true)
            ->orderBy('order', 'asc')
            ->get();

        // Jika Anda ingin mengirim ke view beranda:
        return view('beranda', compact('public_menus'));
    }
}