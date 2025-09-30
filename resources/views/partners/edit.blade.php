@extends('layouts.app')

@section('title', 'Edit Partner')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Edit Partner</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('partners.update', $partner) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6">
                    {{-- Name --}}
                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text"
                               class="form-control @error('name') is-invalid @enderror"
                               id="name"
                               name="name"
                               value="{{ old('name', $partner->name) }}"
                               required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Description --}}
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control @error('description') is-invalid @enderror"
                                  id="description"
                                  name="description"
                                  rows="6"
                                  required>{{ old('description', $partner->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    {{-- Photo --}}
                    <div class="mb-3">
                        <label for="photo" class="form-label">Photo</label>
                        @if($partner->photo)
                            <div class="mb-2">
                                <img src="{{ Storage::url($partner->photo) }}"
                                     alt="Current Photo"
                                     class="img-thumbnail mb-2"
                                     style="max-height: 200px;">
                                <div class="form-text">Current photo (leave blank to keep)</div>
                            </div>
                        @endif
                        <input type="file"
                               class="form-control @error('photo') is-invalid @enderror"
                               id="photo"
                               name="photo"
                               accept="image/*">
                        @error('photo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Recommended size: 300x300 pixels, Max 2MB</div>
                    </div>

                    {{-- ✅ Status Active / Inactive --}}
                    <div class="mb-3">
                        <label class="form-label d-block">Status</label>
                        <div class="form-check">
                            <input class="form-check-input"
                                   type="radio"
                                   name="active"
                                   id="active_yes"
                                   value="1"
                                   {{ old('active', $partner->active) == '1' ? 'checked' : '' }}>
                            <label class="form-check-label" for="active_yes">Active</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input"
                                   type="radio"
                                   name="active"
                                   id="active_no"
                                   value="0"
                                   {{ old('active', $partner->active) == '0' ? 'checked' : '' }}>
                            <label class="form-check-label" for="active_no">Inactive</label>
                        </div>
                        @error('active')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('partners.index') }}" class="btn btn-secondary">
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
