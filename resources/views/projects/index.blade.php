@extends('layouts.app')

@section('title', 'Project Management')

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Project Management</h5>
            <a href="{{ route('projects.create') }}" class="btn btn-primary">
                <i class="bx bx-plus me-1"></i> Add New Project
            </a>
        </div>
        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Projects Table -->
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Nama Project</th>
                            <th>Client</th>
                            <th>Tanggal Mulai</th>
                            <th>Progress</th>
                            <th>Option</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        @forelse($projects as $project)
                            <tr>
                                <td>{{ $project->name }}</td>
                                <td>{{ $project->client }}</td>
                                <td>{{ $project->start_date ? $project->start_date->format('j F Y') : 'N/A' }}</td>
                                <td>
                                    <div class="progress" style="height: 10px;">
                                        <div class="progress-bar bg-{{ $project->progress >= 70 ? 'success' : ($project->progress >= 40 ? 'warning' : 'danger') }}"
                                            role="progressbar" style="width: {{ $project->progress }}%"
                                            aria-valuenow="{{ $project->progress }}" aria-valuemin="0" aria-valuemax="100">
                                        </div>
                                    </div>
                                    <small
                                        class="text-{{ $project->progress >= 70 ? 'success' : ($project->progress >= 40 ? 'warning' : 'danger') }}">
                                        {{ $project->progress }}K
                                    </small>
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('projects.edit', $project) }}" class="btn btn-sm btn-primary">
                                            <i class="bx bx-edit-alt me-1"></i> Edit
                                        </a>
                                        <form action="{{ route('projects.destroy', $project) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"
                                                onclick="return confirm('Are you sure you want to delete this project?')">
                                                <i class="bx bx-trash me-1"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">No projects found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
