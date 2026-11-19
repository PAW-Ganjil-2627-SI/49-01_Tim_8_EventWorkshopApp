<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Peserta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">
    <div class="container py-5">

        {{-- Alert Sukses (Jika ada session success) --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
                <div class="d-flex align-items-center">
                    <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                    <div>{{ session('success') }}</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- Header Halaman --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 pb-3 border-bottom gap-3">
            <div>
                <h3 class="fw-bold text-dark mb-1">Daftar Peserta</h3>
                <p class="text-muted small mb-0">Kelola daftar profil peserta event, asal instansi, nomor WhatsApp, dan email.</p>
            </div>
            <a href="{{ route('peserta.create') }}" class="btn btn-primary px-4 py-2 fw-semibold rounded-pill shadow-sm d-inline-flex align-items-center gap-2">
                <span>+</span> Tambah Peserta
            </a>
        </div>

        {{-- Grid Card Peserta (3 Kolom) --}}
        <div class="row g-4">
            @forelse ($peserta as $index => $item)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 p-4 bg-white d-flex flex-column justify-content-between">
                        <div>
                            {{-- Header Card: Lingkaran Inisial & Nama --}}
                            <div class="d-flex align-items-center mb-3">
                                <div class="rounded-circle bg-primary bg-opacity-10 text-primary fw-bold d-flex align-items-center justify-content-center me-3 flex-shrink-0" style="width: 48px; height: 48px; font-size: 1.2rem;">
                                    {{ strtoupper(substr($item->nama, 0, 1)) }}
                                </div>
                                <div class="overflow-hidden">
                                    <h6 class="fw-bold text-dark mb-0 text-truncate">{{ $item->nama }}</h6>
                                    <small class="text-muted">#{{ $loop->iteration }}</small>
                                </div>
                            </div>

                            {{-- Detail Instansi --}}
                            <div class="mb-3">
                                <small class="text-muted text-uppercase fw-semibold d-block" style="font-size: 0.7rem; letter-spacing: 0.5px;">INSTANSI / KAMPUS</small>
                                <span class="fw-semibold text-dark">{{ $item->instansi }}</span>
                            </div>

                            {{-- Detail Kontak & Email dalam Badge/Pill lembut --}}
                            <div class="mb-3">
                                <small class="text-muted text-uppercase fw-semibold d-block mb-1" style="font-size: 0.7rem; letter-spacing: 0.5px;">KONTAK & EMAIL</small>
                                <div class="d-flex flex-wrap gap-1">
                                    <span class="badge bg-primary bg-opacity-10 text-primary fw-medium px-2 py-1 rounded-2">
                                        <i class="bi bi-whatsapp me-1"></i>{{ $item->kontak }}
                                    </span>
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary fw-medium px-2 py-1 rounded-2 text-truncate" style="max-width: 100%;">
                                        <i class="bi bi-envelope me-1"></i>{{ $item->email }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        {{-- Footer Card: Tombol Edit & Hapus --}}
                        <div class="pt-3 border-top d-flex justify-content-between align-items-center mt-2">
                            <span class="text-primary small fw-medium">
                                <i class="bi bi-person-badge me-1"></i>Peserta Aktif
                            </span>
                            <div class="d-flex align-items-center gap-2">
                                <a href="{{ route('peserta.edit', $item->id) }}" class="btn btn-sm btn-light border rounded-pill px-3 fw-medium text-dark">
                                    Edit
                                </a>
                                <form action="{{ route('peserta.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus {{ $item->nama }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-link text-danger text-decoration-none fw-medium px-2">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white">
                        <p class="text-muted mb-0">Belum ada data peserta yang terdaftar.</p>
                    </div>
                </div>
            @endforelse
        </div>

        {{-- Total Peserta di Bawah --}}
        <div class="text-center mt-5">
            <span class="text-muted small">Total Peserta Terdaftar: <strong class="text-dark">{{ $peserta->count() }}</strong></span>
        </div>

    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>