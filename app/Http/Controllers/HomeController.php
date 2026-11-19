<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    // Halaman depan katalog buku
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');   // tersedia / habis
        $sort   = $request->input('sort');     // judul / tahun / stok

        // Daftar penerbit untuk dropdown (ini yang bikin error sebelumnya)
        $penerbit = Buku::select('penerbit')
            ->distinct()
            ->orderBy('penerbit', 'asc')
            ->pluck('penerbit');

        $buku = Buku::query()
            // Pencarian judul / penulis
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('judul', 'like', "%{$search}%")
                      ->orWhere('penulis', 'like', "%{$search}%");
                });
            })
            // Filter penerbit
            ->when($request->filled('penerbit'), function ($query) use ($request) {
                $query->where('penerbit', $request->penerbit);
            })
            // Filter ketersediaan stok
            ->when($status === 'tersedia', fn ($query) => $query->where('stok', '>', 0))
            ->when($status === 'habis', fn ($query) => $query->where('stok', '=', 0))
            // Pengurutan
            ->when($sort === 'judul', fn ($query) => $query->orderBy('judul', 'asc'))
            ->when($sort === 'tahun', fn ($query) => $query->orderBy('tahun_terbit', 'desc'))
            ->when($sort === 'stok',  fn ($query) => $query->orderBy('stok', 'desc'))
            ->when(! in_array($sort, ['judul', 'tahun', 'stok']), fn ($query) => $query->latest())
            ->paginate(5)
            ->withQueryString();

        return view('home', compact('buku', 'penerbit', 'search'));
    }

    // Detail buku untuk publik
    public function show($id)
    {
        $buku = Buku::findOrFail($id);

        return view('home_show', compact('buku'));
    }
}