@extends('layouts.app')

@section('title', 'Laporan Insiden Jaringan - JLab')
@section('header_title', 'Pusat Pencatatan Insiden & Pemulihan Gangguan')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <p class="text-muted small mb-0">Catat gangguan perangkat, tingkat keparahan, serta langkah pemulihan jaringan laboratorium.</p>
        <button class="btn btn-danger btn-sm fw-semibold" data-bs-toggle="modal" data-bs-target="#modalLaporInsiden">
            <i class="bi bi-plus-circle me-1"></i> Laporkan Gangguan Baru
        </button>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>Kode Tiket</th>
                            <th>Waktu Kejadian</th>
                            <th>Perangkat Terdampak</th>
                            <th>Judul & Deskripsi Gangguan</th>
                            <th>Keparahan</th>
                            <th>Status</th>
                            <th>Tindakan Pemulihan</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($insiden as $item)
                            <tr>
                                <td class="fw-bold text-danger">{{ $item->kode_tiket }}</td>
                                <td>{{ \Carbon\Carbon::parse($item->waktu_kejadian)->format('d/m/Y H:i') }}</td>
                                <td class="fw-semibold">{{ $item->perangkat->nama_perangkat ?? '-' }}</td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $item->judul_gangguan }}</div>
                                    <div class="text-muted" style="font-size: 12px;">{{ $item->deskripsi_gangguan }}</div>
                                </td>
                                <td>
                                    <span class="badge bg-{{ in_array($item->tingkat_keparahan, ['Critical', 'High']) ? 'danger' : ($item->tingkat_keparahan == 'Medium' ? 'warning text-dark' : 'secondary') }}">
                                        {{ $item->tingkat_keparahan }}
                                    </span>
                                </td>
                                <td>
                                    @if ($item->status_insiden == 'Resolved')
                                        <span class="badge bg-success">Resolved</span>
                                    @elseif ($item->status_insiden == 'In Progress')
                                        <span class="badge bg-primary">In Progress</span>
                                    @else
                                        <span class="badge bg-danger">Open</span>
                                    @endif
                                </td>
                                <td>{{ $item->tindakan_pemulihan ?: '-' }}</td>
                                <td class="text-end">
                                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalUpdateInsiden{{ $item->id }}">
                                        Tindak Lanjut
                                    </button>
                                    <form action="{{ route('insiden.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus tiket insiden ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>

                            <!-- Modal Tindak Lanjut Insiden -->
                            <div class="modal fade" id="modalUpdateInsiden{{ $item->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <form method="POST" action="{{ route('insiden.update', $item->id) }}" class="modal-content">
                                        @csrf @method('PUT')
                                        <div class="modal-header">
                                            <h6 class="modal-title fw-bold">Tindak Lanjut Tiket {{ $item->kode_tiket }}</h6>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label small fw-semibold">Status Penanganan</label>
                                                <select name="status_insiden" class="form-select form-select-sm">
                                                    @foreach (['Open', 'In Progress', 'Resolved'] as $st)
                                                        <option value="{{ $st }}" {{ $item->status_insiden == $st ? 'selected' : '' }}>{{ $st }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label small fw-semibold">Tingkat Keparahan</label>
                                                <select name="tingkat_keparahan" class="form-select form-select-sm">
                                                    @foreach (['Low', 'Medium', 'High', 'Critical'] as $tk)
                                                        <option value="{{ $tk }}" {{ $item->tingkat_keparahan == $tk ? 'selected' : '' }}>{{ $tk }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label small fw-semibold">Tindakan Pemulihan / Solusi</label>
                                                <textarea name="tindakan_pemulihan" rows="3" class="form-control form-control-sm" placeholder="Jelaskan langkah perbaikan yang dilakukan...">{{ $item->tindakan_pemulihan }}</textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-sm btn-success">Simpan Pembaruan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">Belum ada laporan insiden jaringan yang tercatat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Lapor Insiden Baru -->
    <div class="modal fade" id="modalLaporInsiden" tabindex="-1">
        <div class="modal-dialog">
            <form method="POST" action="{{ route('insiden.store') }}" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h6 class="modal-title fw-bold">Buat Laporan Gangguan Jaringan</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body row g-3">
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Perangkat yang Mengalami Gangguan</label>
                        <select name="perangkat_id" class="form-select form-select-sm" required>
                            @foreach ($perangkat as $p)
                                <option value="{{ $p->id }}">{{ $p->kode_perangkat }} - {{ $p->nama_perangkat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-7">
                        <label class="form-label small fw-semibold">Judul Gangguan</label>
                        <input type="text" name="judul_gangguan" class="form-control form-control-sm" placeholder="Misal: Konflik IP pada VLAN Praktikum" required>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label small fw-semibold">Tingkat Keparahan</label>
                        <select name="tingkat_keparahan" class="form-select form-select-sm">
                            <option value="Low">Low</option>
                            <option value="Medium" selected>Medium</option>
                            <option value="High">High</option>
                            <option value="Critical">Critical</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Waktu Kejadian</label>
                        <input type="datetime-local" name="waktu_kejadian" class="form-control form-control-sm" value="{{ now()->format('Y-m-d\TH:i') }}" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Deskripsi & Gejala Gangguan</label>
                        <textarea name="deskripsi_gangguan" rows="3" class="form-control form-control-sm" placeholder="Jelaskan kronologi dan dampak gangguan..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-danger">Kirim Laporan</button>
                </div>
            </form>
        </div>
    </div>
@endsection