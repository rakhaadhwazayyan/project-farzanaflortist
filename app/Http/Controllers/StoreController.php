<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use App\Models\ProdukFoto;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    /** Beranda */
    public function home()
    {
        $kategori = Kategori::withCount(['produk' => fn ($q) => $q->where('aktif', true)])->orderBy('nama')->get();
        $unggulan = Produk::aktif()->with('kategori')->latest()->take(8)->get();
        $galeri = ProdukFoto::with('produk')->latest()->take(6)->get();

        return view('store.home', compact('kategori', 'unggulan', 'galeri'));
    }

    /** ID-A1 & ID-A3: katalog dengan pencarian, kategori (kebutuhan acara), dan jenis */
    public function katalog(Request $request)
    {
        $query = Produk::aktif()->with('kategori');

        if ($q = trim((string) $request->q)) {
            $query->where(function ($w) use ($q) {
                $w->where('nama', 'like', "%{$q}%")
                    ->orWhere('desain', 'like', "%{$q}%")
                    ->orWhere('jenis', 'like', "%{$q}%")
                    ->orWhere('deskripsi', 'like', "%{$q}%");
            });
        }

        if ($request->filled('kategori')) {
            $query->whereHas('kategori', fn ($k) => $k->where('slug', $request->kategori));
        }

        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }

        match ($request->sort) {
            'termurah' => $query->orderBy('harga'),
            'termahal' => $query->orderByDesc('harga'),
            default => $query->latest(),
        };

        $produk = $query->paginate(9)->withQueryString();
        $kategori = Kategori::orderBy('nama')->get();
        $jenisList = Produk::aktif()->distinct()->orderBy('jenis')->pluck('jenis');

        return view('store.katalog', compact('produk', 'kategori', 'jenisList'));
    }

    /** ID-A2: detail produk */
    public function produk(Produk $produk)
    {
        abort_unless($produk->aktif, 404);

        $produk->load(['kategori', 'fotos']);
        $terkait = Produk::aktif()
            ->where('kategori_id', $produk->kategori_id)
            ->where('id', '!=', $produk->id)
            ->take(4)->get();

        return view('store.produk', compact('produk', 'terkait'));
    }

    /** ID-A4: galeri foto */
    public function galeri(Request $request)
    {
        $query = ProdukFoto::with('produk.kategori')->whereHas('produk', fn ($p) => $p->where('aktif', true));

        if ($request->filled('kategori')) {
            $query->whereHas('produk.kategori', fn ($k) => $k->where('slug', $request->kategori));
        }

        $foto = $query->latest()->paginate(12)->withQueryString();
        $kategori = Kategori::orderBy('nama')->get();

        return view('store.galeri', compact('foto', 'kategori'));
    }
}
