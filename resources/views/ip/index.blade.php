@extends('layouts.app')

@section('title', 'Manajemen Alamat IP - JLab')
@section('header_title', 'Manajemen Alamat IP & Deteksi Konflik')

@section('content')
    @if ($errors->any())
        <div class="alert alert-danger small">
            <ul class="mb-0">@foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach</ul>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-3">
        <p class="text-muted small mb-0">Sistem secara otomatis mendeteksi apabila terdapat IP address ganda (Konflik) pada jaringan laboratorium.</p>
        <button type="button" class="btn btn-primary btn-sm fw-semibold" data-bs-toggle="modal" data-bs-target="#modalTambahIp">
            <i class="bi bi-plus-lg me-1"></i> Tambah Alokasi IP
        </button>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>Alamat IP</th>
                            <th>Subnet Mask</th>
                            <th>VLAN / Segmen</th>
                            <th>Perangkat Terhubung</th>
                            <th>MAC Address</th>
                            <th>Status IP</th>
                            <th>Keterangan</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($daftarIp as $ip)
                            <tr class="{{ $ip->status_ip == 'Konflik' ? 'table-danger' : '' }}">
                                <td><code class="fw-bold fs-6">{{ $ip->ip_address }}</code></td>
                                <td>{{ $ip->subnet_mask }}</td>
                                <td>{{ $ip->vlan_segmen ?: '-' }}</td>
                                <td>
                                    @if ($ip->perangkat)
                                        <span class="fw-semibold">{{ $ip->perangkat->nama_perangkat }}</span>
                                        <small class="text-muted d-block">{{ $ip->perangkat->kode_perangkat }}</small>
                                    @else
                                        <span class="text-muted fst-italic">Belum ditetapkan</span>
                                    @endif
                                </td>
                                <td><code>{{ $ip->mac_address ?: '-' }}</code></td>
                                <td>
                                    @if ($ip->status_ip == 'Terpakai')
                                        <span class="badge bg-primary">Terpakai</span>
                                    @elseif ($ip->status_ip == 'Tersedia')
                                        <span class="badge bg-success">Tersedia</span>
                                    @else
                                        <span class="badge bg-danger"><i class="bi bi-exclamation-triangle me-1"></i> Konflik IP!</span>
                                    @endif
                                </td>
                                <td>{{ $ip->keterangan ?: '-' }}</td>
                                <td class="text-end">
                                    <button type="button" class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#modalEditIp{{ $ip->id }}" title="Edit IP">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form action="{{ route('ip.destroy', $ip->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus entri IP {{ $ip->ip_address }} ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus IP">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">Belum ada data alokasi alamat IP.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Edit IP (Diletakkan di luar tabel agar tombol Edit selalu berfungsi) -->
    @foreach ($daftarIp as $ip)
        <div class="modal fade" id="modalEditIp{{ $ip->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <form method="POST" action="{{ route('ip.update', $ip->id) }}" class="modal-content">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h6 class="modal-title fw-bold">Edit Alamat IP: {{ $ip->ip_address }}</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body row g-3">
                        <div class="col-md-7">
                            <label class="form-label small fw-semibold">IP Address</label>
                            <input type="text" name="ip_address" class="form-control form-control-sm" value="{{ $ip->ip_address }}" required>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label small fw-semibold">Subnet Mask</label>
                            <input type="text" name="subnet_mask" class="form-control form-control-sm" value="{{ $ip->subnet_mask }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Perangkat</label>
                            <select name="perangkat_id" class="form-select form-select-sm">
                                <option value="">-- Tidak terikat perangkat (Pool Tersedia) --</option>
                                @foreach ($perangkat as $p)
                                    <option value="{{ $p->id }}" {{ $ip->perangkat_id == $p->id ? 'selected' : '' }}>{{ $p->kode_perangkat }} - {{ $p->nama_perangkat }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">VLAN / Segmen</label>
                            <input type="text" name="vlan_segmen" class="form-control form-control-sm" value="{{ $ip->vlan_segmen }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">MAC Address</label>
                            <input type="text" name="mac_address" class="form-control form-control-sm" value="{{ $ip->mac_address }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Status IP</label>
                            <select name="status_ip" class="form-select form-select-sm">
                                @foreach (['Terpakai', 'Tersedia', 'Konflik'] as $st)
                                    <option value="{{ $st }}" {{ $ip->status_ip == $st ? 'selected' : '' }}>{{ $st }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Keterangan</label>
                            <input type="text" name="keterangan" class="form-control form-control-sm" value="{{ $ip->keterangan }}">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-sm btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach

    <!-- Modal Tambah IP -->
    <div class="modal fade" id="modalTambahIp" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form method="POST" action="{{ route('ip.store') }}" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h6 class="modal-title fw-bold">Tambah Alokasi Alamat IP</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body row g-3">
                    <div class="col-md-7">
                        <label class="form-label small fw-semibold">Alamat IPv4</label>
                        <input type="text" name="ip_address" class="form-control form-control-sm" placeholder="Contoh: 10.10.30.22" required>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label small fw-semibold">Subnet Mask</label>
                        <input type="text" name="subnet_mask" class="form-control form-control-sm" value="255.255.255.0" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Tetapkan ke Perangkat</label>
                        <select name="perangkat_id" class="form-select form-select-sm">
                            <option value="">-- Kosongkan jika IP cadangan/tersedia --</option>
                            @foreach ($perangkat as $p)
                                <option value="{{ $p->id }}">{{ $p->kode_perangkat }} - {{ $p->nama_perangkat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">VLAN / Segmen</label>
                        <input type="text" name="vlan_segmen" class="form-control form-control-sm" placeholder="Misal: VLAN 30 - Lab Jar">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">MAC Address</label>
                        <input type="text" name="mac_address" class="form-control form-control-sm" placeholder="AA:BB:CC:DD:EE:FF">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Status IP</label>
                        <select name="status_ip" class="form-select form-select-sm">
                            <option value="Terpakai">Terpakai</option>
                            <option value="Tersedia">Tersedia</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Keterangan</label>
                        <input type="text" name="keterangan" class="form-control form-control-sm" placeholder="Gateway / Static IP">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-primary">Simpan Alamat IP</button>
                </div>
            </form>
        </div>
    </div>
@endsection