<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FeedbackController extends Controller
{
    /**
     * Menyimpan saran, kritik, atau laporan kendala dari pengguna.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kategori' => ['required', 'in:saran,kritik,bug'],
            'pesan' => ['required', 'string', 'min:5', 'max:2000'],
            'halaman' => ['nullable', 'string', 'max:255'],
        ], [
            'kategori.required' => 'Kategori masukan wajib dipilih.',
            'kategori.in' => 'Kategori masukan tidak valid.',
            'pesan.required' => 'Isi saran atau kritik wajib ditulis.',
            'pesan.min' => 'Masukan minimal 5 karakter agar lebih jelas.',
            'pesan.max' => 'Masukan maksimal 2000 karakter.',
        ]);

        Feedback::create([
            'user_id' => Auth::id(),
            'kategori' => $validated['kategori'],
            'pesan' => trim($validated['pesan']),
            'halaman' => $validated['halaman'] ?? null,
            'status' => 'baru',
        ]);

        return back()->with('success', 'Terima kasih atas masukan Anda! Kami sangat menghargainya.');
    }
}
