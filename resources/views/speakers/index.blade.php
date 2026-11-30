@extends('app')

@section('content')
<div class="container py-4">

    {{-- Alert Sukses --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            <div class="d-flex align-items-center">
                <span class="me-2">✓</span>
                <div>{{ session('success') }}</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
        <div>
            <h3 class="fw-bold text-dark mb-1">Daftar Narasumber</h3>
            <p class="text-muted small mb-0">
                {{ Auth::user()->role === 'admin'
                    ? 'Kelola daftar profil narasumber, asal institusi, keahlian, dan tautan portofolio.'
                    : 'Lihat daftar profil narasumber, asal institusi, keahlian, dan tautan portofolio.' }}
            </p>
        </div>

        @if(Auth::user()->role === 'admin')
            <a href="{{ route('speakers.create') }}" class="btn btn-primary px-3 py-2 fw-medium rounded-pill shadow-sm d-inline-flex align-items-center gap-1">
                <span>+</span> Tambah Narasumber
            </a>
        @endif
    </div>

    {{-- Grid Card Narasumber --}}
    <div class="row g-3">
        @forelse ($speakers as $index => $item)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-3 bg-white d-flex flex-column justify-content-between">
                    <div>
                        {{-- Header Card: Inisial & Nama --}}
                        <div class="d-flex align-items-center mb-3">
                            <div class="rounded-circle bg-primary bg-opacity-10 text-primary fw-bold d-flex align-items-center justify-content-center me-3"
                                 style="width: 48px; height: 48px; min-width: 48px; font-size: 18px;">
                                {{ strtoupper(substr($item->nama, 0, 1)) }}
                            </div>
                            <div class="overflow-hidden">
                                <h6 class="fw-bold text-dark mb-0 text-truncate">{{ $item->nama }}</h6>
                                <span class="badge bg-light text-secondary border px-2 py-0 mt-1 small">#{{ $index + 1 }}</span>
                            </div>
                        </div>

                        {{-- Institusi --}}
                        <div class="mb-3">
                            <small class="text-muted d-block text-uppercase fw-semibold" style="font-size: 11px;">Institusi</small>
                            <span class="text-dark fw-medium">{{ $item->institusi }}</span>
                        </div>

                        {{-- Keahlian --}}
                        <div class="mb-3">
                            <small class="text-muted d-block text-uppercase fw-semibold mb-1" style="font-size: 11px;">Keahlian</small>
                            <div class="d-flex flex-wrap gap-1">
                                @if(!empty($item->keahlian))
                                    @foreach (explode(', ', $item->keahlian) as $skill)
                                        <span class="badge rounded-pill fw-normal px-2 py-1"
                                              style="background-color: #eff6ff; color: #1d4ed8; border: 1px solid #dbeafe; font-size: 11px;">
                                            {{ $skill }}
                                        </span>
                                    @endforeach
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Footer Card: Portofolio & Aksi --}}
                    <div class="pt-3 border-top mt-2 d-flex justify-content-between align-items-center">
                        <div>
                            @if($item->portofolio)
                                <a href="{{ $item->portofolio }}" target="_blank" rel="noopener noreferrer"
                                   class="text-decoration-none small fw-semibold text-primary d-inline-flex align-items-center gap-1">
                                    Portofolio ↗
                                </a>
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </div>

                        @if(Auth::user()->role === 'admin')
                            <div class="d-flex gap-2">
                                <a href="{{ route('speakers.edit', $item->id) }}"
                                   class="btn btn-sm btn-light border rounded-pill px-3 py-1 text-dark fw-medium" style="font-size: 12px;">
                                    Edit
                                </a>
                                <form action="{{ route('speakers.destroy', $item->id) }}" method="POST"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus {{ $item->nama }}?');" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="btn btn-sm btn-outline-danger border-0 rounded-pill px-3 py-1 fw-medium" style="font-size: 12px;">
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
                    <p class="fs-2 mb-2">📋</p>
                    <h6 class="fw-bold text-dark">Belum Ada Data Narasumber</h6>
                    @if(Auth::user()->role === 'admin')
                        <p class="text-muted small mb-3">Mulai tambahkan profil pembicara untuk melihat daftar di sini.</p>
                        <div>
                            <a href="{{ route('speakers.create') }}" class="btn btn-primary btn-sm rounded-pill px-3 py-2">
                                Tambah Narasumber Pertama
                            </a>
                        </div>
                    @else
                        <p class="text-muted small mb-0">Data narasumber belum tersedia saat ini.</p>
                    @endif
                </div>
            </div>
        @endforelse
    </div>

    {{-- Ringkasan Jumlah Data --}}
    <div class="mt-4 text-center text-muted small">
        Total Narasumber Terdaftar: <span class="fw-bold text-dark">{{ count($speakers) }}</span>
    </div>
</div>
@endsection