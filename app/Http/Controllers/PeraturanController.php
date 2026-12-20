<?php

namespace App\Http\Controllers;

use App\Models\Peraturan;
use Illuminate\Http\Request;

class PeraturanController extends Controller
{
    public function index(Request $request)
    {
        $query = Peraturan::query();

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', '%' . $search . '%')
                  ->orWhere('nomor', 'like', '%' . $search . '%');
            });
        }

        $peraturan = $query->latest()->paginate(10)->withQueryString();

        return view('peraturan.index', compact('peraturan'));
    }
}
