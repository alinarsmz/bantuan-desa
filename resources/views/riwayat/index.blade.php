<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Riwayat Bantuan - {{ $warga->nama }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .badge-status {
            font-size: 0.8rem;
            padding: 5px 12px;
        }
        .avatar-large {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 32px;
        }
        .timeline {
            position: relative;
            padding-left: 30px;
        }
        .timeline::before {
            content: '';
            position: absolute;
            left: 10px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #e0e0e0;
        }
        .timeline-item {
            position: relative;
            margin-bottom: 30px;
            padding-left: 20px;
        }
        .timeline-item::before {
            content: '';
            position: absolute;
            left: -26px;
            top: 5px;
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background: #667eea;
            border: 3px solid white;
            box-shadow: 0 0 0 2px #667eea;
        }
        .timeline-item.success::before {
            background: #28a745;
            box-shadow: 0 0 0 2px #28a745;
        }
        .timeline-item.warning::before {
            background: #ffc107;
            box-shadow: 0 0 0 2px #ffc107;
        }
        .timeline-item.danger::before {
            background: #dc3545;
            box-shadow: 0 0 0 2px #dc3545;
        }
        .btn-back {
            border-radius: 25px;
            padding: 8px 25px;
        }
    </style>
</head>
<body>
    <div class="container py-4">
        <!-- Toast Notification -->
        <div class="toast-container position-fixed top-0 end-0 p-3">
            @if(session('success'))
                <div class="toast show" role="alert">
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
        </div>

        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('warga.index') }}" class="text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item active" aria-current="page">Riwayat Bantuan</li>
            </ol>
        </nav>

        <!-- Header Warga -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-2 col-4 text-center">
                        <div class="avatar-large mx-auto">
                            {{ collect(explode(' ', $warga->nama))->map(fn($word) => substr($word, 0, 1))->join('') }}
                        </div>
                    </div>
                    <div class="col-md-7 col-8">
                        <h3 class="fw-bold mb-1">{{ $warga->nama }}</h3>
                        <p class="text-muted mb-0">
                            <i class="bi bi-card-text me-1"></i> NIK: {{ $warga->nik }}
                        </p>
                        <p class="text-muted mb-0">
                            <i class="bi bi-geo-alt me-1"></i> {{ $warga->rt_rw }}
                        </p>
                    </div>
                    <div class="col-md-3 col-12 text-md-end mt-3 mt-md-0">
                        <a href="{{ route('riwayat.create', ['warga_id' => $warga->id]) }}" class="btn btn-success btn-back">
                            <i class="bi bi-plus-circle me-1"></i> Tambah Bantuan
                        </a>
                        <a href="{{ route('warga.index') }}" class="btn btn-outline-secondary btn-back mt-2 mt-md-0">
                            <i class="bi bi-arrow-left me-1"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistik Riwayat -->
        <div class="row mb-4">
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Total Bantuan</h6>
                                <h3 class="mb-0 fw-bold">{{ $riwayat->count() }}</h3>
                            </div>
                            <div class="bg-primary bg-opacity-10 p-3 rounded-circle">
                                <i class="bi bi-gift text-primary" style="font-size: 24px;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Sudah Diterima</h6>
                                <h3 class="mb-0 fw-bold text-success">{{ $riwayat->where('status', 'Sudah Diterima')->count() }}</h3>
                            </div>
                            <div class="bg-success bg-opacity-10 p-3 rounded-circle">
                                <i class="bi bi-check-circle text-success" style="font-size: 24px;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Belum Diterima</h6>
                                <h3 class="mb-0 fw-bold text-warning">{{ $riwayat->where('status', 'Belum Diterima')->count() }}</h3>
                            </div>
                            <div class="bg-warning bg-opacity-10 p-3 rounded-circle">
                                <i class="bi bi-clock text-warning" style="font-size: 24px;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Status Terakhir</h6>
                                @php $lastStatus = $riwayat->last()?->status; @endphp
                                <h3 class="mb-0 fw-bold text-{{ $lastStatus == 'Sudah Diterima' ? 'success' : ($lastStatus == 'Belum Diterima' ? 'warning' : 'secondary') }}">
                                    {{ $lastStatus ?? '-' }}
                                </h3>
                            </div>
                            <div class="bg-{{ $lastStatus == 'Sudah Diterima' ? 'success' : ($lastStatus == 'Belum Diterima' ? 'warning' : 'secondary') }} bg-opacity-10 p-3 rounded-circle">
                                <i class="bi bi-flag text-{{ $lastStatus == 'Sudah Diterima' ? 'success' : ($lastStatus == 'Belum Diterima' ? 'warning' : 'secondary') }}" style="font-size: 24px;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Timeline Riwayat -->
        <div class="card shadow-sm border-0">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-clock-history me-2"></i> Riwayat Bantuan
                </h5>
            </div>
            <div class="card-body">
                @if($riwayat->count() > 0)
                    <div class="timeline">
                        @foreach($riwayat->sortByDesc('created_at') as $item)
                            <div class="timeline-item {{ $item->status == 'Sudah Diterima' ? 'success' : 'warning' }}">
                                <div class="d-flex justify-content-between align-items-start flex-wrap">
                                    <div class="flex-grow-1 me-3">
                                        <h5 class="mb-1 fw-bold">{{ $item->programBantuan->nama_program }}</h5>
                                        <p class="text-muted mb-1">
                                            <i class="bi bi-tag me-1"></i> {{ $item->programBantuan->tahap }}
                                            <span class="mx-2">|</span>
                                            <i class="bi bi-calendar me-1"></i> {{ $item->programBantuan->tahun }}
                                        </p>
                                        @if($item->tanggal_penerimaan)
                                            <p class="text-muted mb-0 small">
                                                <i class="bi bi-calendar-check me-1"></i> 
                                                Diterima: {{ \Carbon\Carbon::parse($item->tanggal_penerimaan)->format('d/m/Y') }}
                                            </p>
                                        @endif
                                        <p class="text-muted mb-0 small">
                                            <i class="bi bi-clock me-1"></i> 
                                            {{ \Carbon\Carbon::parse($item->created_at)->diffForHumans() }}
                                        </p>
                                    </div>
                                    <div class="text-end mt-2 mt-sm-0">
                                        <span class="badge badge-status bg-{{ $item->status == 'Sudah Diterima' ? 'success' : 'warning' }} d-inline-block mb-2">
                                            <i class="bi bi-{{ $item->status == 'Sudah Diterima' ? 'check-circle' : 'clock' }} me-1"></i>
                                            {{ $item->status }}
                                        </span>
                                        <div class="d-flex gap-1 justify-content-end">
                                            <button class="btn btn-{{ $item->status == 'Sudah Diterima' ? 'danger' : 'success' }} btn-sm" 
                                                    onclick="toggleStatus({{ $item->id }})" 
                                                    title="{{ $item->status == 'Sudah Diterima' ? 'Ubah ke Belum Diterima' : 'Ubah ke Sudah Diterima' }}">
                                                <i class="bi bi-arrow-repeat"></i> Ubah Status
                                            </button>
                                            <form action="{{ route('riwayat.destroy', $item) }}" method="POST" class="d-inline"
                                                  onsubmit="return confirm('Yakin ingin menghapus riwayat ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-inbox text-muted" style="font-size: 48px;"></i>
                        <h5 class="mt-3 text-muted">Belum ada riwayat bantuan</h5>
                        <p class="text-muted">Warga ini belum menerima bantuan apapun</p>
                        <a href="{{ route('riwayat.create', ['warga_id' => $warga->id]) }}" class="btn btn-success mt-2">
                            <i class="bi bi-plus-circle me-1"></i> Tambah Bantuan Pertama
                        </a>
                    </div>
                @endif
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
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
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

        // Auto close toast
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