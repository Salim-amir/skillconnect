<?php

use App\Http\Controllers\Admin\FeedbackController as AdminFeedbackController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\PenggunaController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\SocialiteController;
use App\Http\Controllers\User\PaymentController;
use App\Http\Controllers\User\ProfileSkillController;
use App\Http\Controllers\User\ProjectChatController;
use App\Http\Controllers\User\ProyekController;
use App\Http\Controllers\User\TaskController;
use App\Models\Project;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// ===================== PUBLIC / GUEST ROUTES =====================

Route::get('/', function () {
    return view('shared.welcome');
})->name('welcome');

// Halaman Form Login Khusus
Route::get('/login', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    // Hapus memori intended URL agar tidak looping saat login gagal
    session()->forget('url.intended');
    session()->reflash();
    $role = request('role');

    return redirect('/'.($role ? '?role='.$role : '').'#masuk');
})->name('login');

Route::post('/login', [AuthController::class, 'login']);

// Halaman Register
Route::get('/register', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    session()->forget('url.intended');
    session()->reflash();
    $role = request('role');

    return redirect('/'.($role ? '?role='.$role : '').'#daftar');
})->name('register');

// Proses POST register diarahkan ke AuthController::register
Route::post('/register', [AuthController::class, 'register']);

// OAuth Google SSO (Mendukung query parameter ?role=member atau ?role=creator)
Route::get('/auth/google', [SocialiteController::class, 'redirectToGoogle'])->name('google.login');
Route::get('/auth/google/callback', [SocialiteController::class, 'handleGoogleCallback']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ===================== EMAIL VERIFICATION ROUTES =====================
Route::get('/email/verify-otp', [AuthController::class, 'showOtpVerificationForm'])->name('verification.otp.form');
Route::post('/email/verify-otp', [AuthController::class, 'verifyOtp'])->name('verification.otp.verify');
Route::post('/email/resend-otp', [AuthController::class, 'resendOtp'])
    ->middleware(['throttle:6,1'])
    ->name('verification.otp.resend');

Route::get('/email/verify/{id}/{hash}', [AuthController::class, 'verifyEmail'])
    ->middleware(['signed'])
    ->name('verification.verify');

Route::post('/email/verification-notification', [AuthController::class, 'resendVerification'])
    ->middleware(['throttle:6,1'])
    ->name('verification.send');

// ===================== PASSWORD RESET ROUTES =====================
Route::get('/forgot-password', function () {
    return redirect('/#lupa-sandi');
})->name('password.request');

Route::post('/forgot-password', [AuthController::class, 'sendResetLinkEmail'])->name('password.email');

Route::get('/reset-password', function (Request $request) {
    if ($request->filled('token')) {
        return redirect()->route('password.reset', [
            'token' => $request->token,
            'email' => $request->email,
        ]);
    }

    return redirect()->route('password.request');
});

Route::get('/reset-password/{token}', [AuthController::class, 'showResetPasswordForm'])->name('password.reset');

Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

// ===================== SHARED AUTH ROUTES =====================

Route::middleware('auth')->group(function () {

    // Dashboard Sentral: Otomatis membagi tampilan Admin / Creator / Member
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Masukan Pengguna (Saran, Kritik, & Kendala)
    Route::post('/masukan', [FeedbackController::class, 'store'])->name('feedback.store');

});

// ===================== ADMIN ROUTES =====================

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/pengguna', [PenggunaController::class, 'index'])->name('pengguna');

    Route::post('/pengguna', [PenggunaController::class, 'store'])->name('pengguna.store');
    Route::put('/pengguna/{id}', [PenggunaController::class, 'update'])->name('pengguna.update');
    Route::delete('/pengguna/{id}', [PenggunaController::class, 'destroy'])->name('pengguna.destroy');
    Route::post('/notifikasi-pendaftaran/read', [PenggunaController::class, 'markRegistrationsRead'])->name('notifications.read');

    Route::get('/proyek', function () {
        $projects = Project::with('creator')->latest()->get();
        $totalProjects = $projects->count();
        $mencariTim = $projects->where('status_project', 'Mencari Tim')->count();
        $berjalan = $projects->where('status_project', 'Berjalan')->count();
        $selesai = $projects->where('status_project', 'Selesai')->count();

        return view('admin.proyek', compact('projects', 'totalProjects', 'mencariTim', 'berjalan', 'selesai'));
    })->name('proyek');

    Route::get('/transaksi', function () {
        $allTransactions = Transaction::with(['project.members', 'user'])->latest()->get();
        $totalTransactions = $allTransactions->count();
        $totalLunas = $allTransactions->where('status_pembayaran', 'lunas')->count();
        $totalPending = $allTransactions->where('status_pembayaran', 'pending')->count();
        $totalBatal = $allTransactions->whereNotIn('status_pembayaran', ['lunas', 'pending'])->count();
        $nominalLunas = $allTransactions->where('status_pembayaran', 'lunas')->sum('jumlah_fee');
        $nominalPending = $allTransactions->where('status_pembayaran', 'pending')->sum('jumlah_fee');
        $transactions = Transaction::with(['project.members', 'user'])->latest()->paginate(8)->withQueryString();

        return view('admin.transaksi', compact(
            'transactions',
            'allTransactions',
            'totalTransactions',
            'totalLunas',
            'totalPending',
            'totalBatal',
            'nominalLunas',
            'nominalPending'
        ));
    })->name('transaksi');

    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan');

    Route::get('/masukan', [AdminFeedbackController::class, 'index'])->name('feedback');
    Route::patch('/masukan/{id}', [AdminFeedbackController::class, 'updateStatus'])->name('feedback.update');
    Route::delete('/masukan/{id}', [AdminFeedbackController::class, 'destroy'])->name('feedback.destroy');

});

