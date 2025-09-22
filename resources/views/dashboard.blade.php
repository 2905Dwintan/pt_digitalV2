@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>Dashboard Overview</h5>
            </div>
            <div class="card-body">

                <!-- Dashboard Cards -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <p class="text-muted mb-1">Progress Project</p>
                                        <h4 class="mb-0">{{ $totalProgress > 0 ? number_format($totalProgress, 0) : '0' }}K</h4>
                                        @if (isset($progressGrowth))
                                            <p class="text-{{ $progressGrowth >= 0 ? 'success' : 'danger' }} mb-0">
                                                <small>
                                                    <i class="bx bx-{{ $progressGrowth >= 0 ? 'up' : 'down' }}-arrow-alt"></i>
                                                    {{ $progressGrowth >= 0 ? '+' : '' }}{{ number_format($progressGrowth, 2) }}%
                                                </small>
                                            </p>
                                        @endif
                                    </div>
                                    <div class="avatar bg-light-success rounded">
                                        <i class="bx bx-bar-chart-alt-2 text-success"></i>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <canvas id="progressChart" width="100" height="50"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <p class="text-muted mb-1">Client</p>
                                        <h4 class="mb-0">{{ $totalClients }}</h4>
                                        <p class="text-{{ $clientGrowth >= 0 ? 'success' : 'danger' }} mb-0">
                                            <small>
                                                <i class="bx bx-{{ $clientGrowth >= 0 ? 'up' : 'down' }}-arrow-alt"></i>
                                                {{ $clientGrowth >= 0 ? '+' : '' }}{{ number_format($clientGrowth, 2) }}%
                                            </small>
                                        </p>
                                    </div>
                                    <div class="avatar bg-light-info rounded">
                                        <i class="bx bx-user text-info"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <p class="text-muted mb-1">Gallery</p>
                                        <h4 class="mb-0">{{ $totalGallery }}</h4>
                                        <p class="text-{{ $galleryGrowth >= 0 ? 'success' : 'danger' }} mb-0">
                                            <small>
                                                <i class="bx bx-{{ $galleryGrowth >= 0 ? 'up' : 'down' }}-arrow-alt"></i>
                                                {{ $galleryGrowth >= 0 ? '+' : '' }}{{ number_format($galleryGrowth, 2) }}%
                                            </small>
                                        </p>
                                    </div>
                                    <div class="avatar bg-light-warning rounded">
                                        <i class="bx bx-image text-warning"></i>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <canvas id="galleryChart" width="100" height="50"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <p class="text-muted mb-1">Tenaga Kerja</p>
                                        <h4 class="mb-0">{{ $totalTeamMembers }}</h4>
                                        <p class="text-{{ $teamGrowth >= 0 ? 'success' : 'danger' }} mb-0">
                                            <small>
                                                <i class="bx bx-{{ $teamGrowth >= 0 ? 'up' : 'down' }}-arrow-alt"></i>
                                                {{ $teamGrowth >= 0 ? '+' : '' }}{{ number_format($teamGrowth, 2) }}%
                                            </small>
                                        </p>
                                    </div>
                                    <div class="avatar bg-light-danger rounded">
                                        <i class="bx bx-group text-danger"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Optional: Tampilkan statistik tambahan -->
                <div class="text-center py-5">
                    <h3>Selamat datang di Dashboard Admin</h3>
                    <p class="lead mt-3">Kelola konten website Anda dengan mudah</p>
                    <div class="mt-4">
                        <a href="{{ route('projects.index') }}" class="btn btn-outline-primary me-2">
                            <i class="bx bx-task me-1"></i> Kelola Proyek
                        </a>
                        <a href="{{ route('hero.index') }}" class="btn btn-outline-info">
                            <i class="bx bx-edit-alt me-1"></i> Kelola Hero
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Progress Chart
        const progressCtx = document.getElementById('progressChart');
        if (progressCtx) {
            new Chart(progressCtx.getContext('2d'), {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                    datasets: [{
                        label: 'Progress',
                        data: [65, 59, 80, 81, 56, 55],
                        fill: true,
                        backgroundColor: 'rgba(40, 207, 109, 0.1)',
                        borderColor: '#28c76f',
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: { y: { display: false }, x: { display: false } },
                    plugins: { legend: { display: false } }
                }
            });
        }

        // Gallery Chart
        const galleryCtx = document.getElementById('galleryChart');
        if (galleryCtx) {
            new Chart(galleryCtx.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: ['M', 'T', 'W', 'T', 'F', 'S', 'S'],
                    datasets: [{
                        label: 'Gallery',
                        data: [40, 50, 45, 30, 70, 40, 50],
                        backgroundColor: 'rgba(255, 128, 0, 0.1)',
                        borderColor: '#ff8000',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: { y: { display: false }, x: { display: false } },
                    plugins: { legend: { display: false } }
                }
            });
        }
    });
</script>
@endsection
