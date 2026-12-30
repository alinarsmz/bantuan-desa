<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Tambah Riwayat Bantuan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .card-header {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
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
            border-color: #28a745;
            box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
        }
    </style>
</head>
<body>
    <div class="container py-4">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('warga.index') }}" class="text-decoration-none">Beranda</a></li>
                @if(request('warga_id') || old('warga_id'))
    <li class="breadcrumb-item"><a href="{{ route('riwayat.index', request('warga_id') ?? old('warga_id')) }}" class="text-decoration-none">Riwayat</a></li>
@endif
                <li class="breadcrumb-item active" aria-current="page">Tambah Bantuan</li>
            </ol>
        </nav>

        <!-- Form -->
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="bi bi-plus-circle me-2"></i> Tambah Riwayat Bantuan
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

                        <form action="{{ route('riwayat.store') }}" method="POST">
                            @csrf
                            
                            <!-- Pilih Warga -->
                            <div class="mb-4">
                                <label for="warga_id" class="form-label">
                                    <i class="bi bi-person me-1"></i> Pilih Warga
                                </label>
                                <select name="warga_id" id="warga_id" class="form-select @error('warga_id') is-invalid @enderror" required>
                                    <option value="">-- Pilih Warga --</option>
                                    @foreach($wargas as $warga)
                                        <option value="{{ $warga->id }}" 
                                            {{ (request('warga_id') == $warga->id || old('warga_id') == $warga->id) ? 'selected' : '' }}>
                                            {{ $warga->nama }} - {{ $warga->nik }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('warga_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Pilih Program Bantuan -->
                            <div class="mb-4">
                                <label for="program_bantuan_id" class="form-label">
                                    <i class="bi bi-gift me-1"></i> Program Bantuan
                                </label>
                                <select name="program_bantuan_id" id="program_bantuan_id" class="form-select @error('program_bantuan_id') is-invalid @enderror" required>
                                    <option value="">-- Pilih Program --</option>
                                    @foreach($programs as $program)
                                        <option value="{{ $program->id }}" {{ old('program_bantuan_id') == $program->id ? 'selected' : '' }}>
                                            {{ $program->nama_program }} - {{ $program->tahap }} ({{ $program->tahun }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('program_bantuan_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Status -->
                            <div class="mb-4">
                                <label for="status" class="form-label">
                                    <i class="bi bi-check-circle me-1"></i> Status
                                </label>
                                <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                                    <option value="">-- Pilih Status --</option>
                                    <option value="Belum Diterima" {{ old('status') == 'Belum Diterima' ? 'selected' : '' }}>Belum Diterima</option>
                                    <option value="Sudah Diterima" {{ old('status') == 'Sudah Diterima' ? 'selected' : '' }}>Sudah Diterima</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Tanggal Penerimaan -->
                            <div class="mb-4">
                                <label for="tanggal_penerimaan" class="form-label">
                                    <i class="bi bi-calendar me-1"></i> Tanggal Penerimaan
                                </label>
                                <input type="date" name="tanggal_penerimaan" id="tanggal_penerimaan" 
                                       class="form-control @error('tanggal_penerimaan') is-invalid @enderror" 
                                       value="{{ old('tanggal_penerimaan') }}">
                                <small class="text-muted">Isi jika status sudah diterima</small>
                                @error('tanggal_penerimaan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Tombol -->
                            <div class="d-flex gap-2 justify-content-end">
                                <a href="{{ (request('warga_id') || old('warga_id')) ? route('riwayat.index', request('warga_id') ?? old('warga_id')) : route('warga.index') }}" class="btn btn-outline-secondary btn-submit">
    <i class="bi bi-x-circle me-1"></i> Batal
</a>
                                <button type="submit" class="btn btn-success btn-submit">
                                    <i class="bi bi-save me-1"></i> Simpan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Info Tambahan -->
                <div class="card shadow-sm border-0 mt-4">
                    <div class="card-body bg-light">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-info-circle text-info me-3" style="font-size: 24px;"></i>
                            <div>
                                <h6 class="fw-bold mb-1">Tips:</h6>
                                <p class="text-muted mb-0 small">
                                    • Pastikan memilih warga yang tepat<br>
                                    • Pilih program bantuan yang sesuai<br>
                                    • Status "Sudah Diterima" berarti bantuan sudah diberikan<br>
                                    • Tanggal penerimaan diisi jika status "Sudah Diterima"
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto fill tanggal jika status sudah diterima
        document.getElementById('status').addEventListener('change', function() {
            const tanggalInput = document.getElementById('tanggal_penerimaan');
            if (this.value === 'Sudah Diterima' && !tanggalInput.value) {
                tanggalInput.value = new Date().toISOString().split('T')[0];
            }
        });
    </script>
</body>
</html>