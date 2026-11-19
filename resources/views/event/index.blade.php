@extends('event.app')

@section('title', 'List Daftar Event')

@section('content')

   <div class="mb-4">
    <h3 class="fw-bold mb-1">Daftar Event</h3>
    <p class="text-muted mb-0">
        Kelola daftar event dan workshop, kategori, silabus, serta durasi sesi.
    </p>
</div>
    {{-- FORM PENCARIAN EVENT --}}
<form action="{{ route('events.index') }}" method="GET"
      class="d-flex justify-content-center gap-2 mb-4">

    <input
        type="text"
        name="search"
        class="form-control"
        placeholder="Cari nama event..."
        value="{{ request('search') }}"
        style="max-width: 350px;"
    >

    <button type="submit" class="btn btn-primary">
    Cari
</button>

</form>

    <div class="d-flex justify-content-end mb-3">
    <a href="{{ route('events.create') }}"
   class="btn btn-primary text-white">
    + Tambah Event
</a>
</div>
<div class="row g-4">

    @foreach ($events as $event)

        <div class="col-md-4">
            <div class="card h-100 shadow-sm rounded-4"
     style="border: 1px solid #e9edf3;">

                <div class="card-body p-4">

                    <h5 class="fw-bold">{{ $event->nama }}</h5>

                    <span class="badge mb-3"
      style="background-color: #e8f1ff; color: #2563eb;">
    {{ $event->kategori }}
</span>

{{-- DESKRIPSI EVENT --}}
<p class="text-muted">
    {{ $event->deskripsi }}
</p>

{{-- SILABUS EVENT --}}
<p>
    <strong>Silabus:</strong>
    {{ $event->silabus ?: '-' }}
</p>

{{-- DURASI EVENT --}}
<p>
    <strong>Durasi:</strong>
    {{ $event->durasi }} menit
</p>


</div>

{{-- TOMBOL EDIT DAN HAPUS --}}
<div class="card-footer bg-white border-0 p-3 d-flex gap-2">

    <a href="{{ route('events.edit', $event->id) }}"
       class="btn btn-primary btn-sm">
        Edit
    </a>

    <form action="{{ route('events.destroy', $event->id) }}"
          method="POST"
          onsubmit="return confirm('Yakin ingin menghapus event ini?')">

        @csrf
        @method('DELETE')

        <button type="submit" class="btn btn-danger btn-sm">
            Hapus
        </button>
    </form>

</div>

</div>
</div>

@endforeach

</div>

   

@endsection