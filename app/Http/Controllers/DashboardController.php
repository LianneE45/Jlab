<?php

namespace App\Http\Controllers;

use App\Models\AlamatIp;
use App\Models\InsidenJaringan;
use App\Models\PerangkatJaringan;
use App\Models\RiwayatPemeriksaan;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPerangkat = PerangkatJaringan::count();
        $perangkatOnline = PerangkatJaringan::where('status_konektivitas', 'Online')->count();
        $perangkatOffline = PerangkatJaringan::where('status_konektivitas', 'Offline')->count();
        $gangguanFungsi = PerangkatJaringan::where('status_fungsi', '!=', 'Normal')->count();

        $ipTerpakai = AlamatIp::where('status_ip', 'Terpakai')->count();
        $ipKonflik = AlamatIp::where('status_ip', 'Konflik')->count();

        $insidenAktif = InsidenJaringan::with('perangkat')
            ->whereIn('status_insiden', ['Open', 'In Progress'])
            ->latest('waktu_kejadian')
            ->take(5)
            ->get();

        $pemeriksaanTerakhir = RiwayatPemeriksaan::with('perangkat')
            ->latest('waktu_periksa')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalPerangkat',
            'perangkatOnline',
            'perangkatOffline',
            'gangguanFungsi',
            'ipTerpakai',
            'ipKonflik',
            'insidenAktif',
            'pemeriksaanTerakhir'
        ));
    }
}