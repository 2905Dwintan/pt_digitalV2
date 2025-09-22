@extends('layouts.app')

@section('title', 'Edit Service')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Edit Service</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('services.update', $service) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $service->title) }}" required>
                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="6" required>{{ old('description', $service->description) }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="photo" class="form-label">Photo</label>
                @if($service->photo)
                    <div class="mb-2">
                        <img src="{{ Storage::url($service->photo) }}" alt="Current Photo" class="img-thumbnail mb-2" style="max-height: 200px;">
                        <div class="form-text">Current photo (leave blank to keep)</div>
                    </div>
                @endif
                <input type="file" class="form-control @error('photo') is-invalid @enderror" id="photo" name="photo" accept="image/*">
                @error('photo')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <div class="form-text">Recommended size: 800x600 pixels, Max 2MB</div>
            </div>

            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('services.index') }}" class="btn btn-secondary">
                    <i class="bx bx-arrow-back me-1"></i> Back
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="bx bx-save me-1"></i> Update
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
