<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Event</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="card border-0 shadow-sm mx-auto p-4" style="max-width: 600px; border-radius: 12px;">
            <h3 class="text-center mb-4 fw-bold">Tambah Event</h3>

            <form action="{{ route('events.store') }}" method="POST">
                @csrf

                {{-- INPUT NAMA EVENT --}}
                <div class="mb-3">
                    <label for="nama" class="form-label fw-semibold">
                        Nama Event
                    </label>

                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        class="form-control"
                        value="{{ old('nama') }}"
                        required
                    >
                </div>

                {{-- INPUT DESKRIPSI EVENT --}}
                <div class="mb-3">
                    <label for="deskripsi" class="form-label fw-semibold">
                        Deskripsi Event
                    </label>

                    <textarea
                        id="deskripsi"
                        name="deskripsi"
                        class="form-control"
                        required
                    >{{ old('deskripsi') }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="kategori" class="form-label fw-semibold">Kategori</label>

                    <select id="kategori" name="kategori" class="form-select" required>
                        <option value="">Pilih Kategori</option>
                        <option value="Teknologi">Teknologi</option>
                        <option value="Bisnis">Bisnis</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="silabus" class="form-label fw-semibold">
                        Silabus Event
                    </label>

                    <textarea
                        id="silabus"
                        name="silabus"
                        class="form-control"
                    >{{ old('silabus') }}</textarea>
                </div>

                <div class="mb-4">
                    <label for="durasi" class="form-label fw-semibold">
                        Durasi Sesi (menit)
                    </label>

                    <input
                        type="number"
                        id="durasi"
                        name="durasi"
                        class="form-control"
                        min="1"
                        value="{{ old('durasi') }}"
                        required
                    >
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2 fw-bold mb-2">
                    Simpan Event
                </button>

                <a href="{{ route('events.index') }}" class="btn btn-outline-secondary w-100 py-2 fw-bold">
                    ← Kembali ke Daftar Event
                </a>
            </form>
        </div>