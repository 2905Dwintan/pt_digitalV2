@extends('layouts.guest1')

@section('title', 'Home - PT Digital')

@section('content')
<div class="container py-5">
    <div class="text-center mb-5">
        <h1>Selamat Datang di PT Digital</h1>
        <p class="lead">Kami menyediakan solusi digital terbaik untuk bisnis Anda</p>
    </div>

    <div class="row text-center mb-5">
        <div class="col-md-4">
            <div class="p-4 bg-light rounded">
                <i class="bx bx-briefcase display-4 text-primary"></i>
                <h3>{{ $latestProjects->count() }}+ Proyek</h3>
                <p>Proyek terbaru yang kami kerjakan</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4 bg-light rounded">
                <i class="bx bx-image display-4 text-success"></i>
                <h3>{{ $galleryCount }}+ Gallery</h3>
                <p>Dokumentasi hasil kerja kami</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4 bg-light rounded">
                <i class="bx bx-group display-4 text-info"></i>
                <h3>50+ Tim</h3>
                <p>Profesional di bidangnya</p>
            </div>
        </div>
    </div>

    <div class="text-center mb-5">
        <h2>Proyek Terbaru</h2>
        <p>Beberapa proyek terbaru yang telah kami selesaikan</p>
    </div>

    <div class="row">
        @forelse($latestProjects as $project)
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">{{ $project->name }}</h5>
                    <p class="card-text"><strong>Client:</strong> {{ $project->client }}</p>
                    <p class="card-text"><small class="text-muted">Mulai: {{ $project->start_date->format('d M Y') }}</small></p>
                    <div class="progress mb-2" style="height: 10px;">
                        <div class="progress-bar bg-{{ $project->progress >= 70 ? 'success' : ($project->progress >= 40 ? 'warning' : 'danger') }}"
                            role="progressbar" style="width: {{ $project->progress }}%"
                            aria-valuenow="{{ $project->progress }}" aria-valuemin="0" aria-valuemax="100">
                        </div>
                    </div>
                    <small>{{ $project->progress }}% selesai</small>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="alert alert-info">Belum ada proyek yang ditampilkan.</div>
        </div>
        @endforelse
    </div>
</div>
@endsection
