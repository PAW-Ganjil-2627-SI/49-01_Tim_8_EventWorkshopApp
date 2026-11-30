@extends('app')

@section('title', 'Sistem Pengelolaan Event - Tiket')

@section('content')
@if (session('success'))
    <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4">
        {{ session('success') }}
    </div>
@endif

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0 text-dark">
            {{ Auth::user()->role === 'admin' ? 'Pengelolaan Tiket' : 'Daftar Tiket' }}
        </h4>
    </div>
    @if(Auth::user()->role === 'admin')
        <a href="{{ route('tickets.create') }}" class="btn btn-primary px-3 py-2 rounded-3 shadow-sm fw-semibold">
            <i class="bi bi-plus-lg me-1"></i> Tambah Tiket
        </a>
    @endif
</div>

<div class="row g-4">
    @forelse ($tickets as $ticket)
        @php
            $nama = $ticket->nama_pembeli ?? '-';
            $inisial = strtoupper(mb_substr(trim($nama), 0, 1)) ?: '?';
        @endphp

        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100 rounded-4 bg-white">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        {{-- Header Kartu: Inisial + Nama + Nomor Urut --}}
                        <div class="d-flex align-items-center mb-3">
                            <div class="d-flex align-items-center justify-content-center rounded-3 fw-bold fs-5 me-3 flex-shrink-0"
                                 style="width: 44px; height: 44px; background-color: #e8f1ff; color: #0d6efd;">
                                {{ $inisial }}
                            </div>
                            <div>
                                <div class="fw-bold text-dark fs-6 lh-sm">{{ $nama }}</div>
                                <small class="text-muted">#{{ $loop->iteration }}</small>
                            </div>
                        </div>

                        {{-- Kategori --}}
                        <div class="mb-3">
                            <div class="text-uppercase text-muted fw-semibold mb-1" style="font-size: 11px; letter-spacing: 0.5px;">
                                KATEGORI
                            </div>
                            <div class="fw-semibold text-dark small">
                                {{ $ticket->tipe_tiket }}
                            </div>
                        </div>

                        {{-- Benefit --}}
                        <div class="mb-4">
                            <div class="text-uppercase text-muted fw-semibold mb-1" style="font-size: 11px; letter-spacing: 0.5px;">
                                BENEFIT
                            </div>
                            <div>
                                @if(!empty($ticket->benefit) && $ticket->benefit !== '-')
                                    @foreach(explode(', ', $ticket->benefit) as $item)
                                        <span class="badge bg-light text-secondary border fw-normal me-1 mb-1 px-2 py-1 rounded-2">
                                            {{ $item }}
                                        </span>
                                    @endforeach
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Footer Kartu: Lihat Detail, Edit, Hapus --}}
                    <div class="pt-3 border-top d-flex justify-content-between align-items-center">
                        <a href="{{ route('tickets.show', $ticket) }}" class="text-decoration-none fw-semibold small text-primary">
                            <i class="bi bi-eye me-1"></i>Lihat Detail <i class="bi bi-box-arrow-up-right ms-1" style="font-size: 11px;"></i>
                        </a>

                        @if(Auth::user()->role === 'admin')
                            <div class="d-flex align-items-center gap-3">
                                <a href="{{ route('tickets.edit', $ticket) }}" class="text-decoration-none fw-semibold small text-dark">
                                    Edit
                                </a>

                                <form action="{{ route('tickets.destroy', $ticket) }}" method="POST" class="d-inline m-0"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus tiket ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-link p-0 text-decoration-none fw-semibold small text-danger">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4 bg-white">
                <div class="card-body text-center py-5 text-muted">
                    @if(Auth::user()->role === 'admin')
                        Belum ada data tiket. Klik tombol "Tambah Tiket" untuk menambahkan.
                    @else
                        Belum ada data tiket yang tersedia saat ini.
                    @endif
                </div>
            </div>
        </div>
    @endforelse
</div>

@if ($tickets->count() > 0)
    <div class="text-center text-muted small mt-4">
        Total Tiket Terdaftar: <strong class="text-dark">{{ $tickets->count() }}</strong>
    </div>
@endif
@endsection