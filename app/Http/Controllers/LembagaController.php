<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class LembagaController extends Controller
{
    public function lpm()
    {
        return view('lembaga.lpm');
    }

    public function bumdes()
    {
        return view('lembaga.bumdes');
    }

    public function pkk()
    {
        return view('lembaga.pkk');
    }

    public function taruna()
    {
        return view('lembaga.taruna');
    }

    public function adat()
    {
        return view('lembaga.adat');
    }
}
