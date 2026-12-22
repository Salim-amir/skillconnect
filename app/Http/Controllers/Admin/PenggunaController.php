<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\UserDeletionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class PenggunaController extends Controller
{
    /**
     * Menampilkan daftar pengguna dengan dukungan pencarian nama lengkap.
     */
    public function index(Request $request)
    {
        if (! $request->ajax() && auth()->check() && auth()->user()->role === 'admin') {
            /** @var User $admin */
            $admin = auth()->user();
            $admin->forceFill([
                'last_seen_registrations_at' => now(),
            ])->save();
        }

        $search = trim((string) $request->query('search', ''));
        $isSearchActive = mb_strlen($search) >= 3;

        $users = User::with('skills')
            ->withCount([
                'createdProjects',
                'joinedProjects',
                'createdProjects as active_paid_created_projects_count' => function ($query) {
                    $query->where('status_project', '!=', 'Selesai')
                        ->whereHas('transactions', function ($txQuery) {
                            $txQuery->where('status_pembayaran', 'lunas');
                        });
                },
            ])
            ->when($isSearchActive, function ($query) use ($search) {
                $query->where('name', 'like', '%'.$search.'%');
            })
            ->paginate(8)
            ->withQueryString();

        if ($request->ajax()) {
            return view('admin.partials.pengguna-table', compact('users', 'search', 'isSearchActive'));
        }

        return view('admin.pengguna', compact('users', 'search', 'isSearchActive'));
    }

    /**
     * Menyimpan pengguna baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'role' => 'required|in:admin,member,creator',
            'password' => 'required|string|min:8',
        ], [
            'name.required' => 'Nama wajib diisi.',
            'name.max' => 'Nama maksimal 255 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar.',
            'role.required' => 'Role wajib dipilih.',
            'role.in' => 'Role tidak valid.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal harus 8 karakter.',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('admin.pengguna')->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    /**
     * Memperbarui data pengguna.
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'role' => 'required|in:admin,member,creator',
        ], [
            'role.required' => 'Role wajib dipilih.',
            'role.in' => 'Role tidak valid.',
        ]);

        // Admin hanya boleh mengubah role pengguna
        $user->role = $validated['role'];
        $user->save();

        return redirect()->back()->with('success', 'Role pengguna berhasil diperbarui.');
    }

    /**
     * Menghapus pengguna beserta seluruh data proyek dan keanggotaan tim terkait.
     */
    public function destroy($id, UserDeletionService $userDeletionService)
    {
        $user = User::findOrFail($id);

        // Cegah admin menghapus akunnya sendiri atau akun berstatus Administrator
        if (auth()->check() && auth()->id() === $user->id) {
            return redirect()->route('admin.pengguna')->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        if (strtolower((string) $user->role) === 'admin') {
            return redirect()->route('admin.pengguna')->with('error', 'Akun dengan status Administrator tidak dapat dihapus.');
        }

        $activePaidProjectsCount = $userDeletionService->countActivePaidCreatedProjects($user);
        if ($activePaidProjectsCount > 0) {
            return redirect()->route('admin.pengguna')->with(
                'error',
                "Akun ini tidak dapat dihapus karena memiliki {$activePaidProjectsCount} proyek aktif yang sudah dibayar lunas dan belum selesai (sistem belum memiliki fitur refund)."
            );
        }

        try {
            $summary = $userDeletionService->delete($user);
        } catch (RuntimeException $e) {
            return redirect()->route('admin.pengguna')->with('error', $e->getMessage());
        }

        $details = [];
        if ($summary['deleted_projects'] > 0) {
            $details[] = "{$summary['deleted_projects']} proyek yang dibuat ikut dihapus";
        }
        if ($summary['removed_memberships'] > 0) {
            $details[] = "dikeluarkan dari {$summary['removed_memberships']} tim proyek";
        }
        if ($summary['reassigned_tasks'] > 0) {
            $details[] = "{$summary['reassigned_tasks']} task dialihkan ke Creator proyek";
        }

        $message = 'Pengguna berhasil dihapus.';
        if (! empty($details)) {
            $message = 'Pengguna berhasil dihapus ('.implode(', ', $details).').';
        }

        return redirect()->route('admin.pengguna')->with('success', $message);
    }

    /**
     * Menandai notifikasi pendaftaran pengguna baru sebagai sudah dibaca.
     */
    public function markRegistrationsRead(Request $request)
    {
        /** @var User|null $admin */
        $admin = auth()->user();
        if ($admin && $admin->role === 'admin') {
            $admin->forceFill([
                'last_seen_registrations_at' => now(),
            ])->save();
        }

        return redirect()->back()->with('success', 'Notifikasi pendaftaran pengguna baru telah ditandai sudah dibaca.');
    }
}
