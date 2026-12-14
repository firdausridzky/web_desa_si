<?php

namespace App\Http\Controllers;

use App\Models\Penduduk;
use App\Models\Pengaduan;
use App\Models\Surat;

class DashboardController extends Controller
{
    public function index()
    {
        $total = Penduduk::count();
        $laki = Penduduk::where('jenis_kelamin', 'L')->count();
        $perempuan = Penduduk::where('jenis_kelamin', 'P')->count();

        $suratStatus = Surat::selectRaw('status, count(*) as total')
            ->groupBy('status')->pluck('total', 'status');

        $aduanStatus = Pengaduan::selectRaw('status, count(*) as total')
            ->groupBy('status')->pluck('total', 'status');

        $perDusun = Penduduk::selectRaw('dusun, count(*) as total')
            ->groupBy('dusun')->pluck('total', 'dusun');

        $perKawin = Penduduk::selectRaw(
            'status_perkawinan, count(*) as total'
        )
            ->groupBy('status_perkawinan')
            ->pluck('total', 'status_perkawinan');

        return view('admin.dashboard', compact(
            'total',
            'laki',
            'perempuan',
            'suratStatus',
            'aduanStatus',
            'perDusun',
            'perKawin',
        ));
    }
}
