<?php

namespace App\Http\Controllers;

use App\Models\daftar_unit;
use Illuminate\Http\Request;
use Illuminate\View\View;


class DaftarUnitController extends Controller
{
    public function data_unit(): View
    {
        $units = daftar_unit::orderby('nama_unit')
            ->get();
        return view('admin.data_unit', compact('units'));
    }

    public function unit_store(Request $request)
    {
        $request->validate([
            'nama_bidang'      => 'required|string|max:255',
            'nama_koordinator' => 'required|string|max:255',
        ], [
            'nama_bidang.required'      => 'Nama bidang wajib diisi.',
            'nama_koordinator.required' => 'Nama koordinator wajib diisi.',
        ]);

        daftar_unit::create([
            'nama_unit'  => $request->nama_bidang,
            'nama_ketua' => $request->nama_koordinator,
        ]);

        return redirect()
            ->back()
            ->with('success', 'Data unit kerja berhasil ditambahkan.');
    }


    public function update(Request $request, $id)
    {
        // Validasi input
        $request->validate([
            'nama_bidang'      => 'required|string|max:255',
            'nama_koordinator' => 'required|string|max:255',
        ]);

        // Cari data unit
        $unit = Daftar_Unit::findOrFail($id);

        // Update data
        $unit->update([
            'nama_unit'   => $request->nama_bidang,
            'nama_ketua'  => $request->nama_koordinator,
        ]);

        // Redirect kembali
        return redirect()
            ->back()
            ->with('success', 'Data Unit Kerja berhasil diperbarui');
    }

    public function destroy($id)
    {
        $unit = Daftar_Unit::findOrFail($id);
        $unit->delete();

        return redirect()
            ->route('data.unit')
            ->with('success', 'Data Unit Kerja berhasil dihapus');
    }
}
