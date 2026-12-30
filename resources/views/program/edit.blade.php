<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Edit Program Bantuan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .card-header {
            background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%);
            color: white;
        }
        .btn-submit {
            border-radius: 25px;
            padding: 10px 40px;
        }
        .form-label {
            font-weight: 600;
        }
        .form-control, .form-select {
            border-radius: 10px;
            padding: 10px 15px;
        }
        .form-control:focus, .form-select:focus {
            border-color: #ffc107;
            box-shadow: 0 0 0 0.2rem rgba(255, 193, 7, 0.25);
        }
    </style>
</head>
<body>
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="bi bi-pencil-square me-2"></i> Edit Program Bantuan
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        @if($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show">
                                <h6 class="fw-bold"><i class="bi bi-exclamation-triangle me-2"></i>Ada kesalahan:</h6>
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <form action="{{ route('program.update', $program) }}" method="POST">
                            @csrf
                            @method('PUT')
                            
                            <!-- Nama Program -->
                            <div class="mb-4">
                                <label for="nama_program" class="form-label">
                                    <i class="bi bi-tag me-1"></i> Nama Program
                                </label>
                                <input type="text" name="nama_program" id="nama_program" 
                                       class="form-control @error('nama_program') is-invalid @enderror" 
                                       placeholder="Contoh: BLT Dana Desa, PKH, Bantuan Pangan Beras"
                                       value="{{ old('nama_program', $program->nama_program) }}" required>
                                @error('nama_program')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Tahap -->
                            <div class="mb-4">
                                <label for="tahap" class="form-label">
                                    <i class="bi bi-layers me-1"></i> Tahap
                                </label>
                                <input type="text" name="tahap" id="tahap" 
                                       class="form-control @error('tahap') is-invalid @enderror" 
                                       placeholder="Contoh: Tahap 1, Tahap 2, Tahap 3"
                                       value="{{ old('tahap', $program->tahap) }}" required>
                                @error('tahap')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Tahun -->
                            <div class="mb-4">
                                <label for="tahun" class="form-label">
                                    <i class="bi bi-calendar me-1"></i> Tahun
                                </label>
                                <input type="number" name="tahun" id="tahun" 
                                       class="form-control @error('tahun') is-invalid @enderror" 
                                       placeholder="Contoh: 2024, 2025"
                                       value="{{ old('tahun', $program->tahun) }}" required>
                                @error('tahun')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Tombol -->
                            <div class="d-flex gap-2 justify-content-end">
                                <a href="{{ route('program.index') }}" class="btn btn-outline-secondary btn-submit">
                                    <i class="bi bi-x-circle me-1"></i> Batal
                                </a>
                                <button type="submit" class="btn btn-warning btn-submit">
                                    <i class="bi bi-save me-1"></i> Update
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>