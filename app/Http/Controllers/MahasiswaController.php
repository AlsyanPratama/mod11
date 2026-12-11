<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    // halaman form input
    public function form()
    {
        return view('form');
    }

    // simpan nama & NIM ke session
    public function simpan(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'nim'  => 'required|digits_between:8,15',
        ]);

        $request->session()->put('nama', $validated['nama']);
        $request->session()->put('nim', $validated['nim']);

        return redirect()->route('tampil');
    }

    // halaman tampil data dari session
    public function tampil(Request $request)
    {
        if (!$request->session()->has('nama')) {
            return redirect()->route('form');
        }

        return view('tampil', [
            'nama' => $request->session()->get('nama'),
            'nim'  => $request->session()->get('nim'),
        ]);
    }

    // hapus session
    public function hapus(Request $request)
    {
        $request->session()->forget(['nama', 'nim']);
        return redirect()->route('form');
    }
}