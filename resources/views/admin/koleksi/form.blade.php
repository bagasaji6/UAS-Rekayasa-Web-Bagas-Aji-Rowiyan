@extends('layouts.app')

@section('title', ($koleksi->exists ? 'Edit' : 'Tambah') . ' Koleksi | Museum Nusantara')

@section('content')
    <section class="admin-section">
        <div class="container">
            <a href="{{ route('koleksi.index') }}" class="back-link">← Kembali ke daftar</a>
            <div class="form-card">
                <div class="form-card-header">
                    <span class="eyebrow dark">{{ $koleksi->exists ? 'Perbarui Data' : 'Data Baru' }}</span>
                    <h1>{{ $koleksi->exists ? 'Edit Koleksi' : 'Tambah Koleksi' }}</h1>
                    <p>Lengkapi seluruh kolom wajib dengan data yang akurat.</p>
                </div>

                <form method="POST" action="{{ $koleksi->exists ? route('koleksi.update', $koleksi) : route('koleksi.store') }}" enctype="multipart/form-data">
                    @csrf
                    @if ($koleksi->exists) @method('PUT') @endif

                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label" for="nama_koleksi">Nama Koleksi <span>*</span></label>
                            <input id="nama_koleksi" type="text" name="nama_koleksi" value="{{ old('nama_koleksi', $koleksi->nama_koleksi) }}"
                                   class="form-control @error('nama_koleksi') is-invalid @enderror" required>
                            @error('nama_koleksi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label" for="tahun">Tahun <span>*</span></label>
                            <input id="tahun" type="number" name="tahun" value="{{ old('tahun', $koleksi->tahun) }}"
                                   class="form-control @error('tahun') is-invalid @enderror" min="1" max="{{ now()->year }}" required>
                            @error('tahun')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label" for="kategori">Kategori <span>*</span></label>
                            <input id="kategori" type="text" name="kategori" value="{{ old('kategori', $koleksi->kategori) }}"
                                   class="form-control @error('kategori') is-invalid @enderror" placeholder="Arkeologi" required>
                            @error('kategori')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="lokasi_penyimpanan">Lokasi Penyimpanan <span>*</span></label>
                            <input id="lokasi_penyimpanan" type="text" name="lokasi_penyimpanan" value="{{ old('lokasi_penyimpanan', $koleksi->lokasi_penyimpanan) }}"
                                   class="form-control @error('lokasi_penyimpanan') is-invalid @enderror" required>
                            @error('lokasi_penyimpanan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="asal_koleksi">Asal Koleksi <span>*</span></label>
                            <input id="asal_koleksi" type="text" name="asal_koleksi" value="{{ old('asal_koleksi', $koleksi->asal_koleksi) }}"
                                   class="form-control @error('asal_koleksi') is-invalid @enderror" required>
                            @error('asal_koleksi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="deskripsi">Deskripsi <span>*</span></label>
                            <textarea id="deskripsi" name="deskripsi" rows="5"
                                      class="form-control @error('deskripsi') is-invalid @enderror" required>{{ old('deskripsi', $koleksi->deskripsi) }}</textarea>
                            @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="gambar">Gambar {{ $koleksi->exists ? '' : '<span>*</span>' }}</label>
                            <input id="gambar" type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp"
                                   class="form-control @error('gambar') is-invalid @enderror" {{ $koleksi->exists ? '' : 'required' }}>
                            <div class="form-text">Format JPG, PNG, atau WEBP. Maksimal 2 MB.</div>
                            @error('gambar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            @if ($koleksi->exists)
                                <img class="form-preview mt-3" src="{{ \Illuminate\Support\Str::startsWith($koleksi->gambar, 'http') ? $koleksi->gambar : route('media.file', ['path' => $koleksi->gambar]) }}" alt="Preview gambar saat ini">
                            @endif
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-5">
                        <a href="{{ route('koleksi.index') }}" class="btn btn-outline-dark">Batal</a>
                        <button type="submit" class="btn btn-gold">{{ $koleksi->exists ? 'Simpan Perubahan' : 'Tambah Koleksi' }}</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
