@extends('layouts.app')

@section('title', 'Monitoring & Ping - JLab')
@section('header_title', 'Monitoring Konektivitas & Pengujian Perangkat')

@section('content')
    @if ($errors->any())
        <div class="alert alert-danger small">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="alert alert-info small border-0 shadow-sm mb-4">
        <i class="bi bi-info-circle-fill me-1"></i>
        <strong>Catatan Penting:</strong> Status <em>Reachable / Online</em> berdasarkan pemeriksaan konektivitas (Ping ICMP) hanya membuktikan jalur jaringan terhubung, namun tidak selalu menjamin seluruh layanan perangkat bekerja normal. Periksa juga kolom <strong>Status Fungsi</strong> pada Inventaris Perangkat.
    </div>

    <div class="row g-4">
        <!-- Form Uji Konektivitas -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0"><i class="bi bi-terminal me-2 text-primary"></i>Uji Konektivitas (Ping / Simulasi)</h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('monitoring.ping') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Pilih Perangkat Jaringan</label>
                            <select name="perangkat_id" id="selectPerangkat" class="form-select form-select-sm" required>
                                <option value="">-- Pilih Perangkat --</option>
                                @foreach ($perangkat as $p)
                                    @php
                                        $ipUtama = $p->alamatIp->first()->ip_address ?? '';
                                    @endphp
                                    <option value="{{ $p->id }}" data-ip="{{ $ipUtama }}">
                                        {{ $p->kode_perangkat }} - {{ $p->nama_perangkat }} {{ $ipUtama ? "($ipUtama)" : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Target Alamat IP</label>
                            <input type="text" name="ip_target" id="inputIpTarget" class="form-control form-control-sm" placeholder="Misal: 10.10.30.22 atau 127.0.0.1" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-semibold">Metode Pemeriksaan / Skenario Uji</label>
                            <select name="metode" class="form-select form-select-sm" required>
                                <option value="ping_os">Ping Real-Time (ICMP Sistem Operasi)</option>
                                <option value="simulasi_online">Uji Status: Perangkat Aktif (Reachable)</option>
                                <option value="simulasi_offline">Uji Status: Perangkat Putus (Unreachable)</option>
                                <option value="simulasi_loss">Uji Status: Koneksi Lambat (Packet Loss)</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary btn-sm w-100 fw-semibold">
                            <i class="bi bi-play-circle me-1"></i> Jalankan Pemeriksaan Sekarang
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Tabel Log Riwayat -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0"><i class="bi bi-clock-history me-2 text-primary"></i>Log Riwayat Pemeriksaan Konektivitas</h6>
                    @if ($riwayat->count() > 0)
                        <form action="{{ route('monitoring.riwayat.clear') }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus seluruh log riwayat pemeriksaan?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-trash3 me-1"></i> Bersihkan Log
                            </button>
                        </form>
                    @endif
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 small">
                            <thead class="table-light">
                                <tr>
                                    <th>Waktu</th>
                                    <th>Perangkat</th>
                                    <th>IP Target</th>
                                    <th>Hasil</th>
                                    <th>Respon</th>
                                    <th>Catatan</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($riwayat as $log)
                                    <tr>
                                        <td class="text-muted" style="font-size: 12px;">
                                            {{ \Carbon\Carbon::parse($log->waktu_periksa)->format('d/m H:i:s') }}
                                        </td>
                                        <td class="fw-semibold">{{ $log->perangkat->nama_perangkat ?? '-' }}</td>
                                        <td><code>{{ $log->ip_diperiksa }}</code></td>
                                        <td>
                                            @if ($log->status_hasil == 'Reachable')
                                                <span class="badge bg-success">Reachable</span>
                                            @elseif ($log->status_hasil == 'Packet Loss')
                                                <span class="badge bg-warning text-dark">Packet Loss</span>
                                            @else
                                                <span class="badge bg-danger">Unreachable</span>
                                            @endif
                                        </td>
                                        <td>{{ $log->waktu_respon_ms ? $log->waktu_respon_ms . ' ms' : '-' }}</td>
                                        <td class="text-muted">{{ $log->catatan_pemeriksaan }}</td>
                                        <td class="text-end">
                                            <form action="{{ route('monitoring.riwayat.destroy', $log->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus baris log ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus baris">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">Belum ada riwayat pemeriksaan konektivitas.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('selectPerangkat').addEventListener('change', function () {
            const selected = this.options[this.selectedIndex];
            const ip = selected.getAttribute('data-ip') || '';
            document.getElementById('inputIpTarget').value = ip;
        });
    </script>
@endsection