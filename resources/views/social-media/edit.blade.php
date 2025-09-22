@extends('layouts.app')

@section('title', 'Edit Social Media')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Edit Social Media</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('social-media.update', $socialMedia) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="name_account" class="form-label">Name Account</label>
                        <input type="text"
                               class="form-control @error('name_account') is-invalid @enderror"
                               id="name_account"
                               name="name_account"
                               value="{{ old('name_account', $socialMedia->name_account) }}"
                               required>
                        @error('name_account')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="link" class="form-label">Link</label>
                        <input type="url"
                               class="form-control @error('link') is-invalid @enderror"
                               id="link"
                               name="link"
                               value="{{ old('link', $socialMedia->link) }}"
                               required>
                        @error('link')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="platform" class="form-label">Platform</label>
                        <select class="form-select @error('platform') is-invalid @enderror"
                                id="platform"
                                name="platform"
                                required>
                            <option value="" selected>Select platform</option>
                            <option value="Instagram" {{ $socialMedia->platform == 'Instagram' ? 'selected' : '' }}>Instagram</option>
                            <option value="Facebook"  {{ $socialMedia->platform == 'Facebook'  ? 'selected' : '' }}>Facebook</option>
                            <option value="Twitter"   {{ $socialMedia->platform == 'Twitter'   ? 'selected' : '' }}>Twitter</option>
                            <option value="LinkedIn"  {{ $socialMedia->platform == 'LinkedIn'  ? 'selected' : '' }}>LinkedIn</option>
                            <option value="YouTube"   {{ $socialMedia->platform == 'YouTube'   ? 'selected' : '' }}>YouTube</option>
                            <option value="TikTok"    {{ $socialMedia->platform == 'TikTok'    ? 'selected' : '' }}>TikTok</option>
                            <option value="Pinterest" {{ $socialMedia->platform == 'Pinterest' ? 'selected' : '' }}>Pinterest</option>
                            <option value="Other"     {{ $socialMedia->platform == 'Other'     ? 'selected' : '' }}>Other</option>
                        </select>
                        @error('platform')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="photo" class="form-label">Photo</label>
                        @if($socialMedia->photo)
                            <div class="mb-2">
                                <img src="{{ Storage::url($socialMedia->photo) }}"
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
                </div>
            </div>

            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('social-media.index') }}" class="btn btn-secondary">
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
