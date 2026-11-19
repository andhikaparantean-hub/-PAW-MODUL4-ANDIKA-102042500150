@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Katalog Buku</h1>

    {{-- Form Pencarian, Filter, dan Sorting --}}
    <form action="{{ route('home') }}" method="GET" class="mb-4">
        <div class="row g-3">

            {{-- Pencarian Buku --}}
            <div class="col-md-4">
                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Cari judul, penulis, atau penerbit..."
                    value="{{ request('search') }}"
                >
            </div>

            {{-- Filter Penerbit --}}
            <div class="col-md-3">
                <select name="penerbit" class="form-select">
                    <option value="">Semua Penerbit</option>

                    @foreach($penerbit as $item)
                        <option value="{{ $item }}"
                            {{ request('penerbit') == $item ? 'selected' : '' }}>
                            {{ $item }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Filter Ketersediaan --}}
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">Semua Stok</option>
                    <option value="tersedia"
                        {{ request('status') == 'tersedia' ? 'selected' : '' }}>
                        Tersedia
                    </option>
                    <option value="habis"
                        {{ request('status') == 'habis' ? 'selected' : '' }}>
                        Habis
                    </option>
                </select>
            </div>

            {{-- Sorting --}}
            <div class="col-md-2">
                <select name="sort" class="form-select">
                    <option value="">Urutkan</option>
                    <option value="judul"
                        {{ request('sort') == 'judul' ? 'selected' : '' }}>
                        Judul A-Z
                    </option>
                    <option value="tahun"
                        {{ request('sort') == 'tahun' ? 'selected' : '' }}>
                        Tahun Terbaru
                    </option>
                    <option value="stok"
                        {{ request('sort') == 'stok' ? 'selected' : '' }}>
                        Stok Terbanyak
                    </option>
                </select>
            </div>

            {{-- Tombol --}}
            <div class="col-md-1">
                <button type="submit" class="btn btn-primary w-100">
                    Cari
                </button>
            </div>

        </div>

        {{-- Reset Filter --}}
        <div class="mt-2">
            <a href="{{ route('home') }}" class="btn btn-secondary btn-sm">
                Reset Filter
            </a>
        </div>
    </form>

    {{-- Informasi Filter --}}
    @if(request('search') || request('penerbit') || request('status') || request('sort'))
        <div class="alert alert-info">
            Menampilkan hasil berdasarkan filter yang dipilih.
        </div>
    @endif

    {{-- Daftar Buku --}}
    <div class="row">
        @forelse($buku as $item)
            <div class="col-md-3 mb-4">
                <div class="card h-100">

                    {{-- Cover Buku --}}
                    @if($item->cover)
                        <img
                            src="{{ asset('storage/' . $item->cover) }}"
                            class="card-img-top"
                            alt="Cover {{ $item->judul }}"
                            style="height: 250px; object-fit: cover;"
                        >
                    @else
                        <div
                            class="d-flex align-items-center justify-content-center bg-light"
                            style="height: 250px;"
                        >
                            <span class="text-muted">
                                <i class="bi bi-book"></i>
                                Tidak ada cover
                            </span>
                        </div>
                    @endif

                    {{-- Informasi Buku --}}
                    <div class="card-body">
                        <h5 class="card-title">
                            {{ $item->judul }}
                        </h5>

                        <p class="card-text">
                            <strong>Penulis:</strong>
                            {{ $item->penulis }}
                        </p>

                        <p class="card-text">
                            <strong>Penerbit:</strong>
                            {{ $item->penerbit }}
                        </p>

                        <p class="card-text">
                            <strong>Tahun:</strong>
                            {{ $item->tahun_terbit }}
                        </p>

                        {{-- Status Stok --}}
                        @if($item->stok > 0)
                            <span class="badge bg-success">
                                Tersedia ({{ $item->stok }})
                            </span>
                        @else
                            <span class="badge bg-danger">
                                Stok Habis
                            </span>
                        @endif
                    </div>

                    {{-- Tombol Detail --}}
                    <div class="card-footer">
                        <a
                            href="{{ route('buku.publik.show', $item->id) }}"
                            class="btn btn-primary w-100"
                        >
                            Detail Buku
                        </a>
                    </div>

                </div>
            </div>
        @empty
            {{-- Jika Buku Tidak Ditemukan --}}
            <div class="col-12">
                <div class="alert alert-warning text-center">
                    <h5>Buku Tidak Ditemukan</h5>
                    <p>
                        Tidak ada buku yang sesuai dengan pencarian atau filter.
                    </p>

                    <a href="{{ route('home') }}" class="btn btn-primary">
                        Reset Pencarian
                    </a>
                </div>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if($buku->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $buku->links('pagination::bootstrap-5') }}
        </div>
    @endif

</div>
@endsection