// ===================== USER ROUTES =====================

Route::middleware('auth')->group(function () {

    // Kelola Profile & Skill
    Route::get('/profile-skill', [ProfileSkillController::class, 'index'])->name('profile.skill');
    Route::post('/profile-skill', [ProfileSkillController::class, 'update'])->name('profile.skill.update');
    Route::post('/profile-skill/add-skill', [ProfileSkillController::class, 'addSkill'])->name('profile.skill.add');
    Route::delete('/profile-skill/remove-skill/{skillId}', [ProfileSkillController::class, 'removeSkill'])->name('profile.skill.remove');

    // Proyek & Kandidat
    Route::get('/proyek', [ProyekController::class, 'index'])->name('proyek');
    Route::get('/proyek/buat', [ProyekController::class, 'create'])->name('proyek.create');
    Route::post('/proyek/buat', [ProyekController::class, 'store'])->name('proyek.store');
    Route::get('/proyek/riwayat', [ProyekController::class, 'riwayat'])->name('proyek.riwayat');
    Route::get('/proyek/{id}', [ProyekController::class, 'show'])->name('proyek.detail');
    Route::post('/proyek/{id}/apply', [ProyekController::class, 'apply'])->name('proyek.apply');
    Route::post('/proyek/{id}/kandidat/{applicationId}', [ProyekController::class, 'updateCandidateStatus'])->name('proyek.kandidat.status');
    Route::post('/proyek/{id}/undang', [ProyekController::class, 'inviteCandidate'])->name('proyek.undang');
    Route::post('/proyek/{id}/terima-undangan', [ProyekController::class, 'acceptInvitation'])->name('proyek.terima.undangan');
    Route::delete('/proyek/{id}/anggota/{memberId}', [ProyekController::class, 'removeMember'])->name('proyek.anggota.remove');

    // MOD-08: Task Board & Upload Bukti Kerja
    Route::get('/proyek/{id}/tasks', [TaskController::class, 'index'])->name('proyek.tasks');
    Route::post('/proyek/{id}/tasks', [TaskController::class, 'store'])->name('proyek.tasks.store');
    Route::put('/proyek/{id}/tasks/{taskId}/status', [TaskController::class, 'updateStatus'])->name('proyek.tasks.status');
    Route::post('/proyek/{id}/tasks/{taskId}/bukti', [TaskController::class, 'uploadBukti'])->name('proyek.tasks.bukti');
    Route::post('/proyek/{id}/tasks/{taskId}/revisi', [TaskController::class, 'addRevision'])->name('proyek.tasks.revisi');

    // MOD-09: Evaluasi Anggota Tim oleh Creator
    Route::post('/proyek/{id}/evaluasi/{memberId}', [TaskController::class, 'evaluateMember'])->name('proyek.evaluasi');

    // Kolaborasi Tim: Sumber Daya & Tautan Tim (GitHub, Figma, Live Demo, Docs)
    Route::post('/proyek/{id}/links', [ProjectChatController::class, 'updateLinks'])->name('proyek.links.update');

    // Kolaborasi Tim: Ruang Diskusi Proyek (Team Chat)
    Route::get('/proyek/{id}/messages', [ProjectChatController::class, 'getMessages'])->name('proyek.messages');
    Route::post('/proyek/{id}/messages', [ProjectChatController::class, 'sendMessage'])->name('proyek.messages.send');

    // Kolaborasi Tim: Diskusi/Komentar pada Task
    Route::get('/proyek/{id}/tasks/{taskId}/comments', [TaskController::class, 'getComments'])->name('proyek.tasks.comments');
    Route::post('/proyek/{id}/tasks/{taskId}/comments', [TaskController::class, 'storeComment'])->name('proyek.tasks.comments.store');

    // Integrasi Pembayaran Dana Proyek via Midtrans (Full Escrow Opsi A)
    Route::post('/proyek/{id}/bayar', [PaymentController::class, 'initiate'])->name('proyek.bayar');
    Route::get('/proyek/{id}/bayar/status', [PaymentController::class, 'checkStatus'])->name('proyek.bayar.status');
    Route::post('/proyek/{id}/bayar/sync', [PaymentController::class, 'syncStatus'])->name('proyek.bayar.sync');

    // Penyelesaian Proyek & Pencairan Fee Escrow ke Member
    Route::post('/proyek/{id}/selesaikan', [ProyekController::class, 'completeProject'])->name('proyek.selesaikan');

});

