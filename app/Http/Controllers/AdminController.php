<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\data_kunjungan;
use App\Models\daftar_unit;
use App\Models\User;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function login()
    {
        return view('admin-riki.login');
    }

    public function data_tamu(): View
    {
        $kunjungans = data_kunjungan::with('unit')
            ->orderBy('tanggal_kunjungan', 'desc')
            ->get();

        // 🔹 ambil tahun dari data yang ADA
        $tahunList = data_kunjungan::select(
            DB::raw('YEAR(tanggal_kunjungan) as tahun')
        )
            ->distinct()
            ->orderBy('tahun', 'desc')
            ->pluck('tahun');

        // 🔹 Data unit kerja (bidang)
        $units = daftar_unit::orderBy('nama_unit')->get();

        return view('admin.data_tamu', compact('kunjungans', 'tahunList', 'units'));
    }



    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }


    public function destroy_data_tamu($id)
    {
        $kunjungan = data_kunjungan::findOrFail($id);

        // hapus file foto & tanda tangan
        if ($kunjungan->swafoto) {
            Storage::delete($kunjungan->swafoto);
        }

        if ($kunjungan->signature) {
            Storage::delete($kunjungan->signature);
        }

        $kunjungan->delete();

        return redirect()->back()->with('success', 'Data kunjungan berhasil dihapus');
    }

    public function login_store(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $user = User::where('name', $request->username)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors([
                'name' => 'Username atau password salah'
            ]);
        }

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    public function dashboard()
    {
        return view('admin.index');
    }

    public function kunjungan()
    {
        return view('admin-riki.daftar_kunjungan');
    }
}
