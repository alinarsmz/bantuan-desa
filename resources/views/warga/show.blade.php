<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Detail Warga - {{ $warga->nama }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .card-header-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .card-header-success {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
        }
        .card-header-warning {
            background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%);
            color: white;
        }
        .avatar-large {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 40px;
            margin: 0 auto;
        }
        .btn-back {
            border-radius: 25px;
            padding: 8px 25px;
        }
        .info-label {
            font-weight: 600;
            color: #6c757d;
            min-width: 120px;
            display: inline-block;
        }
        .info-value {
            font-weight: 500;
        }
        .badge-status {
            font-size: 0.9rem;
            padding: 8px 20px;
        }
        .list-group-item {
            border-left: 4px solid #667eea;
        }
        .list-group-item.success {
            border-left-color: #28a745;
        }
        .list-group-item.warning {
            border-left-color: #ffc107;
        }
        .list-group-item.danger {
            border-left-color: #dc3545;
        }
        .stat-box {
            border-radius: 15px;
            transition: transform 0.2s;
        }
        .stat-box:hover {
            transform: translateY(-3px);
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
            margin-bottom: 25px;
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
        .toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
        }
    </style>
</head>
<body>
    <!-- Toast Notification -->
    <div class="toast-container">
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

    <div class="container py-4">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('warga.index') }}" class="text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item active" aria-current="page">Detail Warga</li>
            </ol>
        </nav>

        <div class="row">
            <!-- Profil Warga -->
            <div class="col-lg-4 mb-4">
                <div class="card shadow-sm border-0">
                    <div class="card-header-primary card-header">
                        <h5 class="mb-0">
                            <i class="bi bi-person-circle me-2"></i> Profil Warga
                        </h5>
                    </div>
                    <div class="card-body text-center py-4">
                        <div class="avatar-large mb-3">
                            {{ collect(explode(' ', $warga->nama))->map(fn($word) => substr($word, 0, 1))->join('') }}
                        </div>
                        <h4 class="fw-bold">{{ $warga->nama }}</h4>
                        
                        <div class="text-start mt-4">
                            <div class="mb-2">
                                <span class="info-label"><i class="bi bi-card-text me-1"></i> NIK</span>
                                <span class="info-value">{{ $warga->nik }}</span>
                            </div>
                            <div class="mb-2">
                                <span class="info-label"><i class="bi bi-geo-alt me-1"></i> RT / RW</span>
                                <span class="info-value">{{ $warga->rt_rw }}</span>
                            </div>
                            @if($warga->dusun)
                            <div class="mb-2">
                                <span class="info-label"><i class="bi bi-tree me-1"></i> Dusun</span>
                                <span class="info-value">{{ $warga->dusun }}</span>
                            </div>
                            @endif
                            @if($warga->desa)
                            <div class="mb-2">
                                <span class="info-label"><i class="bi bi-building me-1"></i> Desa</span>
                                <span class="info-value">{{ $warga->desa }}</span>
                            </div>
                            @endif
                            <div class="mb-2">
                                <span class="info-label"><i class="bi bi-calendar me-1"></i> Bergabung</span>
                                <span class="info-value">{{ $warga->created_at->format('d/m/Y') }}</span>
                            </div>
                        </div>

                        <div class="d-flex justify-content-center gap-2 mt-4">
                            <a href="{{ route('warga.edit', $warga) }}" class="btn btn-warning">
                                <i class="bi bi-pencil me-1"></i> Edit
                            </a>
                            <a href="{{ route('riwayat.create', ['warga_id' => $warga->id]) }}" class="btn btn-success">
                                <i class="bi bi-plus-circle me-1"></i> Tambah Bantuan
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <!-- Statistik -->
                <div class="row mb-4">
                    <div class="col-md-6 mb-3">
                        <div class="card stat-box shadow-sm border-0">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="text-muted mb-1">Total Bantuan</h6>
                                        <h3 class="fw-bold mb-0">{{ $warga->riwayatBantuan->count() }}</h3>
                                    </div>
                                    <div class="bg-primary bg-opacity-10 p-3 rounded-circle">
                                        <i class="bi bi-gift text-primary" style="font-size: 24px;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="card stat-box shadow-sm border-0">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="text-muted mb-1">Status Terakhir</h6>
                                        @php 
                                            $lastStatus = $warga->riwayatBantuan->last()?->status;
                                            $lastProgram = $warga->riwayatBantuan->last()?->programBantuan?->nama_program;
                                        @endphp
                                        <h3 class="fw-bold mb-0 text-{{ $lastStatus == 'Sudah Diterima' ? 'success' : ($lastStatus ? 'warning' : 'secondary') }}">
                                            {{ $lastStatus ?? 'Belum Ada' }}
                                        </h3>
                                        @if($lastProgram)
                                            <small class="text-muted">{{ $lastProgram }}</small>
                                        @endif
                                    </div>
                                    <div class="bg-{{ $lastStatus == 'Sudah Diterima' ? 'success' : ($lastStatus ? 'warning' : 'secondary') }} bg-opacity-10 p-3 rounded-circle">
                                        <i class="bi bi-flag text-{{ $lastStatus == 'Sudah Diterima' ? 'success' : ($lastStatus ? 'warning' : 'secondary') }}" style="font-size: 24px;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Riwayat Bantuan -->
                <div class="card shadow-sm border-0">
                    <div class="card-header-success card-header">
                        <h5 class="mb-0">
                            <i class="bi bi-clock-history me-2"></i> Riwayat Bantuan
                            <span class="badge bg-light text-dark ms-2">{{ $warga->riwayatBantuan->count() }}</span>
                        </h5>
                    </div>
                    <div class="card-body">
                        @if($warga->riwayatBantuan->count() > 0)
                            <div class="timeline">
                                @foreach($warga->riwayatBantuan->sortByDesc('created_at') as $riwayat)
                                    <div class="timeline-item {{ $riwayat->status == 'Sudah Diterima' ? '