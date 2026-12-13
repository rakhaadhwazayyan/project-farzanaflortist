<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** CRUD akun pengelola (admin & owner) oleh owner. */
class StafController extends Controller
{
    public function index()
    {
        $data['dataStaf'] = User::whereIn('role', ['admin', 'owner'])->orderBy('role')->orderBy('name')->get();

        return view('owner.staf.index', $data);
    }

    public function create()
    {
        return view('owner.staf.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'phone' => 'nullable|string|max:25',
            'role' => 'required|in:admin,owner',
            'password' => 'required|string|min:6|confirmed',
        ]);

        User::create($data);

        return redirect()->route('owner.staf.index')->with('success', 'Akun berhasil ditambahkan.');
    }

    public function show(User $staf)
    {
        return redirect()->route('owner.staf.edit', $staf);
    }

    public function edit(User $staf)
    {
        abort_if($staf->isCustomer(), 404);

        return view('owner.staf.edit', ['dataStaf' => $staf]);
    }

    public function update(Request $request, User $staf)
    {
        abort_if($staf->isCustomer(), 404);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($staf->id)],
            'phone' => 'nullable|string|max:25',
            'role' => 'required|in:admin,owner',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        if (empty($data['password'])) {
            unset($data['password']);
        }

        // owner tidak boleh menurunkan perannya sendiri
        if ($staf->id === auth()->id()) {
            $data['role'] = $staf->role;
        }

        $staf->update($data);

        return redirect()->route('owner.staf.index')->with('success', 'Akun berhasil diperbarui.');
    }

    public function destroy(User $staf)
    {
        abort_if($staf->isCustomer(), 404);

        if ($staf->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $staf->delete();

        return redirect()->route('owner.staf.index')->with('success', 'Akun berhasil dihapus.');
    }
}
