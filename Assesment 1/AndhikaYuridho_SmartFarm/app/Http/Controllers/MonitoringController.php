<?php

namespace App\Http\Controllers;

use App\Models\Monitoring;
use Illuminate\Http\Request;

class MonitoringController extends Controller
{
    public function prosesData(Request $request){
        $kelembapanTanah = $request->kelembapan_tanah;
        if ($kelembapanTanah < 35) {
            $statusLahan = 'Kering';
        } else if ($kelembapanTanah <= 75) {
            $statusLahan = 'Normal';
        } else {
            $statusLahan = 'Basah';

        }

        $data = Monitoring::create([
            'lokasi' => $request->lokasi,
            'nama_tanaman' => $request->nama_tanaman,
            'kelembapan_tanah' => $request->kelembapan_tanah,
            'suhu_udara' => $request->suhu_udara,
            'kelembapan_udara' => $request->kelembapan_udara,
            'status_lahan' => $statusLahan,
        ]);

        return view('hasil-monitoring');
        // print_r($data);
    }

    public function riwayat() {
        return view('riwayat', ['data' => Monitoring::all()]);
    }
}
