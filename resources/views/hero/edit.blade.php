@extends('layouts.app')

@section('title', 'Edit Hero')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Edit Hero</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('heroes.update', $hero) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="judul" class="form-label">Judul</label>
                <input type="text" class="form-control @error('judul') is-invalid @enderror" id="judul" name="judul" value="{{ old('judul', $hero->judul) }}" required>
                @error('judul')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <textarea class="form-control @error('title') is-invalid @enderror" id="title" name="title" rows="4" required>{{ old('title', $hero->title) }}</textarea>
                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="photo" class="form-label">Photo</label>
                @if($hero->photo)
                    <div class="mb-2">
                        <img src="{{ Storage::url($hero->photo) }}" alt="Current Photo" class="img-fluid rounded" style="max-height: 200px;">
                    </div>
                @endif
                <input class="form-control @error('photo') is-invalid @enderror" type="file" id="photo" name="photo" accept="image/*">
                @error('photo')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <div class="form-text">Leave blank to keep current photo</div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary me-2">
                    <i class="bx bx-save me-1"></i> Update Hero
                </button>
                <a href="{{ route('heroes.index') }}" class="btn btn-outline-secondary">
                    <i class="bx bx-x me-1"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
