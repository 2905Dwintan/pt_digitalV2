@extends('layouts.app')

@section('title', 'Create Hero')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Create New Hero</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('hero.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="judul" class="form-label">Judul</label>
                <input type="text" class="form-control @error('judul') is-invalid @enderror" id="judul" name="judul" value="{{ old('judul') }}" required>
                @error('judul')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <textarea class="form-control @error('title') is-invalid @enderror" id="title" name="title" rows="4" required>{{ old('title') }}</textarea>
                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="photo" class="form-label">Photo</label>
                <input class="form-control @error('photo') is-invalid @enderror" type="file" id="photo" name="photo" accept="image/*">
                @error('photo')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <div class="form-text">Recommended size: 1920x1080 pixels</div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary me-2">
                    <i class="bx bx-save me-1"></i> Save Hero
                </button>
                <a href="{{ route('hero.index') }}" class="btn btn-outline-secondary">
                    <i class="bx bx-x me-1"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
