<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Penerima Bantuan Desa Grogol</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .card-header-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .badge-status {
            font-size: 0.8rem;
            padding: 5px 12px;
        }
        .table-hover tbody tr:hover {
            background-color: rgba(102, 126, 234, 0.05);
            cursor: pointer;
        }
        .search-box {
            border-radius: 25px;
            padding-left: 20px;
        }
        .btn-filter {
            border-radius: 25px;
        }
        .stat-card {
            border-radius: 15px;
            transition: transform 0.2s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .pagination .page-link {
            color: #667eea;
        }
        .pagination .active .page-link {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-color: #667eea;
            color: white;
        }
        .btn-action {
            border-radius: 20px;
            padding: 3px 15px;
            font-size: 0.85rem;
        }
        .toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
        }
        .avatar-placeholder {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 18px;
            flex-shrink: 0;
        }
        .dropdown-filter {
            min-width: 200px;
        }
        .btn-export {
            border-radius: 25px;
        }
    </style>
</head>
<body>
    <!-- Toast Notification -->
    <div class="toast-container">
        @if(session('success'))
            <div class="toast show" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="toast-header bg-success text-white">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    <strong class="me-auto">Sukses!</strong>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
                </div>
                <div class="toast-body">
                    {{ session('success') }}
                </div>
            </div>
        @endif
        @if(session('error'))
            <div class="toast show" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="toast-header bg-danger text-white">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <strong class="me-auto">Error!</strong>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
                </div>
                <div class="toast-body">
                    {{ session('error') }}
                </div>
            </div>
        @endif
    </div>

    <div class="container-fluid px-4 py-4">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center flex-wrap">
                            <div>
                                <h2 class="mb-0 fw-bold text-primary">
                                    <i class="bi bi-people-fill me-2"></i>Penerima Bantuan Desa Grogol
                                </h2>
                                <p class="text-muted mb-0">Kelola data warga yang menerima bantuan dari berbagai program.</p>
                            </div>
                            <div class="mt-2 mt-md-0">
                                <a href="{{ route('warga.create') }}" class="btn btn-success me-2">
                                    <i class="bi bi-person-plus me-1"></i> Tambah Warga
                                </a>
                                <a href="{{ route('riwayat.create') }}" class="btn btn-info text-white">
                                    <i class="bi bi-plus-circle me-1"></i> Tambah Bantuan
                                </a>
                                <a href="{{ route('program.index') }}" class="btn btn-primary">
                                    <i class="bi bi-gift me-1"></i> Program
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistik -->
        <div class="row mb-4">
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card stat-card shadow-sm border-0">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Total Warga</h6>
                                <h3 class="mb-0 fw-bold">{{ $wargas->total() }}</h3>
                            </div>
                            <div class="bg-primary bg-opacity-10 p-3 rounded-circle">
                                <i class="bi bi-person text-primary" style="font-size: 24px;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card stat-card shadow-sm border-0">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Sudah Diterima</h6>
                                <h3 class="mb-0 fw-bold text-success">
                                    {{ $wargas->filter(function($w) { return $w->riwayatBantuan->last()?->status == 'Sudah Diterima'; })->count() }}
                                </h3>
                            </div>
                            <div class="bg-success bg-opacity-10 p-3 rounded-circle">
                                <i class="bi bi-check-circle text-success" style="font-size: 24px;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card stat-card shadow-sm border-0">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Belum Diterima</h6>
                                <h3 class="mb-0 fw-bold text-warning">
                                    {{ $wargas->filter(function($w) { return $w->riwayatBantuan->last()?->status == 'Belum Diterima'; })->count() }}
                                </h3>
                            </div>
                            <div class="bg-warning bg-opacity-10 p-3 rounded-circle">
                                <i class="bi bi-clock text-warning" style="font-size: 24px;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card stat-card shadow-sm border-0">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Program Aktif</h6>
                                <h3 class="mb-0 fw-bold text-info">{{ $programs->count() }}</h3>
                            </div>
                            <div class="bg-info bg-opacity-10 p-3 rounded-circle">
                                <i class="bi bi-gift text-info" style="font-size: 24px;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter & Pencarian -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">
                <form method="GET" class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Cari Warga</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0">
                                <i class="bi bi-search text-muted"></i>
                            </span>
                            <input type="text" name="search" class="form-control search-box border-start-0" 
                                   placeholder="Cari berdasarkan nama atau NIK..." 
                                   value="{{ request('search') }}">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Program Bantuan</label>
                        <select name="program" class="form-select">
                            <option value="">Semua Program</option>
                            @foreach($programs as $program)
                                <option value="{{ $program->nama_program }}" 
                                    {{ request('program') == $program->nama_program ? 'selected' : '' }}>
                                    {{ $program->nama_program }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="status" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="Sudah Diterima" {{ request('status') == 'Sudah Diterima' ? 'selected' : '' }}>Sudah Diterima</option>
                            <option value="Belum Diterima" {{ request('status') == 'Belum Diterima' ? 'selected' : '' }}>Belum Diterima</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100 btn-filter">
                            <i class="bi bi-funnel me-1"></i> Filter
                        </button>
                        <a href="{{ route('warga.index') }}" class="btn btn-outline-secondary w-100 mt-1 btn-filter">
                            <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tabel Data -->
        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4" style="width: 60px;">No</th>
                                <th style="min-width: 250px;">Data Warga</th>
                                <th style="min-width: 180px;">Program Bantuan Terakhir</th>
                                <th style="width: 100px;">Tahun</th>
                                <th style="width: 150px;">Status Terakhir</th>
                                <th style="width: 130px;">Riwayat</th>
                                <th class="text-center pe-4" style="width: 200px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($wargas as $index => $warga)
                            @php
                                $riwayatTerakhir = $warga->riwayatBantuan->last();
                                $programTerakhir = $riwayatTerakhir?->programBantuan;
                                $inisial = collect(explode(' ', $warga->nama))->map(fn($word) => substr($word, 0, 1))->join('');
                            @endphp
                            <tr>
                                <td class="ps-4 fw-bold text-muted">{{ $wargas->firstItem() + $index }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-placeholder me-3">
                                            {{ $inisial }}
                                        </div>
                                        <div>
                                            <strong class="d-block">{{ $warga->nama }}</strong>
                                            <small class="text-muted d-block">NIK: {{ $warga->nik }}</small>
                                            <small class="text-muted">
                                                <i class="bi bi-geo-alt me-1"></i>{{ $warga->rt_rw }}
                                                @if($warga->dusun)
                                                    <span class="mx-1">|</span>
                                                    <i class="bi bi-tree me-1"></i>{{ $warga->dusun }}
                                                @endif
                                                @if($warga->desa)
                                                    <span class="mx-1">|</span>
                                                    <i class="bi bi-building me-1"></i>{{ $warga->desa }}
                                                @endif
                                            </small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($programTerakhir)
                                        <strong>{{ $programTerakhir->nama_program }}</strong>
                                        <small class="text-muted d-block">{{ $programTerakhir->tahap }}</small>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>{{ $riwayatTerakhir?->programBantuan?->tahun ?? '-' }}</td>
                                <td>
                                    @if($riwayatTerakhir)
                                        <span class="badge badge-status bg-{{ $riwayatTerakhir->status == 'Sudah Diterima' ? 'success' : 'warning' }}">
                                            <i class="bi bi-{{ $riwayatTerakhir->status == 'Sudah Diterima' ? 'check-circle' : 'clock' }} me-1"></i>
                                            {{ $riwayatTerakhir->status }}
                                        </span>
                                    @else
                                        <span class="badge badge-status bg-secondary">
                                            <i class="bi bi-dash-circle me-1"></i> Belum Ada
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('riwayat.index', $warga) }}" class="btn btn-outline-info btn-action">
                                        <i class="bi bi-clock-history me-1"></i> 
                                        Lihat ({{ $warga->riwayatBantuan->count() }})
                                    </a>
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center gap-1 flex-wrap">
                                        <a href="{{ route('warga.show', $warga) }}" class="btn btn-primary btn-action" title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('warga.edit', $warga) }}" class="btn btn-warning btn-action" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        @if($riwayatTerakhir)
                                            <button class="btn btn-{{ $riwayatTerakhir->status == 'Sudah Diterima' ? 'danger' : 'success' }} btn-action" 
                                                    onclick="toggleStatus({{ $riwayatTerakhir->id }})" 
                                                    title="{{ $riwayatTerakhir->status == 'Sudah Diterima' ? 'Ubah ke Belum Diterima' : 'Ubah ke Sudah Diterima' }}">
                                                <i class="bi bi-arrow-repeat"></i>
                                            </button>
                                        @endif
                                        <form action="{{ route('warga.destroy', $warga) }}" method="POST" class="d-inline" 
                                              onsubmit="return confirm('Yakin ingin menghapus data warga ini? Semua riwayat bantuan juga akan dihapus.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-action" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="bi bi-inbox text-muted" style="font-size: 48px;"></i>
                                    <h5 class="mt-3 text-muted">Belum ada data warga</h5>
                                    <p class="text-muted">Silakan tambahkan data warga terlebih dahulu</p>
                                    <a href="{{ route('warga.create') }}" class="btn btn-success mt-2">
                                        <i class="bi bi-person-plus me-1"></i> Tambah Warga
                                    </a>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white d-flex justify-content-between align-items-center flex-wrap">
                <span class="text-muted">
                    <i class="bi bi-database me-1"></i> Total Penerima: {{ $wargas->total() }} warga
                </span>
                <div>
                    {{ $wargas->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Toggle Status -->
    <div class="modal fade" id="statusModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Konfirmasi Ubah Status</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center py-4">
                    <i class="bi bi-question-circle text-primary" style="font-size: 64px;"></i>
                    <p class="mt-3" id="modalMessage">Apakah Anda yakin ingin mengubah status bantuan ini?</p>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary" id="confirmToggle">Ya, Ubah Status</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let currentRiwayatId = null;
        const statusModal = new bootstrap.Modal(document.getElementById('statusModal'));
        
        function toggleStatus(id) {
            currentRiwayatId = id;
            document.getElementById('modalMessage').textContent = 'Apakah Anda yakin ingin mengubah status bantuan ini?';
            statusModal.show();
        }

        document.getElementById('confirmToggle').addEventListener('click', function() {
            if (!currentRiwayatId) return;
            
            fetch(`/riwayat/${currentRiwayatId}/toggle`, {
                method: 'PATCH',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    location.reload();
                } else {
                    alert('Gagal mengubah status!');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan!');
            })
            .finally(() => {
                statusModal.hide();
            });
        });

        // Auto close toast setelah 5 detik
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(function() {
                const toasts = document.querySelectorAll('.toast');
                toasts.forEach(toast => {
                    const bsToast = bootstrap.Toast.getInstance(toast);
                    if (bsToast) bsToast.hide();
                });
            }, 5000);
        });
    </script>
</body>
</html>