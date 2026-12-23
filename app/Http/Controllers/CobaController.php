<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CobaController extends Controller
{
    public function index()
    {
        //
        $arrMhs = ["Joko Lelono", "prabowo", "Rafi", "Rudi Permana",
        "Sari Citra Lestari", "Rina Kumala Sari", "James Situmorang"];

        return view('contoh.tampil_data', ['mahasiswa' => $arrMhs]);
    }
}