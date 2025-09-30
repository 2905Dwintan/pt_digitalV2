@extends('layouts.app')

@section('title', 'Media Sosial Management')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Media Sosial Management</h5>
        <a href="{{ route('social-media.create') }}" class="btn btn-primary">
            <i class="bx bx-plus me-1"></i> Add New Social Media
        </a>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="table-responsive text-nowrap">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Photo</th>
                        <th>Link</th>
                        <th>Name Account</th>
                        <th>Platform</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @forelse($socialMedias as $socialMedia)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            @if($socialMedia->photo)
                                <img src="{{ Storage::url($socialMedia->photo) }}" alt="{{ $socialMedia->name_account }}" class="w-px-50 h-auto rounded" />
                            @else
                                <span class="text-muted">No image</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ $socialMedia->link }}" target="_blank" class="text-decoration-none">
                                {{ Str::limit($socialMedia->link, 20) }}
                            </a>
                        </td>
                        <td>{{ $socialMedia->name_account }}</td>
                        <td>{{ $socialMedia->platform }}</td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('social-media.edit', $socialMedia->id) }}" class="btn btn-sm btn-warning">
                                    <i class="bx bx-edit-alt me-1"></i> Edit
                                </a>
                                <form action="{{ route('social-media.destroy', $socialMedia->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Are you sure you want to delete this social media?')">
                                        <i class="bx bx-trash me-1"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">No social media found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
