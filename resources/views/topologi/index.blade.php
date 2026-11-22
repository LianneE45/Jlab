@extends('layouts.app')

@section('title', 'Topologi & Koneksi - JLab')
@section('header_title', 'Pemetaan Topologi & Koneksi Antarperangkat')

@section('content')
    @if ($errors->any())
        <div class="alert alert-danger small">
            <ul class="mb-0">@foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach</ul>
        </div>
    @endif

    <!-- Visualisasi Diagram Topologi -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h6 class="fw-bold mb-0"><i class="bi bi-diagram-3 text-primary me-1"></i> Diagram Visual Topologi Jaringan</h6>
            <button class="btn btn-primary btn-sm fw-semibold" data-bs-toggle="modal" data-bs-target="#modalTambahLink">
                <i class="bi bi-plus-lg me-1"></i> Tambah Jalur Koneksi
            </button>
        </div>
        <div class="card-body">
            <div id="network-diagram" style="height: 460px; border: 1px solid #e2e8f0; border-radius: 8px; background-color: #ffffff;"></div>
            <div class="d-flex gap-3 mt-2 small text-muted">
                <span><span class="badge bg-success">&nbsp;</span> Link Up (Aktif)</span>
                <span><span class="badge bg-danger">&nbsp;</span> Link Down (Putus)</span>
                <span>* Klik dan geser node perangkat untuk mengatur tata letak diagram.</span>
            </div>
        </div>
    </div>

    <!-- Tabel Daftar Koneksi & Segmentasi -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">Tabel Dokumentasi Jalur Koneksi & Segmentasi</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>Segmen / VLAN</th>
                            <th>Perangkat Asal (Port)</th>
                            <th>Media & Bandwidth</th>
                            <th>Perangkat Tujuan (Port)</th>
                            <th>Status Link</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($daftarTopologi as $t)
                            <tr>
                                <td class="fw-semibold text-primary">{{ $t->nama_segmen }}</td>
                                <td>
                                    <strong>{{ $t->perangkatAsal->nama_perangkat }}</strong>
                                    <span class="badge bg-light text-dark border ms-1">{{ $t->port_asal }}</span>
                                </td>
                                <td>
                                    <span>{{ $t->media_koneksi }}</span>
                                    @if ($t->bandwidth)
                                        <small class="text-muted d-block">{{ $t->bandwidth }}</small>
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ $t->perangkatTujuan->nama_perangkat }}</strong>
                                    <span class="badge bg-light text-dark border ms-1">{{ $t->port_tujuan }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $t->status_link == 'Up' ? 'success' : 'danger' }}">
                                        {{ $t->status_link }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <form action="{{ route('topologi.toggle', $t->id) }}" method="POST" class="d-inline">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-outline-secondary" title="Ubah Status Up/Down">
                                            <i class="bi bi-arrow-repeat"></i> Toggle Link
                                        </button>
                                    </form>
                                    <form action="{{ route('topologi.destroy', $t->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus jalur koneksi ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Belum ada data hubungan topologi antarperangkat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Link Topologi -->
    <div class="modal fade" id="modalTambahLink" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <form method="POST" action="{{ route('topologi.store') }}" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h6 class="modal-title fw-bold">Tambah Jalur Koneksi Topologi</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body row g-3">
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Nama Segmen Jaringan</label>
                        <input type="text" name="nama_segmen" class="form-control form-control-sm" placeholder="Contoh: Backbone Ruangan IT 2 / Segmen Praktikum" required>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label small fw-semibold">Perangkat Asal</label>
                        <select name="perangkat_asal_id" class="form-select form-select-sm" required>
                            @foreach ($perangkat as $p)
                                <option value="{{ $p->id }}">[{{ $p->jenis_perangkat }}] {{ $p->nama_perangkat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Port Asal</label>
                        <input type="text" name="port_asal" class="form-control form-control-sm" placeholder="Misal: ether1 / Gi0/1" required>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label small fw-semibold">Perangkat Tujuan</label>
                        <select name="perangkat_tujuan_id" class="form-select form-select-sm" required>
                            @foreach ($perangkat as $p)
                                <option value="{{ $p->id }}">[{{ $p->jenis_perangkat }}] {{ $p->nama_perangkat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Port Tujuan</label>
                        <input type="text" name="port_tujuan" class="form-control form-control-sm" placeholder="Misal: port 24 / Fa0/1" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Media Koneksi</label>
                        <select name="media_koneksi" class="form-select form-select-sm" required>
                            <option value="UTP Cat5e">UTP Cat5e</option>
                            <option value="UTP Cat6">UTP Cat6</option>
                            <option value="Fiber Optic">Fiber Optic</option>
                            <option value="Wireless">Wireless</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Bandwidth</label>
                        <input type="text" name="bandwidth" class="form-control form-control-sm" placeholder="Misal: 1 Gbps / 100 Mbps">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Status Link</label>
                        <select name="status_link" class="form-select form-select-sm">
                            <option value="Up">Up</option>
                            <option value="Down">Down</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-primary">Simpan Koneksi</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Wadah Data JSON untuk Diagram Topologi -->
    <div id="topologi-data"
         data-nodes='@json($perangkat)'
         data-edges='@json($daftarTopologi)'>
    </div>

    <!-- Script Visualisasi Diagram Topologi (Vis-Network CDN) -->
    <script src="https://unpkg.com/vis-network/standalone/umd/vis-network.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const dataEl = document.getElementById('topologi-data');
            const perangkatList = JSON.parse(dataEl.dataset.nodes || '[]');
            const topologiList = JSON.parse(dataEl.dataset.edges || '[]');

            const nodes = new vis.DataSet(
                perangkatList.map(function (p) {
                    const isOffline = p.status_konektivitas === 'Offline';
                    return {
                        id: p.id,
                        label: p.nama_perangkat + '\n[' + p.jenis_perangkat + ']',
                        shape: 'box',
                        margin: 12,
                        borderWidth: 2,
                        color: {
                            background: isOffline ? '#fee2e2' : '#eff6ff',
                            border: isOffline ? '#dc2626' : '#2563eb',
                            highlight: { background: '#dbeafe', border: '#1d4ed8' }
                        },
                        font: { color: '#1e293b', size: 13, face: 'Segoe UI, sans-serif' }
                    };
                })
            );

            const edges = new vis.DataSet(
                topologiList.map(function (t) {
                    const isUp = t.status_link === 'Up';
                    return {
                        from: t.perangkat_asal_id,
                        to: t.perangkat_tujuan_id,
                        label: t.port_asal + ' ↔ ' + t.port_tujuan + '\n(' + t.media_koneksi + ')',
                        arrows: 'to',
                        color: { color: isUp ? '#16a34a' : '#dc2626' },
                        dashes: t.media_koneksi === 'Wireless',
                        width: 2.2,
                        font: {
                            size: 11,
                            color: '#334155',
                            background: '#ffffff',
                            strokeWidth: 0
                        }
                    };
                })
            );

            const container = document.getElementById('network-diagram');
            new vis.Network(container, { nodes: nodes, edges: edges }, {
                layout: {
                    hierarchical: {
                        enabled: true,
                        direction: 'UD',
                        sortMethod: 'directed',
                        levelSeparation: 140,
                        nodeSpacing: 220,
                        treeSpacing: 240
                    }
                },
                physics: { enabled: false },
                interaction: { hover: true, dragNodes: true, zoomView: true }
            });
        });
    </script>
@endsection