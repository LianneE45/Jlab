<?php

namespace App\Http\Controllers;

use App\Models\PerangkatJaringan;
use App\Models\RiwayatPemeriksaan;
use App\Models\Topologi;
use Illuminate\Http\Request;

class MonitoringController extends Controller
{
    public function index()
    {
        $perangkat = PerangkatJaringan::with('alamatIp')->orderBy('nama_perangkat')->get();
        $riwayat = RiwayatPemeriksaan::with('perangkat')->latest('waktu_periksa')->take(25)->get();

        return view('monitoring.index', compact('perangkat', 'riwayat'));
    }

    public function ping(Request $request)
    {
        $validated = $request->validate([
            'perangkat_id' => 'required|exists:perangkat_jaringan,id',
            'ip_target' => 'required|ip',
            'metode' => 'required|in:ping_os,simulasi_online,simulasi_offline,simulasi_loss',
        ]);

        $statusHasil = 'Unreachable';
        $waktuRespon = null;
        $catatan = '';

        if ($validated['metode'] === 'ping_os') {
            $ip = escapeshellarg($validated['ip_target']);
            $isWindows = strtoupper(substr(PHP_OS, 0, 3)) === 'WIN';
            $command = $isWindows ? "ping -n 1 -w 1000 $ip" : "ping -c 1 -W 1 $ip";

            $start = microtime(true);
            exec($command, $output, $returnCode);
            $elapsed = (int) round((microtime(true) - $start) * 1000);

            if ($returnCode === 0) {
                $statusHasil = 'Reachable';
                $waktuRespon = max(1, $elapsed);
                $catatan = "Ping ICMP berhasil merespons dalam {$waktuRespon} ms.";
            } else {
                $statusHasil = 'Unreachable';
                $catatan = 'Request timed out / host tidak merespons paket ICMP.';
            }
        } elseif ($validated['metode'] === 'simulasi_online') {
            $statusHasil = 'Reachable';
            $waktuRespon = rand(2, 15);
            $catatan = 'Uji status konektivitas: Perangkat aktif & merespons normal.';
        } elseif ($validated['metode'] === 'simulasi_offline') {
            $statusHasil = 'Unreachable';
            $catatan = 'Uji status konektivitas: Perangkat terputus / tidak dapat dijangkau.';
        } else {
            $statusHasil = 'Packet Loss';
            $waktuRespon = rand(180, 450);
            $catatan = 'Uji status konektivitas: Terdeteksi latensi tinggi & packet loss.';
        }

        RiwayatPemeriksaan::create([
            'perangkat_id' => $validated['perangkat_id'],
            'ip_diperiksa' => $validated['ip_target'],
            'status_hasil' => $statusHasil,
            'waktu_respon_ms' => $waktuRespon,
            'catatan_pemeriksaan' => $catatan,
            'waktu_periksa' => now(),
        ]);

        $perangkat = PerangkatJaringan::find($validated['perangkat_id']);
        if ($perangkat) {
            $isReachable = in_array($statusHasil, ['Reachable', 'Packet Loss']);

            $perangkat->update([
                'status_konektivitas' => $isReachable ? 'Online' : 'Offline',
            ]);

            $this->sinkronkanTopologiCascading((int) $perangkat->id, $isReachable);
        }

        return back()->with('success', "Pemeriksaan selesai: {$validated['ip_target']} berstatus {$statusHasil} (status perangkat & jalur topologi diperbarui).");
    }

    public function destroyRiwayat(RiwayatPemeriksaan $riwayat)
    {
        $riwayat->delete();

        return back()->with('success', 'Satu baris log riwayat pemeriksaan berhasil dihapus.');
    }

    public function bersihkanRiwayat()
    {
        RiwayatPemeriksaan::query()->delete();

        return back()->with('success', 'Seluruh log riwayat pemeriksaan berhasil dibersihkan.');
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
