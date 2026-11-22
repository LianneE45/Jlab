<?php

namespace App\Http\Controllers;

use App\Models\PerangkatJaringan;
use App\Models\Topologi;
use Illuminate\Http\Request;

class TopologiController extends Controller
{
    public function index()
    {
        $daftarTopologi = Topologi::with(['perangkatAsal', 'perangkatTujuan'])->latest()->get();
        $perangkat = PerangkatJaringan::orderBy('nama_perangkat')->get();

        return view('topologi.index', compact('daftarTopologi', 'perangkat'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_segmen' => 'required|string|max:100',
            'perangkat_asal_id' => 'required|exists:perangkat_jaringan,id',
            'port_asal' => 'required|string|max:50',
            'perangkat_tujuan_id' => 'required|exists:perangkat_jaringan,id|different:perangkat_asal_id',
            'port_tujuan' => 'required|string|max:50',
            'media_koneksi' => 'required|in:UTP Cat5e,UTP Cat6,Fiber Optic,Wireless',
            'bandwidth' => 'nullable|string|max:50',
            'status_link' => 'required|in:Up,Down',
        ]);

        Topologi::create($validated);

        return back()->with('success', 'Jalur koneksi topologi berhasil ditambahkan.');
    }

    public function toggleStatus(Topologi $topologi)
    {
        $statusBaru = $topologi->status_link === 'Up' ? 'Down' : 'Up';

        // Cegah menyalakan jalur anak jika jalur induk di atasnya masih Down
        if ($statusBaru === 'Up') {
            $indukPutus = Topologi::where('perangkat_tujuan_id', $topologi->perangkat_asal_id)
                ->where('status_link', 'Down')
                ->first();

            if ($indukPutus) {
                return back()->withErrors([
                    'link' => "Tidak dapat mengaktifkan {$topologi->nama_segmen} karena jalur induk ({$indukPutus->nama_segmen}) masih berstatus Down. Aktifkan jalur induk terlebih dahulu."
                ]);
            }
        }

        // 1. Ubah status jalur yang diklik
        $topologi->update(['status_link' => $statusBaru]);

        // 2. Teruskan perubahan status secara berantai ke seluruh cabang di bawahnya
        $this->updateCabangBerantai($topologi->perangkat_tujuan_id, $statusBaru);

        return back()->with('success', "Status link {$topologi->nama_segmen} beserta seluruh cabang di bawahnya diubah menjadi {$statusBaru}.");
    }

    private function updateCabangBerantai(int $perangkatId, string $status): void
    {
        $jalurAnak = Topologi::where('perangkat_asal_id', $perangkatId)->get();

        foreach ($jalurAnak as $anak) {
            $anak->update(['status_link' => $status]);
            $this->updateCabangBerantai($anak->perangkat_tujuan_id, $status);
        }
    }

    public function destroy(Topologi $topologi)
    {
        $topologi->delete();

        return back()->with('success', 'Jalur koneksi berhasil dihapus dari topologi.');
    }
}