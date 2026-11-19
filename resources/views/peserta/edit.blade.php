<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Peserta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-7">
                <div class="card shadow-sm border-0 rounded-4 p-4 p-md-5 bg-white">
                    <h4 class="fw-bold text-dark mb-1">Edit Data Peserta</h4>
                    <p class="text-muted small mb-4">Perbarui informasi profil peserta di bawah ini.</p>

                    <form method="POST" action="{{ route('peserta.update', $peserta->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="nama" class="form-label fw-semibold small text-dark">Nama Lengkap:</label>
                            <input type="text" id="nama" name="nama" class="form-control" value="{{ old('nama', $peserta->nama) }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="instansi" class="form-label fw-semibold small text-dark">Asal Instansi / Kampus:</label>
                            <input type="text" id="instansi" name="instansi" class="form-control" value="{{ old('instansi', $peserta->instansi) }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="kontak" class="form-label fw-semibold small text-dark">No. WhatsApp:</label>
                            <input type="text" id="kontak" name="kontak" class="form-control" value="{{ old('kontak', $peserta->kontak) }}" required>
                        </div>

                        <div class="mb-4">
                            <label for="email" class="form-label fw-semibold small text-dark">Alamat Email:</label>
                            <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $peserta->email) }}" required>
                        </div>

                        {{-- Dua Tombol Kapsul Kiri & Kanan --}}
                        <div class="d-flex justify-content-between align-items-center pt-2">
                            <a href="{{ route('peserta.index') }}" class="btn btn-secondary rounded-pill px-4 py-2 fw-medium">
                                Batal
                            </a>
                            <button type="submit" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold shadow-sm">
                                Perbaiki Data
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>