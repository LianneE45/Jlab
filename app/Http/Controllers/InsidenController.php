<?php

namespace App\Http\Controllers;

use App\Models\InsidenJaringan;
use App\Models\PerangkatJaringan;
use Illuminate\Http\Request;

class InsidenController extends Controller
{
    public function index()
    {
        $insiden = InsidenJaringan::with('perangkat')->latest('waktu_kejadian')->get();
        $perangkat = PerangkatJaringan::orderBy('nama_perangkat')->get();
        return view('insiden.index', compact('insiden', 'perangkat'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'perangkat_id' => 'required|exists:perangkat_jaringan,id',
            'judul_gangguan' => 'required|string|max:255',
            'deskripsi_gangguan' => 'required|string',
            'tingkat_keparahan' => 'required|in:Low,Medium,High,Critical',
            'waktu_kejadian' => 'required|date',
        ]);

        $urutan = InsidenJaringan::count() + 1;
        $data['kode_tiket'] = 'INC-' . date('Y') . '-' . str_pad($urutan, 3, '0', STR_PAD_LEFT);
        $data['status_insiden'] = 'Open';

        InsidenJaringan::create($data);

        // Tandai status fungsi perangkat mengalami gangguan layanan
        PerangkatJaringan::where('id', $data['perangkat_id'])->update([
            'status_fungsi' => 'Gangguan Layanan',
        ]);

        return redirect()->route('insiden.index')->with('warning', "Tiket gangguan {$data['kode_tiket']} berhasil dicatat.");
    }

    public function update(Request $request, InsidenJaringan $insiden)
    {
        $data = $request->validate([
            'status_insiden' => 'required|in:Open,In Progress,Resolved',
            'tingkat_keparahan' => 'required|in:Low,Medium,High,Critical',
            'tindakan_pemulihan' => 'nullable|string',
        ]);

        if ($data['status_insiden'] === 'Resolved' && !$insiden->waktu_selesai) {
            $data['waktu_selesai'] = now();
        }

        $insiden->update($data);

        // Jika insiden sudah selesai (Resolved), kembalikan status fungsi perangkat ke Normal
        if ($data['status_insiden'] === 'Resolved') {
            $insiden->perangkat()->update(['status_fungsi' => 'Normal']);
        }

        return redirect()->route('insiden.index')->with('success', "Status tiket {$insiden->kode_tiket} berhasil diperbarui.");
    }

    public function destroy(InsidenJaringan $insiden)
    {
        $insiden->delete();
        return redirect()->route('insiden.index')->with('success', 'Data laporan insiden berhasil dihapus.');
    }
}