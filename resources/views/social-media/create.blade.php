@extends('layouts.app')

@section('title', 'create social-media')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Create New Social Media</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('social-media.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row">
                <div class="col-md-6">
                    {{-- Name Account --}}
                    <div class="mb-3">
                        <label for="name_account" class="form-label">Name Account</label>
                        <input type="text"
                               class="form-control @error('name_account') is-invalid @enderror"
                               id="name_account"
                               name="name_account"
                               value="{{ old('name_account') }}"
                               required>
                        @error('name_account')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Link --}}
                    <div class="mb-3">
                        <label for="link" class="form-label">Link</label>
                        <input type="url"
                               class="form-control @error('link') is-invalid @enderror"
                               id="link"
                               name="link"
                               value="{{ old('link') }}"
                               required>
                        @error('link')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Platform --}}
                    <div class="mb-3">
                        <label for="platform" class="form-label">Platform</label>
                        <select class="form-select @error('platform') is-invalid @enderror"
                                id="platform"
                                name="platform"
                                required>
                            <option value="" selected>Select platform</option>
                            @foreach (['Instagram','Facebook','Twitter','LinkedIn','YouTube','TikTok','Pinterest','Other'] as $p)
                                <option value="{{ $p }}" {{ old('platform') == $p ? 'selected' : '' }}>{{ $p }}</option>
                            @endforeach
                        </select>
                        @error('platform')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    {{-- Photo --}}
                    <div class="mb-3">
                        <label for="photo" class="form-label">Photo</label>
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

                    {{-- Status Active/Inactive --}}
                    <div class="mb-3">
                        <label class="form-label d-block">Status</label>
                        <div class="form-check">
                            <input class="form-check-input"
                                   type="radio"
                                   name="active"
                                   id="active_yes"
                                   value="1"
                                   {{ old('active', '1') == '1' ? 'checked' : '' }}>
                            <label class="form-check-label" for="active_yes">Active</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input"
                                   type="radio"
                                   name="active"
                                   id="active_no"
                                   value="0"
                                   {{ old('active') == '0' ? 'checked' : '' }}>
                            <label class="form-check-label" for="active_no">Inactive</label>
                        </div>
                        @error('active')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('social-media.index') }}" class="btn btn-secondary">
                    <i class="bx bx-arrow-back me-1"></i> Back
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="bx bx-save me-1"></i> Save
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
