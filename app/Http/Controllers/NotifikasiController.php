<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;

class NotifikasiController extends Controller
{
    public function index()
    {
        $data = auth()->user()->notifikasi()->latest()->paginate(15);

        return view('notifikasi.index', ['notifikasi' => $data]);
    }

    public function baca(Notifikasi $notifikasi)
    {
        abort_unless($notifikasi->user_id === auth()->id(), 403);

        if (! $notifikasi->dibaca_at) {
            $notifikasi->update(['dibaca_at' => now()]);
        }

        return $notifikasi->url ? redirect($notifikasi->url) : redirect()->route('notifikasi.index');
    }

    public function bacaSemua()
    {
        auth()->user()->notifikasi()->whereNull('dibaca_at')->update(['dibaca_at' => now()]);

        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }
}
