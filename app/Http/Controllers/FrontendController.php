<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Menu;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    /**
     * Menampilkan halaman dinamis berdasarkan slug
     */
    public function showPage($slug)
    {
        // 1. Cari halaman di tabel pages yang slug-nya cocok dengan URL
        $page = Page::where('slug', $slug)->first();

        // 2. Jika tidak ada di tabel pages, coba cek apakah ini link manual/hardcode
        if (!$page) {
            abort(404, 'Halaman tidak ditemukan');
        }

        // 3. Lempar ke view frontend
        return view('frontend.page', compact('page'));
    }
}