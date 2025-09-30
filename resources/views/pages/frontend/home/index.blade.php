@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <div class="container py-5">
        <div class="text-center mb-5">
            <h1 class="fw-bold">Selamat Datang di Website Kami</h1>
            <p class="text-muted">Ini adalah halaman Home dari frontend.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body text-center">
                        <h5 class="card-title">Tentang Kami</h5>
                        <p class="card-text">Informasi singkat tentang perusahaan.</p>
                        <a href="{{ url('/aboutus') }}" class="btn btn-primary btn-sm">Lihat Detail</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body text-center">
                        <h5 class="card-title">Layanan</h5>
                        <p class="card-text">Lihat layanan yang kami tawarkan.</p>
                        <a href="{{ url('/services') }}" class="btn btn-primary btn-sm">Lihat Layanan</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body text-center">
                        <h5 class="card-title">Kontak</h5>
                        <p class="card-text">Hubungi kami untuk informasi lebih lanjut.</p>
                        <a href="{{ url('/contactus') }}" class="btn btn-primary btn-sm">Hubungi Kami</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
