@extends('app')

@section('title', 'Sistem Pengelolaan Event - Tiket')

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
            <h4 class="fw-bold text-dark mb-1">
                {{ Auth::user()->role === 'admin' ? 'Pengelolaan Tiket' : 'Daftar Tiket' }}
            </h4>
            <p class="text-muted small mb-0">Kelola kategori tiket, nama event, harga, kuota, serta benefit peserta.</p>
        </div>
        @if(Auth::user()->role === 'admin')
            <a href="{{ route('tickets.create') }}" class="btn btn-primary px-4 py-2 fw-semibold rounded-pill shadow-sm d-inline-flex align-items-center gap-2">
                <span>+</span> Tambah Tiket
            </a>
        @endif
    </div>

    {{-- Grid Card Tiket (3 Kolom) --}}
    <div class="row g-4">
        @forelse ($tickets as $ticket)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4 bg-white d-flex flex-column justify-content-between">
                    <div>
                        {{-- Judul & Badge Kategori --}}
                        <div class="mb-3">
                            <span class="badge bg-primary bg-opacity-10 text-primary fw-medium px-2 py-1 rounded-2 mb-2">
                                {{ $ticket->tipe_tiket ?: '-' }}
                            </span>
                            <h5 class="fw-bold text-dark mb-1">{{ $ticket->nama_event ?: '-' }}</h5>
                        </div>

                        {{-- Harga & Kuota --}}
                        <div class="d-flex justify-content-between align-items-center bg-light rounded-3 px-3 py-2 mb-3">
                            <div>
                                <small class="text-muted d-block" style="font-size: 0.7rem;">HARGA TIKET</small>
                                <span class="fw-bold text-dark fs-6">
                                    Rp {{ number_format($ticket->Harga ?? 0, 0, ',', '.') }}
                                </span>
                            </div>
                            <div class="text-end">
                                <small class="text-muted d-block" style="font-size: 0.7rem;">KUOTA</small>
                                @php $kuota = $ticket->Kuota ?? 0; @endphp
                                <span class="badge rounded-pill px-2 py-1 fw-semibold {{ $kuota <= 5 ? 'bg-warning bg-opacity-25 text-dark' : 'bg-primary bg-opacity-10 text-primary' }}">
                                    <i class="bi bi-people-fill me-1"></i>{{ $kuota }} tiket
                                </span>
                            </div>
                        </div>

                        {{-- Benefit Tiket (Pill Chip Biru Muda) --}}
                        <div class="mb-3">
                            <small class="text-muted text-uppercase fw-semibold d-block mb-2" style="font-size: 0.7rem; letter-spacing: 0.5px;">BENEFIT</small>
                            @if(!empty($ticket->Benefit) && $ticket->Benefit !== '-')
                                @php
                                    $benefits = array_filter(array_map('trim', explode(',', $ticket->Benefit)));
                                @endphp
                                <div class="d-flex flex-wrap gap-1">
                                    @foreach($benefits as $item)
                                        <span class="badge rounded-pill fw-medium px-3 py-2"
                                              style="background-color: #ebf3ff; color: #0d6efd; font-size: 0.78rem;">
                                            {{ $item }}
                                        </span>
                                    @endforeach
                                </div>
                            @else
                                <span class="small text-muted">-</span>
                            @endif
                        </div>
                    </div>

                    {{-- Footer Card: Lihat Detail + Tombol Edit & Hapus --}}
                    <div class="pt-3 border-top d-flex justify-content-between align-items-center mt-2">
                        <a href="{{ route('tickets.show', $ticket->id) }}" class="text-primary small fw-medium text-decoration-none">
                            <i class="bi bi-ticket-perforated me-1"></i>Lihat Detail
                        </a>
                        @if(Auth::user()->role === 'admin')
                            <div class="d-flex align-items-center gap-2">
                                <a href="{{ route('tickets.edit', $ticket->id) }}" class="btn btn-sm btn-light border rounded-pill px-3 fw-medium text-dark">
                                    Edit
                                </a>
                                <form action="{{ route('tickets.destroy', $ticket->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus tiket ini?');">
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
                    <p class="text-muted mb-0">
                        @if(Auth::user()->role === 'admin')
                            Belum ada data tiket. Klik tombol "Tambah Tiket" untuk menambahkan.
                        @else
                            Belum ada data tiket yang tersedia saat ini.
                        @endif
                    </p>
                </div>
            </div>
        @endforelse
    </div>

    {{-- Total Tiket di Bawah --}}
    @if ($tickets->count() > 0)
        <div class="text-center mt-5">
            <span class="text-muted small">Total Tiket Terdaftar: <strong class="text-dark">{{ $tickets->count() }}</strong></span>
        </div>
    @endif
@endsection