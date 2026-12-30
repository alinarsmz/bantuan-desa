<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Detail Program - {{ $program->nama_program }}</title>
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
    </style>
</head>
<body>
    <div class="container py-4">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('warga.index') }}" class="text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('program.index') }}" class="text-decoration-none">Program</a></li>
                <li class="breadcrumb-item active" aria-current="page">Detail</li>
            </ol>
        </nav>

        <div class="card shadow-sm border-0">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-info-circle me-2"></i> Detail Program Bantuan
                </h5>
            </div>
            <div class="card-body p-4">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <th style="width: 150px;">Nama Program</th>
                                <td>: <strong>{{ $program->nama_program }}</strong></td>
                            </tr>
                            <tr>
                                <th>Tahap</th>
                                <td>: <span class="badge bg-info">{{ $program->tahap }}</span></td>
                            </tr>
                            <tr>
                                <th>Tahun</th>
                                <td>: <span class="badge bg-secondary">{{ $program->tahun }}</span></td>
                            </tr>
                            <tr>
                                <th>Total Penerima</th>
                                <td>: <span class="badge bg-primary rounded-pill">{{ $program->riwayatBantuan->count() }} warga</span></td>
                            </tr>
                            <tr>
                                <th>Dibuat</th>
                                <td>: {{ $program->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                            <tr>
                                <th>Terakhir Update</th>
                                <td>: {{ $program->updated_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6 class="fw-bold"><i class="bi bi-people me-2"></i>Daftar Penerima</h6>
                                @if($program->riwayatBantuan->count() > 0)
                                    <ul class="list-unstyled">
                                        @foreach($program->riwayatBantuan->take(5) as $riwayat)
                                            <li class="mb-2">
                                                <i class="bi bi-person-circle me-1"></i>
                                                {{ $riwayat->warga->nama }}
                                                <span class="badge bg-{{ $riwayat->status == 'Sudah Diterima' ? 'success' : 'warning' }} ms-2">
                                                    {{ $riwayat->status }}
                                                </span>
                                            </li>
                                        @endforeach
                                        @if($program->riwayatBantuan->count() > 5)
                                            <li class="text-muted">... dan {{ $program->riwayatBantuan->count() - 5 }} lainnya</li>
                                        @endif
                                    </ul>
                                @else
                                    <p class="text-muted mb-0">Belum ada penerima</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('program.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                    <a href="{{ route('program.edit', $program) }}" class="btn btn-warning">
                        <i class="bi bi-pencil me-1"></i> Edit
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>