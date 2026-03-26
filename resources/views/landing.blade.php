@extends('layouts.main')

@section('title', 'Selamat Datang')

@section('content')
    <div id="carouselExample" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="https://lh3.googleusercontent.com/u/0/d/1KcqnsNjQDORsWBcLexZXksXWt-JLjpoV" class="d-block w-100" style="height: 400px; object-fit: cover;" alt="Klinik 1">
                <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded mx-auto" 
                    style="max-width: 400px; bottom: 20px; padding: 10px;">
                <h5 class="fw-bold">Pelayanan Terpadu</h5>
                <p class="mb-0">Kami melayani sepenuh hati</p>
                </div>
            </div>
        </div>
    </div>

    <div class="container mt-5">
        <div class="text-center mb-5">
            <h1 class="display-4 fw-bold">Selamat Datang di {{ $namaKlinik }}</h1>
            <p class="lead">{{ $slogan }}</p>
        </div>

        <div class="row text-center">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-3">
                    <h3>Poli Umum</h3>
                    <p>Pemeriksaan kesehatan rutin oleh dokter berpengalaman</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-3">
                    <h3>Poli Gigi</h3>
                    <p>Perawatan gigi dan mulut untuk senyum lebih cerah</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-3">
                    <h3>Apotek</h3>
                    <p>Ketersediaan obat lengkap dan layanan farmasi cepat</p>
                </div>
            </div>
        </div>
    </div>
@endsection