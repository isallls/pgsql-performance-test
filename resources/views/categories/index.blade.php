@extends('layouts.app')

@section('title', 'Data Categories')
@section('subtitle', 'Category Management')

@section('content')

        {{-- SECTION HEADER: Judul & Tombol Utama --}}
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4 gap-3">
            <div>
                <h2 class="fw-bold text-dark mb-0">Kategori</h2>
                <p class="text-secondary small mb-0">Kelola pengelompokan data produk Anda.</p>
            </div>

            <a href="{{ route('categories.create') }}" class="btn btn-primary rounded-pill px-4 py-2 shadow-sm fw-semibold">
                <i class="fa fa-plus me-2"></i> Tambah Kategori
            </a>
        </div>

        {{-- CARD WRAPPER --}}
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">

            {{-- CARD HEADER: Toolbar Filter & Search --}}
            <div class="card-header bg-white py-3 px-4 border-bottom border-light-subtle">
                <form action="{{ route('categories.index') }}" method="GET">
                    <div class="row g-3 align-items-center justify-content-between">

                        {{-- Dropdown Limit Data --}}
                        <div class="col-auto">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-transparent border-0 text-secondary">Show</span>
                                <select name="per_page" class="form-select form-select-sm bg-light border-0 rounded-2 text-center" style="width: 70px; cursor: pointer;" onchange="this.form.submit()">
                                    <option value="5" {{ request('per_page') == 5 ? 'selected' : '' }}>5</option>
                                    <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                                    <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                                    <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                                </select>
                            </div>
                        </div>

                        {{-- Search Bar --}}
                        <div class="col-12 col-md-4">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-light border-end-0 rounded-start-pill ps-3 text-secondary">
                                    <i class="fa fa-search"></i>
                                </span>
                                <input type="text" class="form-control bg-light border-start-0 py-2" name="search" placeholder="Cari nama kategori..." value="{{ request('search') }}">

                                {{-- Tombol Reset Search (Muncul jika ada search) --}}
                                @if(request('search'))
                                    <a href="{{ route('categories.index') }}" class="btn btn-light border-start-0 rounded-end-pill text-secondary d-flex align-items-center px-3" title="Reset">
                                        <i class="fa fa-times"></i>
                                    </a>
                                @else
                                    <button class="btn btn-light border-start-0 rounded-end-pill px-3" type="submit"></button>
                                @endif
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            {{-- ALERT NOTIFICATION --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show m-4 mb-0 rounded-3 border-0 bg-success-subtle text-success" role="alert">
                    <div class="d-flex align-items-center">
                        <i class="fa fa-check-circle me-2 fs-5"></i>
                        <div>{{ session('success') }}</div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            {{-- TABLE CONTENT --}}
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="text-secondary text-uppercase small fw-bold text-center py-3 px-4" style="width: 5%">#</th>
                                <th class="text-secondary text-uppercase small fw-bold py-3">Nama Kategori</th>
                                <th class="text-secondary text-uppercase small fw-bold py-3">Slug</th>
                                <th class="text-secondary text-uppercase small fw-bold py-3">Deskripsi</th>
                                <th class="text-secondary text-uppercase small fw-bold text-center py-3" style="width: 15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($categories as $index => $category)
                                <tr class="border-bottom border-light-subtle">
                                    <td class="text-center text-secondary py-3">{{ $categories->firstItem() + $index }}</td>

                                    {{-- Nama Kategori --}}
                                    <td class="py-3">
                                        <div class="fw-semibold text-dark">{{ $category->name }}</div>
                                        @if(request('search'))
                                            <div class="small text-primary fst-italic mt-1">
                                                <i class="fa fa-filter me-1"></i>Match: "{{ request('search') }}"
                                            </div>
                                        @endif
                                    </td>

                                    {{-- Slug --}}
                                    <td class="py-3 text-secondary font-monospace small">
                                        {{ $category->slug }}
                                    </td>

                                    {{-- Deskripsi (Truncated) --}}
                                    <td class="py-3 text-muted small">
                                        {{ Str::limit($category->description, 60) ?: '-' }}
                                    </td>

                                    {{-- Aksi --}}
                                    <td class="text-center py-3">
                                        <form onsubmit="return confirm('Apakah Anda Yakin ingin menghapus kategori ini?');" action="{{ route('categories.destroy', $category->id) }}" method="POST">
                                            <div class="btn-group shadow-sm rounded-3" role="group">
                                                <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-sm btn-outline-primary border-0 bg-primary-subtle text-primary" title="Edit">
                                                    <i class="fa fa-pencil-alt"></i>
                                                </a>
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger border-0 bg-danger-subtle text-danger" title="Hapus">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </div>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <div class="d-flex flex-column align-items-center justify-content-center text-muted">
                                            <div class="bg-light rounded-circle p-4 mb-3">
                                                {{-- Icon berbeda sedikit dari produk agar variatif (Layer Group) --}}
                                                <i class="fa fa-layer-group fa-2x opacity-50"></i>
                                            </div>
                                            <p class="mb-0 fw-medium">Data kategori tidak ditemukan.</p>
                                            @if(request('search'))
                                                <a href="{{ route('categories.index') }}" class="small text-decoration-none mt-1">Reset Pencarian</a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- FOOTER PAGINATION --}}
            <div class="card-footer bg-white border-top border-light-subtle py-3 px-4">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                    <div class="text-secondary small">
                        Menampilkan <span class="fw-bold text-dark">{{ $categories->firstItem() ?? 0 }}</span> sampai <span class="fw-bold text-dark">{{ $categories->lastItem() ?? 0 }}</span> dari <span class="fw-bold text-dark">{{ $categories->total() }}</span> data
                    </div>
                    <div>
                        {{ $categories->appends(request()->query())->links() }}
                    </div>
                </div>
            </div>

        </div>
@endsection
