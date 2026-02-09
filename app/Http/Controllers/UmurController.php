<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UmurController extends Controller
{
    public function form()
    {
        return view('umur.form');
    }

    public function kirim(Request $request)
    {

        // setiap form wajin validasi

        $request->validate([
            'nama' => ['required', 'string', 'min:2', 'max:30'],
            'umur' => ['required', 'integer', 'min:1', 'max:100'],
        ], [
            'nama.required' => "Input ini wajib diisi.",
            'nama.string' => "Input ini wajib berbentuk karakter.",
            'nama.min' => "Input ini minimal 2 karakter.",
            'nama.max' => "Input ini maksimal 30 karakter.",
        ]
        );
        

        // seuah session agar saat redirect, nilai umur masih ada.
        $request->session()
        ->put('age', $request->umur);
        return redirect()->route('dashboard');
    }

    public function dashboard()
    {
        return view('umur.dashboard');
    }


}
