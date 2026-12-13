<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'customer')->withCount('pesanan')->latest();

        if ($q = trim((string) $request->q)) {
            $query->where(fn ($w) => $w->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%")->orWhere('phone', 'like', "%{$q}%"));
        }

        $data['dataPelanggan'] = $query->paginate(10)->withQueryString();

        return view('admin.pelanggan.index', $data);
    }

    public function create()
    {
        return view('admin.pelanggan.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'phone' => 'nullable|string|max:25',
            'alamat' => 'nullable|string|max:500',
            'password' => 'required|string|min:6|confirmed',
        ]);

        User::create($data + ['role' => 'customer']);

        return redirect()->route('admin.pelanggan.index')->with('success', 'Pelanggan berhasil ditambahkan.');
    }

    public function show(User $pelanggan)
    {
        return redirect()->route('admin.pelanggan.edit', $pelanggan);
    }

    public function edit(User $pelanggan)
    {
        abort_unless($pelanggan->isCustomer(), 404);

        return view('admin.pelanggan.edit', ['dataPelanggan' => $pelanggan]);
    }

    public function update(Request $request, User $pelanggan)
    {
        abort_unless($pelanggan->isCustomer(), 404);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($pelanggan->id)],
            'phone' => 'nullable|string|max:25',
            'alamat' => 'nullable|string|max:500',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $pelanggan->update($data);

        return redirect()->route('admin.pelanggan.index')->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    public function destroy(User $pelanggan)
    {
        abort_unless($pelanggan->isCustomer(), 404);

        if ($pelanggan->pesanan()->exists()) {
            return back()->with('error', 'Pelanggan memiliki riwayat pesanan sehingga tidak dapat dihapus.');
        }

        $pelanggan->delete();

        return redirect()->route('admin.pelanggan.index')->with('success', 'Pelanggan berhasil dihapus.');
    }
}
