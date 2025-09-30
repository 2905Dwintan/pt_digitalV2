@extends('layouts.app')

@section('title', 'About Management')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">About Management</h5>
        @if(!$about)
            <a href="{{ route('about.create') }}" class="btn btn-primary">
                <i class="bx bx-plus me-1"></i> Add About Content
            </a>
        @endif
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if($about)
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-4">
                        <h6 class="fw-semibold">Description</h6>
                        <div class="bg-light p-3 rounded">
                            <p class="mb-0">{{ $about->description }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    @if($about->photo)
                        <div class="mb-4">
                            <h6 class="fw-semibold">Photo</h6>
                            <img src="{{ Storage::url($about->photo) }}" alt="About" class="img-fluid rounded border p-2" style="max-height: 200px; object-fit: cover;">
                        </div>
                    @endif
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('about.edit', $about) }}" class="btn btn-primary">
                    <i class="bx bx-edit-alt me-1"></i> Edit
                </a>
               <form action="{{ route('about.store' $about->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this about content?')">
                        <i class="bx bx-trash me-1"></i> Delete
                    </button>
                </form>
            </div>
        @else
            <div class="text-center py-5">
                <div class="mb-3">
                    <i class="bx bx-info-circle display-4 text-secondary"></i>
                </div>
                <h5>No About content found</h5>
                <p class="text-muted">Please create your About content</p>
            </div>
        @endif
    </div>
</div>
@endsection
