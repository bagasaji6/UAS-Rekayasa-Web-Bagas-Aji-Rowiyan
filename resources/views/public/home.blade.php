@extends('layouts.app')

@section('title', 'Museum Nusantara | Jelajahi Warisan Indonesia')

@section('content')
    <section class="hero-section">
        <div class="hero-overlay"></div>
        <div class="container position-relative">
            <div class="row align-items-center min-vh-100">
                <div class="col-lg-8">
                    <span class="eyebrow">Warisan budaya Indonesia</span>
                    <h1>Setiap benda menyimpan <em>cerita masa lalu.</em></h1>
                    <p class="hero-copy">Temukan koleksi bersejarah, seni tradisional, dan kekayaan budaya Nusantara dalam satu ruang digital.</p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="#koleksi" class="btn btn-gold btn-lg">Jelajahi Koleksi</a>
                        <a href="#tentang" class="btn btn-outline-light btn-lg">Tentang Museum</a>
                    </div>
                </div>
            </div>
        </div>
        <a href="#koleksi" class="scroll-indicator" aria-label="Lihat koleksi">↓</a>
    </section>

    <section class="stats-strip">
        <div class="container">
            <div class="row g-4 text-center">
                <div class="col-6 col-md-3"><strong>{{ $koleksi->count() }}+</strong><span>Koleksi Unggulan</span></div>
                <div class="col-6 col-md-3"><strong>7</strong><span>Kategori Budaya</span></div>
                <div class="col-6 col-md-3"><strong>34</strong><span>Provinsi</span></div>
                <div class="col-6 col-md-3"><strong>1</strong><span>Cerita Nusantara</span></div>
            </div>
        </div>
    </section>

    <section id="koleksi" class="section-space">
        <div class="container">
            <div class="section-heading">
                <span class="eyebrow dark">Koleksi Pilihan</span>
                <h2>Jejak Budaya Nusantara</h2>
                <p>Setiap koleksi dipilih untuk memperkenalkan kekayaan sejarah dan seni Indonesia.</p>
            </div>

            <div class="row g-4">
                @forelse ($koleksi as $item)
                    <div class="col-md-6 col-lg-4">
                        <article class="collection-card h-100">
                            <div class="collection-image">
                                <img src="{{ \Illuminate\Support\Str::startsWith($item->gambar, 'http') ? $item->gambar : route('media.file', ['path' => $item->gambar]) }}"
                                     alt="{{ $item->nama_koleksi }}">
                                <span>{{ $item->kategori }}</span>
                            </div>
                            <div class="collection-body">
                                <small>{{ $item->tahun }} · {{ $item->asal_koleksi }}</small>
                                <h3>{{ $item->nama_koleksi }}</h3>
                                <p>{{ \Illuminate\Support\Str::limit($item->deskripsi, 90) }}</p>
                                <a href="{{ route('koleksi.show', $item) }}">Lihat Detail <span>→</span></a>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <h3>Belum ada koleksi</h3>
                        <p>Data koleksi akan segera ditampilkan.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section id="tentang" class="about-section section-space">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="about-image">
                        <img src="https://images.unsplash.com/photo-1564399579883-451a5d44ec08?auto=format&fit=crop&w=1200&q=85" alt="Pameran museum">
                        <div class="about-badge"><strong>6</strong><span>Digit terakhir NIM</span></div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <span class="eyebrow dark">Tentang Museum</span>
                    <h2>Melestarikan Ingatan, Menghubungkan Masa Depan</h2>
                    <p>Museum Nusantara hadir sebagai ruang digital untuk mengenal, mempelajari, dan melestarikan benda-benda berharga dari berbagai daerah di Indonesia.</p>
                    <p>Setiap koleksi dilengkapi informasi asal, tahun, kategori, dan lokasi penyimpanan agar mudah dipelajari oleh pengunjung.</p>
                    <a href="#koleksi" class="text-link">Mulai menjelajah →</a>
                </div>
            </div>
        </div>
    </section>
@endsection
