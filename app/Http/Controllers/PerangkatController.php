<?php

namespace App\Http\Controllers;

use App\Models\PerangkatJaringan;
use App\Models\Topologi;
use Illuminate\Http\Request;

class PerangkatController extends Controller
{
    public function index(Request $request)
    {
        $query = PerangkatJaringan::with('alamatIp');

        if ($request->filled('jenis')) {
            $query->where('jenis_perangkat', $request->jenis);
        }

        if ($request->filled('cari')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_perangkat', 'like', '%' . $request->cari . '%')
                  ->orWhere('kode_perangkat', 'like', '%' . $request->cari . '%')
                  ->orWhere('lokasi', 'like', '%' . $request->cari . '%');
            });
        }

        $perangkat = $query->latest()->get();
        return view('perangkat.index', compact('perangkat'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode_perangkat' => 'required|string|unique:perangkat_jaringan,kode_perangkat',
            'nama_perangkat' => 'required|string|max:255',
            'jenis_perangkat' => 'required|in:Router,Switch,Access Point,Server,PC,Kabel/Panel',
            'merek_model' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'status_konektivitas' => 'required|in:Online,Offline,Unknown',
            'status_fungsi' => 'required|in:Normal,Gangguan Layanan,Maintenance',
            'catatan_konfigurasi' => 'nullable|string',
        ]);

        if (!empty($data['catatan_konfigurasi'])) {
            $waktu = now()->format('d/m/Y H:i');
            $data['catatan_konfigurasi'] = "[{$waktu}] Konfigurasi awal:\n" . $data['catatan_konfigurasi'];
        }

        $perangkat = PerangkatJaringan::create($data);
        $this->sinkronkanStatusLink($perangkat);

        return redirect()->route('perangkat.index')->with('success', 'Perangkat jaringan berhasil ditambahkan.');
    }

    public function update(Request $request, PerangkatJaringan $perangkat)
    {
        $data = $request->validate([
            'kode_perangkat' => 'required|string|unique:perangkat_jaringan,kode_perangkat,' . $perangkat->id,
            'nama_perangkat' => 'required|string|max:255',
            'jenis_perangkat' => 'required|in:Router,Switch,Access Point,Server,PC,Kabel/Panel',
            'merek_model' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'status_konektivitas' => 'required|in:Online,Offline,Unknown',
            'status_fungsi' => 'required|in:Normal,Gangguan Layanan,Maintenance',
            'catatan_konfigurasi' => 'nullable|string',
            'log_perubahan' => 'nullable|string',
        ]);

        $catatanLama = $data['catatan_konfigurasi'] ?? '';
        if ($request->filled('log_perubahan')) {
            $waktu = now()->format('d/m/Y H:i');
            $catatanLama = trim($catatanLama . "\n\n[{$waktu}] Perubahan: " . $request->log_perubahan);
        }
        $data['catatan_konfigurasi'] = $catatanLama;
        unset($data['log_perubahan']);

        $perangkat->update($data);
        $this->sinkronkanStatusLink($perangkat->fresh());

        return redirect()->route('perangkat.index')->with('success', 'Data perangkat dan riwayat perubahan konfigurasi berhasil diperbarui.');
    }

    public function destroy(PerangkatJaringan $perangkat)
    {
        $perangkat->delete();
        return redirect()->route('perangkat.index')->with('success', 'Perangkat berhasil dihapus dari inventaris.');
    }

    private function sinkronkanStatusLink(PerangkatJaringan $perangkat): void
    {
        if ($perangkat->status_konektivitas === 'Offline') {
            $this->sinkronkanTopologiCascading((int) $perangkat->id, false);
        } elseif ($perangkat->status_konektivitas === 'Online') {
            $this->sinkronkanTopologiCascading((int) $perangkat->id, true);
        }
    }

    private function sinkronkanTopologiCascading(int $perangkatId, bool $isAktif): void
    {
        Topologi::where('perangkat_tujuan_id', $perangkatId)->update([
            'status_link' => $isAktif ? 'Up' : 'Down',
        ]);

        if (!$isAktif) {
            $jalurAnak = Topologi::where('perangkat_asal_id', $perangkatId)->get();

            foreach ($jalurAnak as $jalur) {
                $jalur->update(['status_link' => 'Down']);

                if ($jalur->perangkat_tujuan_id) {
                    $this->sinkronkanTopologiCascading((int) $jalur->perangkat_tujuan_id, false);
                }
            }
        } else {
            $jalurAnak = Topologi::with('perangkatTujuan')
                ->where('perangkat_asal_id', $perangkatId)
                ->get();

            foreach ($jalurAnak as $jalur) {
                $tujuanOffline = optional($jalur->perangkatTujuan)->status_konektivitas === 'Offline';
                if (!$tujuanOffline) {
                    $jalur->update(['status_link' => 'Up']);

                    if ($jalur->perangkat_tujuan_id) {
                        $this->sinkronkanTopologiCascading((int) $jalur->perangkat_tujuan_id, true);
                    }
                }
            }
        }
    }
}
