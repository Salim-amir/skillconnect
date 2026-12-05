<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    /**
     * Menampilkan daftar masukan (saran, kritik, dan laporan bug) dari pengguna.
     */
    public function index(Request $request): View
    {
        $kategori = trim((string) $request->query('kategori', ''));
        $status = trim((string) $request->query('status', ''));
        $search = trim((string) $request->query('search', ''));

        $feedbacks = Feedback::with('user')
            ->when(in_array($kategori, ['saran', 'kritik', 'bug'], true), function ($query) use ($kategori) {
                $query->where('kategori', $kategori);
            })
            ->when(in_array($status, ['baru', 'dibaca', 'selesai'], true), function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('pesan', 'like', '%'.$search.'%')
                        ->orWhere('halaman', 'like', '%'.$search.'%')
                        ->orWhereHas('user', function ($userQuery) use ($search) {
                            $userQuery->where('name', 'like', '%'.$search.'%')
                                ->orWhere('email', 'like', '%'.$search.'%');
                        });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalFeedback = Feedback::count();
        $baruCount = Feedback::where('status', 'baru')->count();
        $saranCount = Feedback::where('kategori', 'saran')->count();
        $kritikCount = Feedback::where('kategori', 'kritik')->count();
        $bugCount = Feedback::where('kategori', 'bug')->count();

        return view('admin.feedback', compact(
            'feedbacks',
            'kategori',
            'status',
            'search',
            'totalFeedback',
            'baruCount',
            'saranCount',
            'kritikCount',
            'bugCount'
        ));
    }

    /**
     * Memperbarui status atau catatan tindak lanjut masukan.
     */
    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $feedback = Feedback::findOrFail($id);

        $validated = $request->validate([
            'status' => ['required', 'in:baru,dibaca,selesai'],
            'catatan_admin' => ['nullable', 'string', 'max:1000'],
        ], [
            'status.required' => 'Status masukan wajib dipilih.',
            'status.in' => 'Status masukan tidak valid.',
            'catatan_admin.max' => 'Catatan admin maksimal 1000 karakter.',
        ]);

        $feedback->update([
            'status' => $validated['status'],
            'catatan_admin' => isset($validated['catatan_admin']) ? trim($validated['catatan_admin']) : $feedback->catatan_admin,
        ]);

        return back()->with('success', 'Status masukan berhasil diperbarui.');
    }

    /**
     * Menghapus masukan pengguna.
     */
    public function destroy(int $id): RedirectResponse
    {
        $feedback = Feedback::findOrFail($id);
        $feedback->delete();

        return back()->with('success', 'Masukan berhasil dihapus.');
    }
}
