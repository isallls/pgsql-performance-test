@extends('layouts.app')

@section('title', 'Data Products')
@section('subtitle', 'Product Management')

@section('content')

        <div class="row justify-content-center">
            <div class="col-lg-8">

                {{-- SECTION HEADER: Judul Halaman --}}
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="fw-bold text-dark mb-0">Edit Produk</h2>
                        <p class="text-secondary small mb-0">Perbarui informasi detail produk.</p>
                    </div>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary rounded-pill px-3 py-2 btn-sm fw-medium">
                        <i class="fa fa-arrow-left me-1"></i> Kembali
                    </a>
                </div>

                {{-- CARD FORM --}}
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="card-body p-4 p-md-5">

                        <form action="{{ route('products.update', $product->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            {{-- Nama Produk --}}
                            <div class="mb-4">
                                <label class="form-label text-secondary text-uppercase small fw-bold">Nama Produk</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i class="fa fa-box text-secondary"></i></span>
                                    <input type="text" class="form-control bg-light border-0 py-2 @error('name') is-invalid @enderror" name="name" value="{{ old('name', $product->name) }}" placeholder="Masukkan Nama Produk">
                                </div>
                                @error('name')
                                    <div class="small text-danger mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Deskripsi --}}
                            <div class="mb-4">
                                <label class="form-label text-secondary text-uppercase small fw-bold">Deskripsi</label>
                                <textarea class="form-control bg-light border-0 py-2 @error('description') is-invalid @enderror" name="description" rows="5" placeholder="Masukkan Deskripsi Produk">{{ old('description', $product->description) }}</textarea>
                                @error('description')
                                    <div class="small text-danger mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Grid Harga & Stok --}}
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-4">
                                        <label class="form-label text-secondary text-uppercase small fw-bold">Harga (Rp)</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light border-0 fw-bold text-secondary">Rp</span>
                                            <input type="number" class="form-control bg-light border-0 py-2 @error('price') is-invalid @enderror" name="price" value="{{ old('price', $product->price) }}" placeholder="0">
                                        </div>
                                        @error('price')
                                            <div class="small text-danger mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-4">
                                        <label class="form-label text-secondary text-uppercase small fw-bold">Stok</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light border-0"><i class="fa fa-boxes text-secondary"></i></span>
                                            <input type="number" class="form-control bg-light border-0 py-2 @error('stock') is-invalid @enderror" name="stock" value="{{ old('stock', $product->stock) }}" placeholder="0">
                                        </div>
                                        @error('stock')
                                            <div class="small text-danger mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <hr class="border-light-subtle my-4">

                            {{-- Action Buttons --}}
                            <div class="d-flex justify-content-end gap-2">
                                <button type="reset" class="btn btn-light rounded-pill px-4 text-secondary fw-medium">
                                    <i class="fa fa-rotate-left me-1"></i> Reset
                                </button>
                                <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
                                    <i class="fa fa-save me-1"></i> Update Produk
                                </button>
                            </div>

                        </form>
                    </div>
                </div>

            </div>
        </div>
@endsection
