<?php
    
    namespace App\Http\Controllers;

    use App\Models\data_kunjungan;
    use App\Models\daftar_unit;
    use Illuminate\Http\Request;
    use Illuminate\View\View;
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Str;

    class DataKunjunganController extends Controller
    {

        public function index(): View
        {
            $totalPengunjung = data_kunjungan::sum('jumlah_tamu');

            $kunjunganBulanIni = data_kunjungan::whereMonth('tanggal_kunjungan', now()->month)
                ->whereYear('tanggal_kunjungan', now()->year)
                ->count();

            $totalKunjungan = data_kunjungan::count();

            $units = daftar_unit::All();
            return view('home.index', compact(
                'totalPengunjung',
                'kunjunganBulanIni',
                'totalKunjungan',
                'units'
            ));
        }

        public function store(Request $request)
        {

            $request->validate([
                'nama_pengunjung' => 'required',
                'unit_id' => 'required',
                'instansi_asal' => 'required',
                'nomor_telepon' => 'required',
                // 'email' => 'nullable|email',
                'jumlah_tamu' => 'required|numeric',
                'tanggal_kunjungan' => 'required|date',
                'tujuan_kunjungan' => 'required',
                'alamat' => 'required',
                'foto_final' => 'required',
                'signature'   => 'nullable',
            ]);

            $fotoPath = null;

            if ($request->foto_final) {
                $foto = $request->foto_final;
                // hapus header base64
                $foto = preg_replace('/^data:image\/\w+;base64,/', '', $foto);
                $foto = base64_decode($foto);

                $fileName = 'foto_' . time() . '_' . Str::random(8) . '.jpg';
                Storage::disk('public')->put('swafoto/' . $fileName, $foto);
                
                $fotoPath = 'swafoto/' . $fileName;
            }

            $signaturePath = null;
            if ($request->signature) {
                $signature = $request->signature;
                // hapus header base64
                $signature = preg_replace('/^data:image\/\w+;base64,/', '', $signature);
                $signature = base64_decode($signature);
                $fileName = 'ttd_' . time() . '_' . Str::random(8) . '.png';
                Storage::disk('public')->put('signature/' . $fileName, $signature);
                $signaturePath = 'signature/' . $fileName;
            }


            data_kunjungan::create([
                'nama_pengunjung' => ucfirst($request->nama_pengunjung),
                'unit_id' => $request->unit_id,
                'instansi_asal' => ucfirst($request->instansi_asal),
                'tanggal_kunjungan' => $request->tanggal_kunjungan,
                'nomor_telepon' => $request->nomor_telepon,
                'jumlah_tamu' => $request->jumlah_tamu,
                // 'email' => ucfirst($request->email),
                'alamat' => ucfirst($request->alamat),
                'tujuan_kunjungan' => ucfirst($request->tujuan_kunjungan),
                'swafoto'      => $fotoPath,
                'signature' => $signaturePath,
            ]);

            // return redirect('/')->with('success', 'Data film berhasil ditambahkan');
            return redirect('/') //
                ->with('toast', ['type' => 'success', 'message' => 'Terima kasih🙏 Data Kunjungan Telah Tersimpan']);
        }
    }
