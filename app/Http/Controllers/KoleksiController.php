<?php

namespace App\Http\Controllers;

use App\Models\Koleksi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class KoleksiController extends Controller
{
    public function home()
    {
        $koleksi = Koleksi::latest()->take(6)->get();

        return view('public.home', compact('koleksi'));
    }

    public function publicShow(Koleksi $koleksi)
    {
        $related = Koleksi::where('kategori', $koleksi->kategori)
            ->whereKeyNot($koleksi->getKey())
            ->take(3)
            ->get();

        return view('public.show', compact('koleksi', 'related'));
    }

    public function index()
    {
        $koleksi = Koleksi::latest()->get();

        return view('admin.koleksi.index', compact('koleksi'));
    }

    public function create()
    {
        return view('admin.koleksi.form', ['koleksi' => new Koleksi]);
    }

    public function store(Request $request)
    {
        $data = $this->validatedData($request);
        $data['gambar'] = $request->file('gambar')->store('koleksi', 'public');

        Koleksi::create($data);

        return redirect()->route('koleksi.index')->with('success', 'Data koleksi berhasil ditambahkan.');
    }

    public function edit(Koleksi $koleksi)
    {
        return view('admin.koleksi.form', compact('koleksi'));
    }

    public function update(Request $request, Koleksi $koleksi)
    {
        $data = $this->validatedData($request, false);

        if ($request->hasFile('gambar')) {
            Storage::disk('public')->delete($koleksi->gambar);
            $data['gambar'] = $request->file('gambar')->store('koleksi', 'public');
        }

        $koleksi->update($data);

        return redirect()->route('koleksi.index')->with('success', 'Data koleksi berhasil diperbarui.');
    }

    public function destroy(Koleksi $koleksi)
    {
        Storage::disk('public')->delete($koleksi->gambar);
        $koleksi->delete();

        return redirect()->route('koleksi.index')->with('success', 'Data koleksi berhasil dihapus.');
    }

    public function exportPdf()
    {
        $koleksi = Koleksi::orderBy('nama_koleksi')->get();
        $pdf = Pdf::loadView('pdf.koleksi', compact('koleksi'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-koleksi-museum.pdf');
    }

    private function validatedData(Request $request, bool $imageRequired = true): array
    {
        return $request->validate([
            'gambar' => [
                Rule::requiredIf($imageRequired),
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
            'nama_koleksi' => ['required', 'string', 'max:120'],
            'tahun' => ['required', 'integer', 'min:1', 'max:'.now()->year],
            'kategori' => ['required', 'string', 'max:80'],
            'lokasi_penyimpanan' => ['required', 'string', 'max:150'],
            'asal_koleksi' => ['required', 'string', 'max:150'],
            'deskripsi' => ['required', 'string', 'max:2000'],
        ]);
    }
}
