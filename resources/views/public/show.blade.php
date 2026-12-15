@extends('layouts.app')

@section('title', $koleksi->nama_koleksi . ' | Museum Nusantara')

@section('content')
    <section class="detail-hero">
        <div class="container">
            <a href="{{ route('home') }}#koleksi" class="back-link">← Kembali ke koleksi</a>
            <div class="row g-5 align-items-center">
                <div class="col-lg-6">
                    <div class="detail-image">
                        <img src="{{ \Illuminate\Support\Str::startsWith($koleksi->gambar, 'http') ? $koleksi->gambar : route('media.file', ['path' => $koleksi->gambar]) }}" alt="{{ $koleksi->nama_koleksi }}">
                    </div>
                </div>
                <div class="col-lg-6">
                    <span class="eyebrow dark">{{ $koleksi->kategori }}</span>
                    <h1>{{ $koleksi->nama_koleksi }}</h1>
                    <p class="lead">{{ $koleksi->deskripsi }}</p>
                    <dl class="detail-list">
                        <div><dt>Tahun</dt><dd>{{ $koleksi->tahun }}</dd></div>
                        <div><dt>Asal Koleksi</dt><dd>{{ $koleksi->asal_koleksi }}</dd></div>
                        <div><dt>Lokasi Penyimpanan</dt><dd>{{ $koleksi->lokasi_penyimpanan }}</dd></div>
                    </dl>
                </div>
            </div>
        </div>
    </section>

    @if ($related->isNotEmpty())
        <section class="section-space bg-cream">
            <div class="container">
                <h2 class="mb-4">Koleksi Serupa</h2>
                <div class="row g-4">
                    @foreach ($related as $item)
                        <div class="col-md-4">
                            <a class="mini-card" href="{{ route('koleksi.show', $item) }}">
                                <img src="{{ \Illuminate\Support\Str::startsWith($item->gambar, 'http') ? $item->gambar : route('media.file', ['path' => $item->gambar]) }}" alt="{{ $item->nama_koleksi }}">
                                <div><small>{{ $item->kategori }}</small><h3>{{ $item->nama_koleksi }}</h3></div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
