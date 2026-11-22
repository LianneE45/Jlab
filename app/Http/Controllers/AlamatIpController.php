<?php

namespace App\Http\Controllers;

use App\Models\AlamatIp;
use App\Models\PerangkatJaringan;
use Illuminate\Http\Request;

class AlamatIpController extends Controller
{
    public function index()
    {
        $daftarIp = AlamatIp::with('perangkat')->orderBy('ip_address')->get();
        $perangkat = PerangkatJaringan::orderBy('nama_perangkat')->get();
        return view('ip.index', compact('daftarIp', 'perangkat'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'perangkat_id' => 'nullable|exists:perangkat_jaringan,id',
            'ip_address' => 'required|ipv4',
            'subnet_mask' => 'required|string|max:20',
            'vlan_segmen' => 'nullable|string|max:100',
            'mac_address' => 'nullable|string|max:50',
            'status_ip' => 'required|in:Terpakai,Tersedia,Konflik',
            'keterangan' => 'nullable|string|max:255',
        ]);

        // Deteksi otomatis konflik IP jika IP sudah terdaftar sebelumnya
        $cekDuplikat = AlamatIp::where('ip_address', $data['ip_address'])->get();
        if ($cekDuplikat->count() > 0) {
            $data['status_ip'] = 'Konflik';
            AlamatIp::where('ip_address', $data['ip_address'])->update(['status_ip' => 'Konflik']);
            AlamatIp::create($data);

            return redirect()->route('ip.index')->with('warning', "Peringatan Konflik IP! Alamat {$data['ip_address']} terdeteksi digunakan lebih dari satu entri.");
        }

        AlamatIp::create($data);
        return redirect()->route('ip.index')->with('success', 'Data alamat IP berhasil disimpan.');
    }

    public function update(Request $request, AlamatIp $alamatIp)
    {
        $data = $request->validate([
            'perangkat_id' => 'nullable|exists:perangkat_jaringan,id',
            'ip_address' => 'required|ipv4',
            'subnet_mask' => 'required|string|max:20',
            'vlan_segmen' => 'nullable|string|max:100',
            'mac_address' => 'nullable|string|max:50',
            'status_ip' => 'required|in:Terpakai,Tersedia,Konflik',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $alamatIp->update($data);

        // Evaluasi ulang status konflik setelah diperbaiki
        $jumlahSama = AlamatIp::where('ip_address', $data['ip_address'])->count();
        if ($jumlahSama > 1) {
            AlamatIp::where('ip_address', $data['ip_address'])->update(['status_ip' => 'Konflik']);
        }

        return redirect()->route('ip.index')->with('success', 'Alokasi alamat IP berhasil diperbarui.');
    }

    public function destroy(AlamatIp $alamatIp)
    {
        $ipLama = $alamatIp->ip_address;
        $alamatIp->delete();

        // Jika sisa 1 entri setelah duplikat dihapus, kembalikan statusnya ke Terpakai
        $sisa = AlamatIp::where('ip_address', $ipLama)->get();
        if ($sisa->count() === 1 && $sisa->first()->status_ip === 'Konflik') {
            $sisa->first()->update(['status_ip' => $sisa->first()->perangkat_id ? 'Terpakai' : 'Tersedia']);
        }

        return redirect()->route('ip.index')->with('success', 'Data alamat IP berhasil dihapus.');
    }
}