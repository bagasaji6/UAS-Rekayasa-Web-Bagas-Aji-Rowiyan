@extends('layouts.app')

@section('title', 'Kelola Koleksi | Museum Nusantara')

@section('content')
    <section class="admin-section">
        <div class="container">
            <div class="admin-header">
                <div>
                    <span class="eyebrow dark">Dashboard Admin</span>
                    <h1>Kelola Koleksi Museum</h1>
                    <p>Tambah, ubah, hapus, dan ekspor data koleksi museum.</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('koleksi.export-pdf') }}" class="btn btn-outline-dark">Export PDF</a>
                    <a href="{{ route('koleksi.create') }}" class="btn btn-gold">+ Tambah Koleksi</a>
                </div>
            </div>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="admin-card">
                <div class="table-responsive">
                    <table id="koleksiTable" class="table align-middle">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Gambar</th>
                                <th>Nama Koleksi</th>
                                <th>Tahun</th>
                                <th>Kategori</th>
                                <th>Lokasi</th>
                                <th>Asal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($koleksi as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <img class="table-thumb" src="{{ \Illuminate\Support\Str::startsWith($item->gambar, 'http') ? $item->gambar : route('media.file', ['path' => $item->gambar]) }}" alt="{{ $item->nama_koleksi }}">
                                    </td>
                                    <td><strong>{{ $item->nama_koleksi }}</strong></td>
                                    <td>{{ $item->tahun }}</td>
                                    <td><span class="category-pill">{{ $item->kategori }}</span></td>
                                    <td>{{ $item->lokasi_penyimpanan }}</td>
                                    <td>{{ $item->asal_koleksi }}</td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('koleksi.edit', $item) }}" class="btn btn-sm btn-outline-dark">Edit</a>
                                            <form method="POST" action="{{ route('koleksi.destroy', $item) }}" onsubmit="return confirm('Hapus koleksi ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>
    <link href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            new DataTable('#koleksiTable', {
                pageLength: 10,
                language: { url: 'https://cdn.datatables.net/plug-ins/2.1.8/i18n/id.json' }
            });
        });
    </script>
@endpush
