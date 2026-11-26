@extends('app')

@section('title', 'Daftar Event')

@section('content')
    {{-- Alert Sukses --}}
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
            <h3 class="fw-bold text-dark mb-1">Daftar Event</h3>
            <p class="text-muted small mb-0">Kelola daftar event dan workshop, kategori, silabus, serta durasi sesi.</p>
        </div>
        @if(Auth::user()->role === 'admin')
            <a href="{{ route('events.create') }}" class="btn btn-primary px-4 py-2 fw-semibold rounded-pill shadow-sm d-inline-flex align-items-center gap-2">
                <span>+</span> Tambah Event
            </a>
            
        @endif
    </div>

    

    {{-- Grid Card Event (3 Kolom) --}}
    <div class="row g-4">
        @forelse ($events as $event)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4 bg-white d-flex flex-column justify-content-between">
                    <div>
                        {{-- Judul & Badge Kategori --}}
                        <div class="mb-3">
                            <span class="badge bg-primary bg-opacity-10 text-primary fw-medium px-2 py-1 rounded-2 mb-2">
                                {{ $event->kategori }}
                            </span>
                            <h5 class="fw-bold text-dark mb-1">{{ $event->nama }}</h5>
                        </div>

                        {{-- Deskripsi Event --}}
                        <p class="text-muted small mb-3">
                            {{ $event->deskripsi }}
                        </p>

                        {{-- Silabus Event --}}
                        <div class="mb-3">
                            <small class="text-muted text-uppercase fw-semibold d-block mb-1" style="font-size: 0.7rem; letter-spacing: 0.5px;">SILABUS</small>
                            <span class="small text-dark">{{ $event->silabus ?: '-' }}</span>
                        </div>
                    </div>

                    {{-- Footer Card: Durasi + Tombol Edit & Hapus --}}
                    <div class="pt-3 border-top d-flex justify-content-between align-items-center mt-2">
                        <span class="text-primary small fw-medium">
                            <i class="bi bi-clock me-1"></i>{{ $event->durasi }} menit
                        </span>
                        @if(Auth::user()->role === 'admin')
                            <div class="d-flex align-items-center gap-2">
                                <a href="{{ route('events.edit', $event->id) }}" class="btn btn-sm btn-light border rounded-pill px-3 fw-medium text-dark">
                                    Edit
                                </a>
                                <form action="{{ route('events.destroy', $event->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus event ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-link text-danger text-decoration-none fw-medium px-2">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white">
                    <p class="text-muted mb-0">Belum ada data event yang tersedia.</p>
                </div>
            </div>
        @endforelse
    </div>

    {{-- Total Event di Bawah --}}
    <div class="text-center mt-5">
        <span class="text-muted small">Total Event Terdaftar: <strong class="text-dark">{{ $events->count() }}</strong></span>
    </div>
@endsection