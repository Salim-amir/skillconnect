<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Masukan Pengguna - SkillConnect Admin</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700&family=Nunito:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
:root {
    --bg: #ffffff;
    --ink: #0a0a0a;
    --mute: #525252;
    --secondary: #7000ff;
    box-sizing: border-box;
}
* { box-sizing: border-box; margin: 0; padding: 0; }
body {
    background: linear-gradient(180deg, #eef0ff, #f4f1ff 50%, #eaf1ff);
    color: var(--ink);
    font-family: 'Nunito', system-ui, sans-serif;
    line-height: 1.6;
    overflow-x: hidden;
    display: flex;
    min-height: 100vh;
}
a { color: inherit; text-decoration: none; }
.main-content {
    flex: 1;
    margin-left: 88px;
    padding: 30px 40px;
    display: flex;
    flex-direction: column;
}
.top-bar {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    margin-bottom: 30px;
}
.page-header {
    margin-bottom: 24px;
}
.page-title {
    font-family: 'Fredoka', sans-serif;
    font-size: 28px;
    color: #1c2766;
}
.page-desc {
    color: #6b7280;
    font-size: 14px;
    margin-top: 4px;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    margin-bottom: 24px;
}
.stat-card {
    background: #fff;
    border: 1.5px solid #e0e3fa;
    border-radius: 16px;
    padding: 20px 22px;
    text-align: center;
    box-shadow: 0 4px 20px -10px rgba(80, 70, 200, .15);
}
.stat-number {
    font-family: 'Fredoka', sans-serif;
    font-size: 34px;
    font-weight: 700;
    line-height: 1;
    margin-bottom: 6px;
}
.stat-label {
    font-size: 13px;
    color: #6b7280;
    font-weight: 600;
}
.stat-card.total .stat-number { color: #2b3a8f; }
.stat-card.baru .stat-number { color: #e11d48; }
.stat-card.saran .stat-number { color: #7b6cf6; }
.stat-card.kritik .stat-number { color: #d97706; }

.filter-bar {
    display: flex;
    gap: 10px;
    margin-bottom: 18px;
    flex-wrap: wrap;
    align-items: center;
}
.filter-bar input,
.filter-bar select {
    padding: 10px 14px;
    border-radius: 10px;
    border: 1.5px solid #dde0f5;
    font-family: 'Nunito', sans-serif;
    font-size: 13.5px;
    background: #fff;
    color: #1c2766;
    outline: none;
}
.filter-bar input {
    flex: 1;
    min-width: 220px;
}
.filter-bar input:focus,
.filter-bar select:focus {
    border-color: #7b6cf6;
}
.btn-filter {
    padding: 10px 18px;
    border-radius: 10px;
    background: linear-gradient(90deg, #2b3a8f, #7b6cf6);
    color: #fff;
    font-weight: 700;
    font-size: 13.5px;
    border: none;
    cursor: pointer;
    font-family: inherit;
}
.btn-reset {
    padding: 10px 14px;
    border-radius: 10px;
    background: #fff;
    color: #4b5686;
    border: 1.5px solid #dde0f5;
    font-weight: 700;
    font-size: 13px;
}

.feedback-list {
    display: flex;
    flex-direction: column;
    gap: 14px;
}
.fb-card {
    background: #fff;
    border: 1.5px solid #e0e3fa;
    border-radius: 18px;
    padding: 20px 22px;
    box-shadow: 0 10px 30px -22px rgba(80, 70, 200, .24);
}
.fb-card.is-baru {
    border-color: #c7d2fe;
    background: linear-gradient(180deg, #ffffff 0%, #fafbff 100%);
}
.fb-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 14px;
    flex-wrap: wrap;
    margin-bottom: 12px;
}
.fb-user {
    display: flex;
    align-items: center;
    gap: 11px;
}
.fb-av {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: linear-gradient(135deg, #4f5fe0, #7b6cf6);
    color: #fff;
    font-family: 'Fredoka', sans-serif;
    font-weight: 700;
    font-size: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.fb-name {
    font-weight: 800;
    color: #1c2766;
    font-size: 14.5px;
}
.fb-meta {
    font-size: 12px;
    color: #6b7280;
}
.fb-badges {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}
.badge {
    padding: 4px 11px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 700;
    display: inline-block;
}
.badge-saran { background: #ede9fe; color: #5b21b6; }
.badge-kritik { background: #fef3c7; color: #92400e; }
.badge-bug { background: #fee2e2; color: #b91c1c; }
.badge-baru { background: #ffe4e6; color: #be123c; }
.badge-dibaca { background: #e0f2fe; color: #0369a1; }
.badge-selesai { background: #dcfce7; color: #166534; }

.fb-message {
    font-size: 14.5px;
    color: #1e293b;
    background: #f8f9ff;
    border: 1px solid #edf0ff;
    border-radius: 12px;
    padding: 13px 15px;
    white-space: pre-line;
    margin-bottom: 14px;
}
.fb-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
}
.fb-actions {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}
.fb-status-form {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}
.fb-select {
    padding: 7px 11px;
    border-radius: 9px;
    border: 1.5px solid #dde0f5;
    font-family: inherit;
    font-size: 12.5px;
    font-weight: 700;
    color: #1c2766;
    background: #fff;
}
.fb-note-input {
    padding: 7px 11px;
    border-radius: 9px;
    border: 1.5px solid #dde0f5;
    font-family: inherit;
    font-size: 12.5px;
    min-width: 210px;
    color: #1e293b;
}
.btn-save {
    padding: 7px 13px;
    border-radius: 9px;
    border: none;
    background: #2b3a8f;
    color: #fff;
    font-size: 12.5px;
    font-weight: 700;
    cursor: pointer;
    font-family: inherit;
}
.btn-del {
    padding: 7px 12px;
    border-radius: 9px;
    border: 1.5px solid #fecdd3;
    background: #fff1f2;
    color: #be123c;
    font-size: 12.5px;
    font-weight: 700;
    cursor: pointer;
    font-family: inherit;
}
.empty-state {
    background: #fff;
    border: 1.5px solid #e0e3fa;
    border-radius: 18px;
    padding: 56px 20px;
    text-align: center;
    color: #6b7280;
}
.pagination-wrap {
    margin-top: 20px;
}

@media (max-width: 992px) {
    .main-content {
        margin-left: 0 !important;
        padding: 16px !important;
        padding-top: 76px !important;
        width: 100% !important;
    }
    .top-bar { display: none !important; }
    .stats-grid { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 600px) {
    .stats-grid { grid-template-columns: 1fr; }
    .fb-note-input { width: 100%; min-width: 0; }
}
</style>
    @include('shared.favicon')
</head>
<body>

    @include('shared.sidebar')

    <main class="main-content">
        <header class="top-bar">
            <a href="{{ route('profile.skill') }}" class="user-profile" title="Kelola Profil">
                <div class="user-info">
                    <div class="name">{{ auth()->check() ? auth()->user()->name : 'Admin' }}</div>
                    <div class="role">Administrator</div>
                </div>
                <div class="avatar">
                    @if(auth()->check() && auth()->user()->foto_profil)
                        <img src="{{ asset('storage/' . auth()->user()->foto_profil) }}" alt="{{ auth()->user()->name }}">
                    @else
                        {{ substr(auth()->check() ? auth()->user()->name : 'A', 0, 1) }}
                    @endif
                </div>
            </a>
        </header>

        <div class="page-header">
            <h1 class="page-title">Masukan Pengguna</h1>
            <p class="page-desc">Kumpulan saran, kritik, dan laporan kendala yang dikirim langsung oleh Creator &amp; Member.</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card total">
                <div class="stat-number">{{ $totalFeedback }}</div>
                <div class="stat-label">Total Masukan</div>
            </div>
            <div class="stat-card baru">
                <div class="stat-number">{{ $baruCount }}</div>
                <div class="stat-label">Belum Dibaca</div>
            </div>
            <div class="stat-card saran">
                <div class="stat-number">{{ $saranCount }}</div>
                <div class="stat-label">Saran</div>
            </div>
            <div class="stat-card kritik">
                <div class="stat-number">{{ $kritikCount + $bugCount }}</div>
                <div class="stat-label">Kritik &amp; Kendala ({{ $bugCount }} Bug)</div>
            </div>
        </div>

        <form method="GET" action="{{ route('admin.feedback') }}" class="filter-bar">
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari isi masukan, nama pengguna, atau halaman...">
            <select name="kategori">
                <option value="">Semua Kategori</option>
                <option value="saran" {{ $kategori === 'saran' ? 'selected' : '' }}>Saran</option>
                <option value="kritik" {{ $kategori === 'kritik' ? 'selected' : '' }}>Kritik</option>
                <option value="bug" {{ $kategori === 'bug' ? 'selected' : '' }}>Bug / Kendala</option>
            </select>
            <select name="status">
                <option value="">Semua Status</option>
                <option value="baru" {{ $status === 'baru' ? 'selected' : '' }}>Baru</option>
                <option value="dibaca" {{ $status === 'dibaca' ? 'selected' : '' }}>Dibaca</option>
                <option value="selesai" {{ $status === 'selesai' ? 'selected' : '' }}>Ditindaklanjuti</option>
            </select>
            <button type="submit" class="btn-filter">Terapkan</button>
            @if($search !== '' || $kategori !== '' || $status !== '')
                <a href="{{ route('admin.feedback') }}" class="btn-reset">Reset</a>
            @endif
        </form>

        @if($feedbacks->isEmpty())
            <div class="empty-state">
                <p style="font-size: 16px; font-weight: 700; color: #1c2766; margin-bottom: 4px;">Belum ada masukan pengguna</p>
                <p style="font-size: 13.5px;">Saran dan kritik yang dikirim pengguna akan muncul di sini.</p>
            </div>
        @else
            <div class="feedback-list">
                @foreach($feedbacks as $item)
                    <div class="fb-card {{ $item->status === 'baru' ? 'is-baru' : '' }}">
                        <div class="fb-head">
                            <div class="fb-user">
                                <div class="fb-av">{{ strtoupper(substr($item->user->name ?? 'U', 0, 1)) }}</div>
                                <div>
                                    <div class="fb-name">
                                        {{ $item->user->name ?? 'Pengguna' }}
                                        <span style="font-size: 11.5px; font-weight: 700; color: #7b6cf6; text-transform: capitalize; margin-left: 6px;">({{ $item->user->role ?? '-' }})</span>
                                    </div>
                                    <div class="fb-meta">
                                        {{ $item->user->email ?? '-' }}
                                        &bull; {{ $item->created_at?->format('d M Y, H:i') }}
                                        @if($item->halaman)
                                            &bull; Halaman: <code>{{ $item->halaman }}</code>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="fb-badges">
                                @if($item->kategori === 'saran')
                                    <span class="badge badge-saran">Saran</span>
                                @elseif($item->kategori === 'kritik')
                                    <span class="badge badge-kritik">Kritik</span>
                                @else
                                    <span class="badge badge-bug">Bug / Kendala</span>
                                @endif

                                @if($item->status === 'baru')
                                    <span class="badge badge-baru">Baru</span>
                                @elseif($item->status === 'dibaca')
                                    <span class="badge badge-dibaca">Dibaca</span>
                                @else
                                    <span class="badge badge-selesai">Ditindaklanjuti</span>
                                @endif
                            </div>
                        </div>

                        <div class="fb-message">{{ $item->pesan }}</div>

                        <div class="fb-footer">
                            <form action="{{ route('admin.feedback.update', $item->id) }}" method="POST" class="fb-status-form">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="fb-select">
                                    <option value="baru" {{ $item->status === 'baru' ? 'selected' : '' }}>Baru</option>
                                    <option value="dibaca" {{ $item->status === 'dibaca' ? 'selected' : '' }}>Sudah Dibaca</option>
                                    <option value="selesai" {{ $item->status === 'selesai' ? 'selected' : '' }}>Ditindaklanjuti</option>
                                </select>
                                <input type="text" name="catatan_admin" value="{{ $item->catatan_admin }}" class="fb-note-input" placeholder="Catatan tindak lanjut (opsional)...">
                                <button type="submit" class="btn-save">Simpan</button>
                            </form>

                            <form action="{{ route('admin.feedback.destroy', $item->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn-del" onclick="openScConfirmModal(this.closest('form'), 'Hapus Masukan Pengguna', 'Apakah Anda yakin ingin menghapus masukan ini secara permanen?', 'Ya, Hapus')">Hapus</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="pagination-wrap">
                {{ $feedbacks->links() }}
            </div>
        @endif
    </main>

</body>
</html>
