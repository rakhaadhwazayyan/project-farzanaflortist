<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Produk;
use App\Models\ProdukFoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProdukController extends Controller
{
    protected function rules(bool $baru = true): array
    {
        return [
            'kategori_id' => 'required|exists:kategori,id',
            'nama' => 'required|string|max:150',
            'jenis' => 'required|string|max:100',
            'desain' => 'required|string|max:255',
            'ukuran' => 'required|string|max:100',
            'harga' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string|max:2000',
            'aktif' => 'nullable|boolean',
            'foto' => ($baru ? 'required' : 'nullable').'|image|max:4096',
            'galeri' => 'nullable|array|max:10',
            'galeri.*' => 'image|max:4096',
        ];
    }

    protected function slugUnik(string $nama, ?int $abaikanId = null): string
    {
        $dasar = Str::slug($nama);
        $slug = $dasar;
        $i = 2;

        while (Produk::where('slug', $slug)->when($abaikanId, fn ($q) => $q->where('id', '!=', $abaikanId))->exists()) {
            $slug = $dasar.'-'.$i++;
        }

        return $slug;
    }

    protected function hapusBerkas(?string $path): void
    {
        if ($path && ! str_starts_with($path, 'img/')) {
            Storage::disk('public')->delete($path);
        }
    }

    public function index(Request $request)
    {
        $query = Produk::with('kategori')->latest();

        if ($q = trim((string) $request->q)) {
            $query->where('nama', 'like', "%{$q}%");
        }

        $data['dataProduk'] = $query->paginate(10)->withQueryString();

        return view('admin.produk.index', $data);
    }

    public function create()
    {
        return view('admin.produk.create', ['kategoriList' => Kategori::orderBy('nama')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(true));

        $data['slug'] = $this->slugUnik($data['nama']);
        $data['aktif'] = $request->boolean('aktif');
        $data['foto'] = $request->file('foto')->store('produk', 'public');

        $produk = Produk::create(collect($data)->except('galeri')->all());

        // foto utama ikut menjadi bagian galeri
        ProdukFoto::create(['produk_id' => $produk->id, 'path' => $data['foto'], 'keterangan' => $produk->nama]);

        foreach ($request->file('galeri', []) as $berkas) {
            ProdukFoto::create([
                'produk_id' => $produk->id,
                'path' => $berkas->store('produk', 'public'),
                'keterangan' => $produk->nama,
            ]);
        }

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function show(Produk $produk)
    {
        return redirect()->route('admin.produk.edit', $produk);
    }

    public function edit(Produk $produk)
    {
        $produk->load('fotos');

        return view('admin.produk.edit', [
            'dataProduk' => $produk,
            'kategoriList' => Kategori::orderBy('nama')->get(),
        ]);
    }

    public function update(Request $request, Produk $produk)
    {
        $data = $request->validate($this->rules(false));

        $data['slug'] = $this->slugUnik($data['nama'], $produk->id);
        $data['aktif'] = $request->boolean('aktif');

        if ($request->hasFile('foto')) {
            $this->hapusBerkas($produk->foto);
            $data['foto'] = $request->file('foto')->store('produk', 'public');
            ProdukFoto::create(['produk_id' => $produk->id, 'path' => $data['foto'], 'keterangan' => $produk->nama]);
        } else {
            unset($data['foto']);
        }

        $produk->update(collect($data)->except('galeri')->all());

        foreach ($request->file('galeri', []) as $berkas) {
            ProdukFoto::create([
                'produk_id' => $produk->id,
                'path' => $berkas->store('produk', 'public'),
                'keterangan' => $produk->nama,
            ]);
        }

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Produk $produk)
    {
        foreach ($produk->fotos as $foto) {
            $this->hapusBerkas($foto->path);
        }
        $this->hapusBerkas($produk->foto);

        $produk->delete();

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil dihapus.');
    }

    public function hapusFoto(ProdukFoto $foto)
    {
        $produkId = $foto->produk_id;
        $this->hapusBerkas($foto->path);
        $foto->delete();

        return redirect()->route('admin.produk.edit', $produkId)->with('success', 'Foto galeri dihapus.');
    }
}
