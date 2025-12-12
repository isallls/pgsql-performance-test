@extends('layouts.app')

@section('title', 'Create Category')
@section('subtitle', 'Add New Category')

@section('content')
    <div class="container-fluid px-0">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white border-bottom py-3 rounded-top-4">
                        <h5 class="mb-0 fw-bold text-dark">Form Category</h5>
                    </div>

                    <div class="card-body p-4">
                        <form action="{{ route('categories.store') }}" method="POST">
                            @csrf

                            {{-- Name Input --}}
                            <div class="mb-4">
                                <label for="name" class="form-label fw-medium text-secondary">Category Name</label>
                                <input type="text"
                                       class="form-control form-control-lg fs-6 @error('name') is-invalid @enderror"
                                       id="name"
                                       name="name"
                                       value="{{ old('name') }}"
                                       placeholder="e.g. Web Development"
                                       autofocus>
                                @error('name')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            {{-- Description Input --}}
                            <div class="mb-4">
                                <label for="description" class="form-label fw-medium text-secondary">Description <small class="text-muted fw-light">(Optional)</small></label>
                                <textarea class="form-control @error('description') is-invalid @enderror"
                                          id="description"
                                          name="description"
                                          rows="4"
                                          placeholder="Short description about this category...">{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="d-flex align-items-center justify-content-end gap-3 mt-5">
                                <a href="{{ route('categories.index') }}" class="btn btn-light text-secondary px-4 fw-medium">Cancel</a>
                                <button type="submit" class="btn btn-primary px-5 fw-medium">Save Category</button>
                            </div>

                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
