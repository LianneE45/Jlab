@extends('layouts.app')

@section('title', 'Inventaris Perangkat - JLab')
@section('header_title', 'Inventaris Perangkat & Konfigurasi Jaringan')

@section('content')
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0 small">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Filter & Tombol Tambah -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-2 align-items-center justify-content-between">
                <div class="col-md-8">
                    <form method="GET" action="{{ route('perangkat.index') }}" class="row g-2">
                        <div class="col-md-5">
                            <input type="text" name="cari" class="form-control form-control-sm" placeholder="Cari kode, nama, atau lokasi..." value="{{ request('cari') }}">
                        </div>
                        <div class="col-md-4">
                            <select name="jenis" class="form-select form-select-sm">
                                <option value="">-- Semua Jenis Perangkat --</option>
                                @foreach (['Router', 'Switch', 'Access Point', 'Server', 'PC', 'Kabel/Panel'] as $j)
                                    <option value="{{ $j }}" {{ request('jenis') == $j ? 'selected' : '' }}>{{ $j }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 d-flex gap-1">
                            <button type="submit" class="btn btn-sm btn-secondary w-100">Filter</button>
                            <a href="{{ route('perangkat.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                        </div>
                    </form>
                </div>
                <div class="col-md-4 text-md-end">
                    <button type="button" class="btn btn-primary btn-sm fw-semibold" data-bs-toggle="modal" data-bs-target="#modalTambahPerangkat">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Perangkat
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Daftar Perangkat -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Nama & Merek</th>
                            <th>Jenis</th>
                            <th>Lokasi</th>
                            <th>IP Terpasang</th>
                            <th>Konektivitas</th>
                            <th>Status Fungsi</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($perangkat as $item)
                            <tr>
                                <td class="fw-bold text-primary">{{ $item->kode_perangkat }}</td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $item->nama_perangkat }}</div>
                                    <div class="text-muted" style="font-size: 12px;">{{ $item->merek_model }}</div>
                                </td>
                                <td><span class="badge bg-light text-dark border">{{ $item->jenis_perangkat }}</span></td>
                                <td>{{ $item->lokasi }}</td>
                                <td>
                                    @forelse ($item->alamatIp as $ip)
                                        <code class="d-block">{{ $ip->ip_address }}</code>
                                    @empty
                                        <span class="text-muted">-</span>
                                    @endforelse
                                </td>
                                <td>
                                    @if ($item->status_konektivitas == 'Online')
                                        <span class="badge bg-success">Online</span>
                                    @elseif ($item->status_konektivitas == 'Offline')
                                        <span class="badge bg-danger">Offline</span>
                                    @else
                                        <span class="badge bg-secondary">Unknown</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($item->status_fungsi == 'Normal')
                                        <span class="badge bg-primary bg-opacity-10 text-primary border border-primary">Normal</span>
                                    @elseif ($item->status_fungsi == 'Gangguan Layanan')
                                        <span class="badge bg-danger bg-opacity-10 text-danger border border-danger">Gangguan Layanan</span>
                                    @else
                                        <span class="badge bg-warning bg-opacity-10 text-dark border border-warning">Maintenance</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <button type="button" class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#modalConfig{{ $item->id }}" title="Lihat Konfigurasi">
                                        <i class="bi bi-file-text"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $item->id }}" title="Edit & Catat Perubahan">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form action="{{ route('perangkat.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus perangkat {{ $item->nama_perangkat }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">Belum ada data perangkat jaringan. Klik <strong>Tambah Perangkat</strong> untuk memulai.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Detail Konfigurasi & Edit Perangkat (Di luar tabel) -->
    @foreach ($perangkat as $item)
        <div class="modal fade" id="modalConfig{{ $item->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h6 class="modal-title fw-bold">Konfigurasi & Riwayat: {{ $item->nama_perangkat }}</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <pre class="bg-light p-3 border rounded small mb-0" style="white-space: pre-wrap;">{{ $item->catatan_konfigurasi ?: 'Belum ada catatan konfigurasi.' }}</pre>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modalEdit{{ $item->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <form method="POST" action="{{ route('perangkat.update', $item->id) }}" class="modal-content">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h6 class="modal-title fw-bold">Edit Perangkat & Catat Perubahan Konfigurasi</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Kode Perangkat</label>
                                <input type="text" name="kode_perangkat" class="form-control form-control-sm" value="{{ $item->kode_perangkat }}" required>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label small fw-semibold">Nama Perangkat</label>
                                <input type="text" name="nama_perangkat" class="form-control form-control-sm" value="{{ $item->nama_perangkat }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Jenis Perangkat</label>
                                <select name="jenis_perangkat" class="form-select form-select-sm" required>
                                    @foreach (['Router', 'Switch', 'Access Point', 'Server', 'PC', 'Kabel/Panel'] as $j)
                                        <option value="{{ $j }}" {{ $item->jenis_perangkat == $j ? 'selected' : '' }}>{{ $j }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Merek / Model</label>
                                <input type="text" name="merek_model" class="form-control form-control-sm" value="{{ $item->merek_model }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Lokasi</label>
                                <input type="text" name="lokasi" class="form-control form-control-sm" value="{{ $item->lokasi }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Status Konektivitas</label>
                                <select name="status_konektivitas" class="form-select form-select-sm">
                                    @foreach (['Online', 'Offline', 'Unknown'] as $sk)
                                        <option value="{{ $sk }}" {{ $item->status_konektivitas == $sk ? 'selected' : '' }}>{{ $sk }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Status Fungsional</label>
                                <select name="status_fungsi" class="form-select form-select-sm">
                                    @foreach (['Normal', 'Gangguan Layanan', 'Maintenance'] as $sf)
                                        <option value="{{ $sf }}" {{ $item->status_fungsi == $sf ? 'selected' : '' }}>{{ $sf }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-semibold">Catatan Konfigurasi Saat Ini</label>
                                <textarea name="catatan_konfigurasi" rows="3" class="form-control form-control-sm">{{ $item->catatan_konfigurasi }}</textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-semibold text-primary">Tambah Log Perubahan Baru (Opsional)</label>
                                <input type="text" name="log_perubahan" class="form-control form-control-sm" placeholder="Contoh: Ubah gateway ke 10.10.0.1 atau tambah VLAN 20">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-sm btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach

    <!-- Modal Tambah Perangkat -->
    <div class="modal fade" id="modalTambahPerangkat" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <form method="POST" action="{{ route('perangkat.store') }}" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h6 class="modal-title fw-bold">Tambah Perangkat Jaringan Baru</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Kode Perangkat</label>
                            <input type="text" name="kode_perangkat" class="form-control form-control-sm" placeholder="Misal: PC-JAR-02" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label small fw-semibold">Nama Perangkat</label>
                            <input type="text" name="nama_perangkat" class="form-control form-control-sm" placeholder="Misal: PC Praktikum Jaringan 02" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Jenis Perangkat</label>
                            <select name="jenis_perangkat" class="form-select form-select-sm" required>
                                <option value="Router">Router</option>
                                <option value="Switch">Switch</option>
                                <option value="Access Point">Access Point</option>
                                <option value="Server">Server</option>
                                <option value="PC">PC</option>
                                <option value="Kabel/Panel">Kabel/Panel</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Merek / Model</label>
                            <input type="text" name="merek_model" class="form-control form-control-sm" placeholder="Misal: ASUS ExpertCenter" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Lokasi</label>
                            <input type="text" name="lokasi" class="form-control form-control-sm" placeholder="Misal: Laboratorium Jaringan" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Status Konektivitas</label>
                            <select name="status_konektivitas" class="form-select form-select-sm">
                                <option value="Online">Online</option>
                                <option value="Offline">Offline</option>
                                <option value="Unknown" selected>Unknown</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Status Fungsional</label>
                            <select name="status_fungsi" class="form-select form-select-sm">
                                <option value="Normal" selected>Normal</option>
                                <option value="Gangguan Layanan">Gangguan Layanan</option>
                                <option value="Maintenance">Maintenance</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Catatan Konfigurasi Awal</label>
                            <textarea name="catatan_konfigurasi" rows="3" class="form-control form-control-sm" placeholder="Catat detail konfigurasi awal..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-primary">Simpan Perangkat</button>
                </div>
            </form>
        </div>
    </div>
@endsection