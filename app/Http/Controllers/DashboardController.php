<?php

namespace App\Http\Controllers;

use App\Models\data_kunjungan;
use Illuminate\Http\Request;
use App\Models\daftar_unit;
use Carbon\Carbon;

class DashboardController extends Controller
{

    public function index(Request $request)
    {


        // $tahun = $request->tahun ?? now()->year;
        $tahun = $request->tahun;
        if (!$tahun) {
            $tahun = data_kunjungan::max(
                \DB::raw('YEAR(tanggal_kunjungan)')
            ) ?? now()->year;
        }


        $bulanSekarang = now()->month;
        $tahunSekarang = now()->year;

        $kunjunganBulanIni = data_kunjungan::whereMonth('tanggal_kunjungan', $bulanSekarang)
            ->whereYear('tanggal_kunjungan', $tahunSekarang)
            ->count();

        $totalPengunjung = data_kunjungan::sum('jumlah_tamu');

        $totalKunjungan = data_kunjungan::count();

        $kunjungan = data_kunjungan::selectRaw(
            'MONTH(tanggal_kunjungan) as bulan, COUNT(*) as total'
        )
            ->whereYear('tanggal_kunjungan', $tahun)
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        $labels = [];
        $data = [];

        for ($i = 1; $i <= 12; $i++) {
            $labels[] = Carbon::create()->month($i)->translatedFormat('F');
            $data[] = $kunjungan->firstWhere('bulan', $i)->total ?? 0;
        }

        $tahunList = data_kunjungan::selectRaw('YEAR(tanggal_kunjungan) as tahun')
            ->distinct()
            ->orderBy('tahun', 'desc')
            ->pluck('tahun');

        // $tahunList = data_kunjungan::selectRaw('YEAR(tanggal_kunjungan) as tahun')
        //     ->distinct()
        //     ->orderBy('tahun', 'desc')
        //     ->pluck('tahun');

        if (!$tahunList->contains(now()->year)) {
            $tahunList->push(now()->year);
        }

        $tahunList = $tahunList->sortDesc()->values();
        $tahunList = data_kunjungan::selectRaw('YEAR(tanggal_kunjungan) as tahun')
            ->distinct()
            ->orderBy('tahun', 'desc')
            ->pluck('tahun');

        if (!$tahunList->contains(now()->year)) {
            $tahunList->push(now()->year);
        }

        $tahunList = $tahunList->sortDesc()->values();



        // dd($tahun, $kunjungan, $data);
        return view('admin.index', compact(
            'kunjunganBulanIni',
            'totalPengunjung',
            'totalKunjungan',
            'labels',
            'data',
            'tahun',
            'tahunList'
        ));
    }
}
