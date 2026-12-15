<?php

namespace App\Http\Controllers;

use App\Models\Lapangan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LapanganController extends Controller
{
    // GET /lapangan → tampilkan tabel
    public function index()
    {
        $lapanganList = Lapangan::orderBy('id')->get();

        return view('lapangan.index', compact('lapanganList'));
    }

    // GET /lapangan/create → tampilkan form tambah
    public function create()
    {
        return view('lapangan.create');
    }

    // POST /lapangan → simpan data baru
    public function store(Request $request)
    {
        Lapangan::create($this->validasi($request));

        return redirect()->route('lapangan.index');
    }

    // GET /lapangan/{id}/edit → tampilkan form edit
    public function edit(Lapangan $lapangan)
    {
        return view('lapangan.edit', compact('lapangan'));
    }

    // PUT /lapangan/{id} → simpan perubahan
    public function update(Request $request, Lapangan $lapangan)
    {
        $lapangan->update($this->validasi($request));

        return redirect()->route('lapangan.index');
    }

    // DELETE /lapangan/{id} → hapus data
    public function destroy(Lapangan $lapangan)
    {
        $lapangan->delete();

        return redirect()->route('lapangan.index');
    }

    // aturan validasi, dipakai store & update
    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama_lapangan'   => ['required', 'string', 'max:100'],
            'jenis_olahraga'  => ['required', Rule::in(Lapangan::JENIS_OLAHRAGA)],
            'jenis_permukaan' => ['required', Rule::in(Lapangan::JENIS_PERMUKAAN)],
            'panjang'         => ['required', 'numeric', 'min:1', 'max:9999'],
            'lebar'           => ['required', 'numeric', 'min:1', 'max:9999'],
            'status'          => ['required', Rule::in(Lapangan::STATUS)],
        ]);
    }
}