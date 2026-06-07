<?php

namespace App\Http\Controllers;

use App\Models\Desa;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function map()
    {
        // Menarik semua data desa yang sudah diisi oleh Seeder
        $desa = Desa::all();

        return view('public.map', compact('desa'));
    }
}