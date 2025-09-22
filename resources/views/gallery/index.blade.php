@extends('layouts.app')

@section('title', 'Gallery Management')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Gallery Management</h5>
        <a href="{{ route('gallery.create') }}" class="btn btn-primary">
            <i class="bx bx-plus me-1"></i> Add New Image
        </a>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row">
            @forelse($galleries as $gallery)
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <img src="{{ Storage::url($gallery->photo) }}" alt="{{ $gallery->description }}" class="card-img-top" style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <p class="card-text text-muted">{{ Str::limit($gallery->description, 100) }}</p>
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('gallery.edit', $gallery) }}" class="btn btn-sm btn-warning">
                                <i class="bx bx-edit-alt me-1"></i> Edit
                            </a>
                            <form action="{{ route('gallery.destroy', $gallery) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this gallery item?')">
                                    <i class="bx bx-trash me-1"></i> Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <i class="bx bx-image display-4 text-secondary"></i>
                <h5 class="mt-3">No gallery items found</h5>
                <p class="text-muted">Please add your first gallery image</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