// Webhook Midtrans (HTTP Notification dari server Midtrans)
Route::post('/midtrans/callback', [PaymentController::class, 'webhook'])->name('midtrans.webhook');

// ===================== ROOT ALIAS: /pengguna =====================
// Halaman http://127.0.0.1:8000/pengguna menampilkan data seluruh pengguna
// (nama, role, dan alamat email) beserta aksi CRUD.

Route::middleware(['auth', 'admin'])->group(function () {

    Route::get('/pengguna', [PenggunaController::class, 'index'])->name('pengguna');

    Route::post('/pengguna', [PenggunaController::class, 'store'])->name('pengguna.store');
    Route::put('/pengguna/{id}', [PenggunaController::class, 'update'])->name('pengguna.update');
    Route::delete('/pengguna/{id}', [PenggunaController::class, 'destroy'])->name('pengguna.destroy');
    Route::post('/notifikasi-pendaftaran/read', [PenggunaController::class, 'markRegistrationsRead'])->name('notifications.read');

});

// Fallback penyajian file bukti kerja (jika storage:link belum dibuat di sistem operasi Windows)
Route::get('/storage/bukti-kerja/{filename}', function ($filename) {
    $path = storage_path('app/public/bukti-kerja/'.$filename);
    if (! file_exists($path)) {
        abort(404);
    }

    return response()->file($path);
})->name('storage.bukti');

// ===================== ROOT ALIAS: /laporan =====================
// Halaman http://127.0.0.1:8000/laporan menampilkan laporan data pengguna
// (beserta skill) dan data proyek (berjalan, selesai, dan berhasil).

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan');
});

// ===================== ROOT ALIAS: /transaksi =====================
Route::middleware(['auth', 'admin'])->get('/transaksi', function () {
    $allTransactions = Transaction::with(['project.members', 'user'])->latest()->get();
    $totalTransactions = $allTransactions->count();
    $totalLunas = $allTransactions->where('status_pembayaran', 'lunas')->count();
    $totalPending = $allTransactions->where('status_pembayaran', 'pending')->count();
    $totalBatal = $allTransactions->whereNotIn('status_pembayaran', ['lunas', 'pending'])->count();
    $nominalLunas = $allTransactions->where('status_pembayaran', 'lunas')->sum('jumlah_fee');
    $nominalPending = $allTransactions->where('status_pembayaran', 'pending')->sum('jumlah_fee');
    $transactions = Transaction::with(['project.members', 'user'])->latest()->paginate(8)->withQueryString();

    return view('admin.transaksi', compact(
        'transactions',
        'allTransactions',
        'totalTransactions',
        'totalLunas',
        'totalPending',
        'totalBatal',
        'nominalLunas',
        'nominalPending'
    ));
})->name('transaksi');
