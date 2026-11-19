
@extends('event.app')

@section('title', 'Dashboard Event & Workshop')

@section('content')

<div class="text-center mb-5">
    <h1 class="fw-bold">Event & Workshop</h1>
    <p class="text-muted">
        Sistem Pengelolaan Event dan Workshop
    </p>
</div>

<div class="row justify-content-center">

    <div class="col-md-8">

        <div class="card border-0 shadow-sm rounded-4">

            <div class="card-body text-center p-5">

                <i class="bi bi-calendar-event"
                   style="font-size: 60px; color: #960000;">
                </i>

                <h3 class="fw-bold mt-4">
                    Modul Master Event
                </h3>

                <p class="text-muted mt-3">
                    Kelola informasi event dan workshop
                    meliputi judul, deskripsi, kategori,
                    silabus, dan durasi sesi.
                </p>

                <div class="mt-4">

                    <span class="badge text-bg-light p-3">
                        Kategori Teknologi
                    </span>

                    <span class="badge text-bg-light p-3">
                        Kategori Bisnis
                    </span>

                </div>

                <p class="text-muted mt-4 mb-0">
                    Pengembangan Modul Master Event
                    menggunakan Laravel MVC.
                </p>

            </div>

        </div>

    </div>

</div>

@endsection
