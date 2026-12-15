<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AlatOlahraga;

class AlatOlahragaController extends Controller
{
    public function index()
    {
        $alatList = AlatOlahraga::orderBy('id')->get();

        return view('alat-olahraga.index', ['alatList' => $alatList]);
    }

    public function create()
    {
        return view('alat-olahraga.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_alat' => ['required', 'string'],
            'kategori' => ['required', 'in:Tenis,Futsal,Badminton,Renang,Basket,Lainnya'],
            'kondisi' => ['required', 'in:Baru,Baik,Perlu Perbaikan,Rusak'],
            'tarif' => ['required', 'integer', 'min:0'],
        ]);

        AlatOlahraga::create($data);

        return redirect()->route('alat-olahraga.index');
    }

    public function edit(AlatOlahraga $alat)
    {
        return view('alat-olahraga.edit', ['alat' => $alat]);
    }

    public function update(Request $request, AlatOlahraga $alat)
    {
        $data = $request->validate([
            'nama_alat' => ['required', 'string'],
            'kategori' => ['required', 'in:Tenis,Futsal,Badminton,Renang,Basket,Lainnya'],
            'kondisi' => ['required', 'in:Baru,Baik,Perlu Perbaikan,Rusak'],
            'tarif' => ['required', 'integer', 'min:0'],
        ]);

        $alat->update($data);

        return redirect()->route('alat-olahraga.index');
    }

    public function destroy(AlatOlahraga $alat)
    {
        $alat->delete();

        return redirect()->route('alat-olahraga.index');
    }
}
