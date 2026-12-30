<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Edit Warga</title>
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
        .form-control {
            border-radius: 10px;
            padding: 10px 15px;
        }
        .form-control:focus {
            border-color: #ffc107;
            box-shadow: 0 0 0 0.2rem rgba(255, 193, 7, 0.25);
        }
        .input-group-text {
            background-color: white;
        }
        .required {
            color: red;
        }
    </style>
</head>
<body>
    <div class="container py-4">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('warga.index') }}" class="text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item active" aria-current="page">Edit Warga</li>
            </ol>
        </nav>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="bi bi-pencil-square me-2"></i> Edit Data Warga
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

                        <form action="{{ route('warga.update', $warga) }}" method="POST">
                            @csrf
                            @method('PUT')
                            
                            <!-- NIK -->
                            <div class="mb-4">
                                <label for="nik" class="form-label">
                                    <i class="bi bi-card-text me-1"></i> NIK <span class="required">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text border-end-0">
                                        <i class="bi bi-person-badge text-muted"></i>
                                    </span>
                                    <input type="text" name="nik" id="nik" 
                                           class="form-control border-start-0 @error('nik') is-invalid @enderror" 
                                           placeholder="Masukkan 16 digit NIK"
                                           value="{{ old('nik', $warga->nik) }}" 
                                           maxlength="16"
                                           minlength="16"
                                           required>
                                </div>
                                <small class="text-muted">NIK harus 16 digit angka</small>
                                @error('nik')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Nama -->
                            <div class="mb-4">
                                <label for="nama" class="form-label">
                                    <i class="bi bi-person me-1"></i> Nama Lengkap <span class="required">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text border-end-0">
                                        <i class="bi bi-person text-muted"></i>
                                    </span>
                                    <input type="text" name="nama" id="nama" 
                                           class="form-control border-start-0 @error('nama') is-invalid @enderror" 
                                           placeholder="Masukkan nama lengkap"
                                           value="{{ old('nama', $warga->nama) }}" 
                                           required>
                                </div>
                                @error('nama')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- RT/RW -->
                            <div class="mb-4">
                                <label for="rt_rw" class="form-label">
                                    <i class="bi bi-geo-alt me-1"></i> RT / RW <span class="required">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text border-end-0">
                                        <i class="bi bi-house text-muted"></i>
                                    </span>
                                    <input type="text" name="rt_rw" id="rt_rw" 
                                           class="form-control border-start-0 @error('rt_rw') is-invalid @enderror" 
                                           placeholder="Contoh: RT 01 / RW 02"
                                           value="{{ old('rt_rw', $warga->rt_rw) }}" 
                                           required>
                                </div>
                                @error('rt_rw')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Dusun -->
                            <div class="mb-4">
                                <label for="dusun" class="form-label">
                                    <i class="bi bi-tree me-1"></i> Dusun
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text border-end-0">
                                        <i class="bi bi-tree text-muted"></i>
                                    </span>
                                    <input type="text" name="dusun" id="dusun" 
                                           class="form-control border-start-0 @error('dusun') is-invalid @enderror" 
                                           placeholder="Contoh: Dusun Krajan, Dusun Karanganyar"
                                           value="{{ old('dusun', $warga->dusun) }}">
                                </div>
                                <small class="text-muted">Opsional - isi jika ada</small>
                                @error('dusun')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Desa -->
                            <div class="mb-4">
                                <label for="desa" class="form-label">
                                    <i class="bi bi-building me-1"></i> Desa
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text border-end-0">
                                        <i class="bi bi-building text-muted"></i>
                                    </span>
                                    <input type="text" name="desa" id="desa" 
                                           class="form-control border-start-0 @error('desa') is-invalid @enderror" 
                                           placeholder="Contoh: Desa Sukamakmur, Desa Sumberejo"
                                           value="{{ old('desa', $warga->desa) }}">
                                </div>
                                <small class="text-muted">Opsional - isi jika ada</small>
                                @error('desa')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Tombol -->
                            <div class="d-flex gap-2 justify-content-end">
                                <a href="{{ route('warga.index') }}" class="btn btn-outline-secondary btn-submit">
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
    <script>
        document.getElementById('nik').addEventListener('input', function() {
            this.value = this.value.replace(/\D/g, '').slice(0, 16);
        });

        document.getElementById('nama').addEventListener('blur', function() {
            this.value = this.value.toLowerCase().replace(/\b\w/g, l => l.toUpperCase());
        });

        document.getElementById('dusun').addEventListener('blur', function() {
            this.value = this.value.toLowerCase().replace(/\b\w/g, l => l.toUpperCase());
        });

        document.getElementById('desa').addEventListener('blur', function() {
            this.value = this.value.toLowerCase().replace(/\b\w/g, l => l.toUpperCase());
        });
    </script>
</body>
</html>