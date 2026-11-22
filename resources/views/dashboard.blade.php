@extends('layouts.app')

@section('title', 'Dashboard - JLab')
@section('header_title', 'Dashboard Ringkasan Infrastruktur Jaringan')

@section('content')
    <!-- Notifikasi Peringatan Konflik IP atau Perangkat Offline -->
@php
    $masalahList = [];

    if ($perangkatOffline > 0) {
        $masalahList[] = "<strong>{$perangkatOffline}</strong> perangkat Offline";
    }

    if ($gangguanFungsi > 0) {
        $masalahList[] = "<strong>{$gangguanFungsi}</strong> gangguan layanan/fungsi";
    }

    if ($ipKonflik > 0) {
        $masalahList[] = "<strong>{$ipKonflik}</strong> konflik IP address";
    }
@endphp

@if (count($masalahList) > 0)
    <div class="alert alert-danger d-flex align-items-center mb-4" role="alert">
        <i class="bi bi-bell-fill fs-5 me-3"></i>
        <div>
            <strong>Peringatan Sistem Jaringan:</strong>
            Terdapat {!! implode(', ', $masalahList) !!} yang memerlukan perhatian.
        </div>
    </div>
@endif

    <!-- Kartu Statistik -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small fw-semibold">Total Perangkat</span>
                        <i class="bi bi-hdd-rack text-primary fs-5"></i>
                    </div>
                    <h3 class="fw-bold mb-1">{{ $totalPerangkat }}</h3>
                    <small class="text-success">{{ $perangkatOnline }} Online</small> &bull;
                    <small class="text-danger">{{ $perangkatOffline }} Offline</small>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small fw-semibold">Status Fungsional</span>
                        <i class="bi bi-cpu text-warning fs-5"></i>
                    </div>
                    <h3 class="fw-bold mb-1">{{ $gangguanFungsi }}</h3>
                    <small class="text-muted">Perangkat mengalami degradasi/maintenance</small>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small fw-semibold">Alokasi Alamat IP</span>
                        <i class="bi bi-ethernet text-info fs-5"></i>
                    </div>
                    <h3 class="fw-bold mb-1">{{ $ipTerpakai }}</h3>
                    <small class="text-danger fw-semibold">{{ $ipKonflik }} IP Konflik terdeteksi</small>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small fw-semibold">Insiden Aktif</span>
                        <i class="bi bi-exclamation-octagon text-danger fs-5"></i>
                    </div>
                    <h3 class="fw-bold mb-1">{{ $insidenAktif->count() }}</h3>
                    <small class="text-muted">Tiket gangguan belum selesai</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Insiden Aktif & Riwayat Pemeriksaan Terakhir -->
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0"><i class="bi bi-exclamation-triangle text-danger me-1"></i> Insiden Jaringan Aktif</h6>
                    <a href="{{ route('insiden.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 small">
                            <thead class="table-light">
                                <tr>
                                    <th>Tiket</th>
                                    <th>Perangkat</th>
                                    <th>Gangguan</th>
                                    <th>Level</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($insidenAktif as $item)
                                    <tr>
                                        <td class="fw-semibold">{{ $item->kode_tiket }}</td>
                                        <td>{{ $item->perangkat->nama_perangkat ?? '-' }}</td>
                                        <td>{{ $item->judul_gangguan }}</td>
                                        <td>
                                            <span class="badge bg-{{ $item->tingkat_keparahan == 'Critical' || $item->tingkat_keparahan == 'High' ? 'danger' : 'warning text-dark' }}">
                                                {{ $item->tingkat_keparahan }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">Tidak ada insiden aktif saat ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0"><i class="bi bi-activity text-primary me-1"></i> Pemeriksaan Konektivitas Terakhir</h6>
                    <a href="{{ route('monitoring.index') }}" class="btn btn-sm btn-outline-primary">Cek Ping</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 small">
                            <thead class="table-light">
                                <tr>
                                    <th>Perangkat</th>
                                    <th>IP</th>
                                    <th>Status</th>
                                    <th>Waktu</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($pemeriksaanTerakhir as $cek)
                                    <tr>
                                        <td class="fw-semibold">{{ $cek->perangkat->nama_perangkat ?? '-' }}</td>
                                        <td><code>{{ $cek->ip_diperiksa }}</code></td>
                                        <td>
                                            <span class="badge bg-{{ $cek->status_hasil == 'Reachable' ? 'success' : 'danger' }}">
                                                {{ $cek->status_hasil }}
                                            </span>
                                        </td>
                                        <td class="text-muted">{{ \Carbon\Carbon::parse($cek->waktu_periksa)->format('H:i d/m') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">Belum ada riwayat pemeriksaan ping.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection