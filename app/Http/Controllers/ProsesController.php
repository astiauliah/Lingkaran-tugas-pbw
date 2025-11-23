<?php

namespace App\Http\Controllers;

use Laravel\Lumen\Routing\Controller as BaseController;
use Illuminate\Http\Request;

class ProsesController extends BaseController
{
    public function hitung(Request $request)
    {
        // Ambil input jari-jari
        $jari = $request->input('jari_jari');

        // Hitung luas lingkaran
        $luas = pi() * $jari * $jari;

        // Kembalikan hasil dalam format JSON
        return response()->json([
            'jari jari lingkarannya' => $jari,
            'luas lingkaran' => round($luas, 2)
        ]);
    }
}
