<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Profil & Skill - SkillConnect</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700&family=Nunito:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
:root {
    --bg: #ffffff;
    --ink: #1c2766;
    --mute: #4b5686;
    --line: #e0e3fa;
    --primary: #ff007f;
    --secondary: #7000ff;
    --accent: #7b6cf6;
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
a:focus-visible, button:focus-visible { outline: 2px solid var(--secondary); outline-offset: 3px; }

/* ===== SIDEBAR ===== */
.sidebar {
    width: 280px;
    background: #fff;
    border-right: 1.5px solid var(--line);
    display: flex;
    flex-direction: column;
    position: fixed;
    height: 100vh;
    z-index: 100;
}

.sidebar-header {
    padding: 30px 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-bottom: 1.5px solid #f0f2ff;
}

.brand {
    display: flex;
    align-items: center;
    gap: 10px;
    font-family: 'Fredoka', sans-serif;
    font-weight: 700;
    font-size: 19px;
    letter-spacing: .05em;
}
.brand svg { width: 44px; height: 22px; }
.brand span {
    background: linear-gradient(90deg, #1c2766, #7b6cf6);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
}

.sidebar-nav {
    padding: 24px 16px;
    display: flex;
    flex-direction: column;
    gap: 8px;
    flex: 1;
}

.nav-item {
    padding: 14px 20px;
    border-radius: 12px;
    font-weight: 600;
    color: #4b5686;
    font-size: 15px;
    transition: all .2s;
    border: 1.5px solid transparent;
    display: flex;
    align-items: center;
    gap: 12px;
}

.nav-item svg {
    width: 20px;
    height: 20px;
    flex-shrink: 0;
}

.nav-item:hover {
    background: #f4f6ff;
    color: #1c2766;
}

.nav-item.active {
    background: linear-gradient(90deg, rgba(43,58,143,0.1), rgba(123,108,246,0.1));
    color: #2b3a8f;
    border-color: #d6d9fb;
    font-weight: 700;
}

.sidebar-footer {
    padding: 20px 16px;
    border-top: 1.5px solid #f0f2ff;
}

.btn-logout {
    width: 100%;
    padding: 12px;
    background: #fff;
    border: 1.5px solid #f0e0e5;
    color: #d80044;
    border-radius: 10px;
    font-weight: 700;
    cursor: pointer;
    transition: .2s;
    font-family: 'Nunito', sans-serif;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}
.btn-logout:hover {
    background: #ffeef2;
}

/* ===== MAIN CONTENT ===== */
.main-content {
    flex: 1;
    margin-left: 280px;
    padding: 30px 40px;
    display: flex;
    flex-direction: column;
}

.top-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 28px;
}

.top-breadcrumb {
    font-size: 14px;
    color: var(--mute);
    font-weight: 600;
}
.top-breadcrumb span {
    color: var(--ink);
    font-weight: 700;
}

/* Alerts */
.alert {
    padding: 14px 20px;
    border-radius: 12px;
    margin-bottom: 24px;
    font-size: 14.5px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 12px;
}
.alert-success {
    background: #e8f9ee;
    color: #0d8239;
    border: 1.5px solid #b6edc8;
}
.alert-danger {
    background: #ffe8ec;
    color: #cf113b;
    border: 1.5px solid #fec0cc;
}

/* Page Header & Grid Layout */
.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
}
.page-title {
    font-family: 'Fredoka', sans-serif;
    font-size: 30px;
    color: var(--ink);
}
.page-desc {
    color: var(--mute);
    font-size: 15px;
    margin-top: 2px;
}

.profile-grid {
    display: grid;
    grid-template-columns: 1fr 1.35fr;
    gap: 28px;
}

.card {
    background: #fff;
    border: 1.5px solid var(--line);
    border-radius: 20px;
    box-shadow: 0 10px 32px -16px rgba(80,70,200,.25);
    padding: 30px;
    position: relative;
}

.card-header-styled {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
    padding-bottom: 16px;
    border-bottom: 1.5px solid #f0f2ff;
}

.card-header-styled h2 {
    font-family: 'Fredoka', sans-serif;
    font-size: 21px;
    color: var(--ink);
    display: flex;
    align-items: center;
    gap: 10px;
}

/* Profile Badge & Overview */
.profile-hero {
    text-align: center;
    padding: 10px 0 24px;
    border-bottom: 1.5px solid #f0f2ff;
    margin-bottom: 24px;
}

.big-avatar {
    width: 90px;
    height: 90px;
    border-radius: 50%;
    background: linear-gradient(135deg, #4f5fe0, #7b6cf6 60%, #c26bf0);
    color: #fff;
    font-family: 'Fredoka', sans-serif;
    font-weight: 700;
    font-size: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 14px;
    box-shadow: 0 10px 24px rgba(123,108,246,.35);
    border: 3px solid #fff;
}

.profile-hero h3 {
    font-family: 'Fredoka', sans-serif;
    font-size: 22px;
    color: var(--ink);
}
.profile-hero .email-badge {
    display: inline-block;
    color: #7b6cf6;
    font-weight: 600;
    font-size: 14px;
    margin-top: 2px;
}
.role-pill {
    display: inline-block;
    margin-top: 10px;
    padding: 4px 14px;
    border-radius: 99px;
    font-size: 12px;
    font-weight: 700;
    background: linear-gradient(90deg, rgba(43,58,143,0.1), rgba(123,108,246,0.1));
    color: #2b3a8f;
    border: 1px solid #d6d9fb;
    text-transform: uppercase;
    letter-spacing: .06em;
}

.info-row {
    margin-bottom: 16px;
}
.info-row label {
    display: block;
    font-size: 12.5px;
    font-weight: 700;
    color: #7b6cf6;
    text-transform: uppercase;
    letter-spacing: .04em;
    margin-bottom: 4px;
}
.info-row .val {
    color: var(--ink);
    font-size: 15px;
    font-weight: 600;
    line-height: 1.5;
}
.link-portfolio {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: #2b3a8f;
    font-weight: 700;
    word-break: break-all;
    background: #f4f6ff;
    padding: 8px 14px;
    border-radius: 10px;
    border: 1px solid #e0e3fa;
    transition: .2s;
}
.link-portfolio:hover {
    border-color: #7b6cf6;
    background: #edf0ff;
    transform: translateY(-1px);
}

/* Skills Badges Container */
.skills-container {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 10px;
}

.skill-tag {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 14px;
    border-radius: 12px;
    background: #ffffff;
    border: 1.5px solid #e0e3fa;
    box-shadow: 0 4px 12px -4px rgba(80,70,200,.1);
    transition: transform .2s, border-color .2s;
}
.skill-tag:hover {
    transform: translateY(-2px);
    border-color: #7b6cf6;
}

.skill-name {
    font-weight: 700;
    color: var(--ink);
    font-size: 14px;
}

.level-badge {
    display: inline-block;
    width: 10px;
    height: 10px;
    border-radius: 50%;
    flex-shrink: 0;
}
.level-Beginner { background: #3b82f6; box-shadow: 0 0 0 2px #dbeafe; }
.level-Intermediate { background: #8b5cf6; box-shadow: 0 0 0 2px #ede9fe; }
.level-Advanced { background: #10b981; box-shadow: 0 0 0 2px #d1fae5; }
.level-legend {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
    margin-top: 10px;
    font-size: 11.5px;
    color: #64748b;
    font-weight: 600;
}
.level-legend-item {
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

.btn-remove-skill {
    background: transparent;
    border: none;
    color: #9aa2cc;
    cursor: pointer;
    display: flex;
    align-items: center;
    padding: 0;
    margin-left: 2px;
    transition: color .2s;
}
.btn-remove-skill:hover {
    color: #e0244d;
}

/* Form Styles */
.form-group {
    margin-bottom: 20px;
}
.form-group label {
    display: block;
    font-size: 14px;
    font-weight: 700;
    color: var(--ink);
    margin-bottom: 8px;
}
.form-group label span.req {
    color: #e0244d;
}
.form-group .hint {
    font-size: 12.5px;
    color: var(--mute);
    margin-top: 4px;
}

/* CV Link Styles */
.cv-link-input-wrap {
    display: flex;
    align-items: center;
    gap: 10px;
    background: #f8f9ff;
    border: 2px solid #c4c9f0;
    border-radius: 14px;
    padding: 14px 18px;
    transition: border-color .2s, background .2s;
}
.cv-link-input-wrap:focus-within {
    border-color: #7b6cf6;
    background: #f0f1ff;
}
.cv-link-icon {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #e8e9ff, #d9d6ff);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.cv-link-input-wrap input[type="url"] {
    border: none;
    outline: none;
    background: transparent;
    flex: 1;
    font-size: 14px;
    color: var(--ink);
    min-width: 0;
}
.cv-link-input-wrap input[type="url"]::placeholder {
    color: #9aa2cc;
}
.cv-link-notice {
    display: flex;
    align-items: flex-start;
    gap: 8px;
    background: #fff8e1;
    border: 1.5px solid #ffe082;
    border-radius: 10px;
    padding: 10px 14px;
    margin-top: 10px;
    font-size: 13px;
    color: #795400;
}
.cv-link-notice svg {
    flex-shrink: 0;
    margin-top: 1px;
}
.cv-file-selected {
    display: none;
    align-items: center;
    gap: 12px;
    background: #eefaf2;
    border: 1.5px solid #a8e6be;
    border-radius: 12px;
    padding: 12px 16px;
    margin-top: 10px;
}
.cv-file-selected.show { display: flex; }
.cv-file-selected .file-icon {
    width: 38px;
    height: 38px;
    background: linear-gradient(135deg, #d0f0de, #b3e8c7);
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.cv-file-selected .file-name {
    font-weight: 700;
    color: #0d6e36;
    font-size: 14px;
    flex: 1;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.cv-file-selected .file-size {
    font-size: 12px;
    color: #4b9e6b;
}
.btn-remove-cv {
    background: none;
    border: none;
    color: #c0392b;
    cursor: pointer;
    padding: 4px;
    display: flex;
    align-items: center;
    transition: color .2s;
}
.btn-remove-cv:hover { color: #e74c3c; }

/* CV Preview Card (Pratinjau) */
.cv-preview-card {
    display: flex;
    align-items: center;
    gap: 12px;
    background: #f4f1ff;
    border: 1.5px solid #d6d9fb;
    border-radius: 12px;
    padding: 12px 16px;
}
.cv-preview-card .cv-icon {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #7b6cf6, #4f5fe0);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.cv-preview-card .cv-meta {
    flex: 1;
}
.cv-preview-card .cv-meta .cv-label {
    font-size: 11px;
    font-weight: 700;
    color: #7b6cf6;
    text-transform: uppercase;
    letter-spacing: .05em;
}
.cv-preview-card .cv-meta .cv-name {
    font-weight: 700;
    color: var(--ink);
    font-size: 14px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 160px;
}
.cv-preview-card .cv-actions {
    display: flex;
    gap: 8px;
    align-items: center;
}
.btn-cv-view {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 6px 12px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 700;
    font-family: 'Nunito', sans-serif;
    background: linear-gradient(90deg, #2b3a8f, #7b6cf6);
    color: #fff;
    border: none;
    cursor: pointer;
    transition: .2s;
    text-decoration: none;
}
.btn-cv-view:hover { opacity: .88; transform: translateY(-1px); }
.btn-cv-change {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 6px 12px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 700;
    font-family: 'Nunito', sans-serif;
    background: #fff;
    color: #2b3a8f;
    border: 1.5px solid #d6d9fb;
    cursor: pointer;
    transition: .2s;
    text-decoration: none;
}
.btn-cv-change:hover { border-color: #7b6cf6; background: #f4f0ff; }

.form-control {
    width: 100%;
    padding: 12px 16px;
    border: 1.5px solid var(--line);
    border-radius: 12px;
    font-family: 'Nunito', sans-serif;
    font-size: 15px;
    color: var(--ink);
    background: #fff;
    outline: none;
    transition: border-color .2s, box-shadow .2s;
}
.form-control:focus {
    border-color: #7b6cf6;
    box-shadow: 0 0 0 3px rgba(123,108,246,.15);
}
textarea.form-control {
    resize: vertical;
    min-height: 95px;
}

/* Button */
.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 12px 24px;
    border-radius: 12px;
    font-weight: 700;
    font-size: 15px;
    border: 1.5px solid transparent;
    cursor: pointer;
    font-family: 'Nunito', sans-serif;
    transition: .2s;
}
.btn.pri {
    background: linear-gradient(90deg, #2b3a8f, #7b6cf6);
    color: #fff;
    box-shadow: 0 8px 22px -6px rgba(123,108,246,.7);
}
.btn.pri:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 28px -6px rgba(123,108,246,.85);
}
.btn.outline {
    background: #fff;
    color: #2b3a8f;
    border-color: #d6d9fb;
}
.btn.outline:hover {
    border-color: #7b6cf6;
    background: #f7f8ff;
}

/* Quick Add Skill Box */
.skill-adder-box {
    background: #f8f9ff;
    border: 1.5px dashed #d6d9fb;
    border-radius: 14px;
    padding: 18px;
    margin-bottom: 24px;
}
.skill-adder-box h4 {
    font-family: 'Fredoka', sans-serif;
    font-size: 16px;
    color: var(--ink);
    margin-bottom: 12px;
    display: flex;
    align-items: center;
    gap: 8px;
}
.skill-adder-grid {
    display: grid;
    grid-template-columns: 1.4fr 1fr auto;
    gap: 10px;
    align-items: center;
}

@media(max-width: 992px) {
    .profile-grid { grid-template-columns: 1fr; }
    .main-content {
        margin-left: 0 !important;
        padding: 16px !important;
        padding-top: 76px !important;
        width: 100% !important;
        box-sizing: border-box !important;
    }
    .top-bar { display: none !important; }
}

@media(max-width: 600px) {
    .profile-card { padding: 18px; }
    .form-group-row { flex-direction: column; }
    .profile-avatar-wrap { flex-direction: column; text-align: center; }
}

/* Center Warning Modal */
.modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(28, 39, 102, 0.45);
    backdrop-filter: blur(4px);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 9999;
    padding: 20px;
}
.modal-overlay.active {
    display: flex;
}
.modal-center-card {
    background: #ffffff;
    border-radius: 24px;
    width: 100%;
    max-width: 440px;
    padding: 30px 28px 24px;
    text-align: center;
    box-shadow: 0 25px 60px -15px rgba(28, 39, 102, 0.35);
    animation: modalPop .25s cubic-bezier(0.16, 1, 0.3, 1);
    border: 1px solid #edf0ff;
}
@keyframes modalPop {
    from { transform: scale(0.92); opacity: 0; }
    to { transform: scale(1); opacity: 1; }
}
.modal-icon-box {
    width: 64px;
    height: 64px;
    border-radius: 50%;
    background: #fdecec;
    color: #cf113b;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 18px;
    border: 2px solid #fec0cc;
}
.modal-title-custom {
    font-family: 'Fredoka', sans-serif;
    font-size: 20px;
    font-weight: 700;
    color: var(--ink);
    margin-bottom: 10px;
}
.modal-desc-custom {
    font-size: 14px;
    color: var(--mute);
    line-height: 1.5;
    margin-bottom: 22px;
}
.modal-btn-confirm {
    width: 100%;
    padding: 12px 20px;
    font-family: 'Nunito', sans-serif;
    font-size: 14.5px;
    font-weight: 700;
    color: #fff;
    background: linear-gradient(90deg, #2b3a8f, #7b6cf6);
    border: none;
    border-radius: 12px;
    cursor: pointer;
    box-shadow: 0 8px 20px -4px rgba(123, 108, 246, 0.5);
    transition: transform 0.2s, box-shadow 0.2s;
}
.modal-btn-confirm:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 24px -4px rgba(123, 108, 246, 0.65);
}
</style>
    @include('shared.favicon')
</head>
<body>

    <!-- SHARED UNIFIED SIDEBAR -->
    @include('shared.sidebar')

    <!-- MAIN CONTENT -->
    <main class="main-content">
        <!-- TOP BAR -->
        <header class="top-bar">
            <div class="top-breadcrumb">
                SkillConnect / <span>@if($user->role === 'admin') Profil Administrator @else Profil & Kelola Skill @endif</span>
            </div>
            <div class="user-profile">
                <div class="user-info">
                    <div class="name">{{ $user->name }}</div>
                    <div class="role">
                        @if($user->role === 'admin')
                            Administrator
                        @elseif($user->role === 'creator')
                            Project Creator
                        @elseif($user->role === 'member')
                            Project Member
                        @else
                            {{ ucfirst($user->role) }}
                        @endif
                    </div>
                </div>
                <div class="avatar" style="overflow: hidden;">
                    @if($user->foto_profil)
                        <img id="top-bar-avatar-img" src="{{ asset('storage/' . $user->foto_profil) }}" alt="{{ $user->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                    @else
                        <span id="top-bar-avatar-initial">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                        <img id="top-bar-avatar-img" src="" alt="{{ $user->name }}" style="width: 100%; height: 100%; object-fit: cover; display: none;">
                    @endif
                </div>
            </div>
        </header>

        <div class="page-header">
            <div>
                @if($user->role === 'admin')
                    <h1 class="page-title">Kelola Profil Administrator</h1>
                    <p class="page-desc">Kelola foto profil dan username akun administrator Anda.</p>
                @elseif($user->role === 'creator')
                    <h1 class="page-title">Kelola Profil Creator</h1>
                    <p class="page-desc">Lengkapi identitas dan tautan profil/portofolio opsional untuk meningkatkan kepercayaan pelamar proyek.</p>
                @else
                    <h1 class="page-title">Kelola Profil & Skill</h1>
                    <p class="page-desc">Lengkapi identitas, tautan CV PDF, bukti portofolio, dan master skill untuk meningkatkan peluang proyek.</p>
                @endif
            </div>
        </div>

        {{-- Notifikasi Sukses / Error --}}
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error') || $errors->any())
            <div class="alert alert-danger">
                @if (session('error'))
                    <div>{{ session('error') }}</div>
                @endif
                @if ($errors->any())
                    <ul style="margin-left: 18px; margin-top: {{ session('error') ? '6px' : '0' }};">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>
        @endif

        <div class="profile-grid">
            
            <!-- KOLOM KIRI: PREVIEW TAMPILAN PROFIL -->
            <div class="card">
                <div class="card-header-styled">
                    <h2>
                        <svg width="22" height="22" fill="none" stroke="#7b6cf6" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Pratinjau Profil Anda
                    </h2>
                    <span class="role-pill">{{ strtoupper($user->role) }}</span>
                </div>

                <div class="profile-hero">
                    <div class="big-avatar" id="big-avatar-box" style="padding: 0; overflow: hidden; margin: 0 auto 14px; cursor: pointer;" onclick="document.getElementById('foto_profil').click()" title="Klik untuk pilih foto baru">
                        @if($user->foto_profil)
                            <img id="big-avatar-img" src="{{ asset('storage/' . $user->foto_profil) }}" alt="{{ $user->name }}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                        @else
                            <span id="big-avatar-initial" style="font-family: 'Fredoka', sans-serif; font-size: 36px; font-weight: 700; color: #fff;">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                            <img id="big-avatar-img" src="" alt="{{ $user->name }}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%; display: none;">
                        @endif
                    </div>
                    <h3 id="preview-profile-name">{{ $user->name }}</h3>
                    <div class="email-badge">{{ $user->email }}</div>
                </div>

                @if($user->role === 'admin')
                    <!-- INFORMASI KHUSUS AKUN ADMINISTRATOR -->
                    <div class="info-row">
                        <label>Tipe Hak Akses</label>
                        <div class="val" style="display: flex; align-items: center; gap: 8px;">
                            <span style="display: inline-block; width: 8px; height: 8px; border-radius: 50%; background: #10b981;"></span>
                            <strong style="color: #1c2766;">Administrator Sistem (Super Admin)</strong>
                        </div>
                    </div>

                    <div class="info-row">
                        <label>Status Akun</label>
                        <div class="val" style="color: #059669; font-weight: 700;">
                            Aktif Terverifikasi
                        </div>
                    </div>

                    <div class="info-row">
                        <label>Cakupan Hak Akses</label>
                        <div class="val" style="font-size: 13.5px; color: #4b5686; line-height: 1.6;">
                            Kelola pengguna, pantau seluruh proyek, rekapitulasi transaksi, dan laporan sistem.
                        </div>
                    </div>
                @elseif($user->role === 'creator')
                    <!-- INFORMASI KHUSUS AKUN CREATOR -->
                    <div class="info-row">
                        <label>Peran Akun</label>
                        <div class="val" style="font-size: 13.5px; color: #4b5686; line-height: 1.6;">
                            <strong style="color: #1c2766;">Project Creator</strong> &mdash; Membuat proyek, memilih anggota tim, dan mengelola pendanaan Escrow.
                        </div>
                    </div>

                    <div class="info-row">
                        <label>Tautan Profil / Portofolio <span style="font-weight: 500; text-transform: none; color: #9aa2cc;">(Opsional)</span></label>
                        @if($user->portofolio)
                            <a href="{{ $user->portofolio }}" target="_blank" rel="noopener noreferrer" class="link-portfolio">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                                {{ $user->portofolio }}
                            </a>
                        @else
                            <div class="val" style="color: #9aa2cc; font-style: italic; font-size: 14px;">Belum ada tautan profil/portofolio (opsional).</div>
                        @endif
                    </div>
                @else
                    <div class="info-row">
                        <label>Tautan CV</label>
                        @if($user->cv_path)
                            <a href="{{ $user->cv_path }}" target="_blank" rel="noopener noreferrer" class="link-portfolio">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
                                {{ $user->cv_path }}
                            </a>
                        @else
                            <div class="val" style="color: #9aa2cc; font-style: italic; font-size: 14px;">
                                Belum ada tautan CV.
                            </div>
                        @endif
                    </div>

                    <div class="info-row">
                        <label>Tautan Bukti Portofolio</label>
                        @if($user->portofolio)
                            <a href="{{ $user->portofolio }}" target="_blank" rel="noopener noreferrer" class="link-portfolio">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                                {{ $user->portofolio }}
                            </a>
                        @else
                            <div class="val" style="color: #9aa2cc; font-style: italic;">Belum ada tautan portofolio.</div>
                        @endif
                    </div>

                    <div class="info-row" style="margin-top: 24px;">
                        <label>Skill Terverifikasi ({{ $userSkills->count() }})</label>
                        <div class="skills-container">
                            @forelse($userSkills as $skill)
                                <div class="skill-tag" title="Tingkat keahlian: {{ $skill->pivot->tingkat_keahlian }}">
                                    <span class="level-badge level-{{ $skill->pivot->tingkat_keahlian }}" aria-label="{{ $skill->pivot->tingkat_keahlian }}"></span>
                                    <span class="skill-name">{{ $skill->nama_skill }}</span>
                                    <form action="{{ route('profile.skill.remove', $skill->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn-remove-skill" title="Hapus skill" data-skill-name="{{ $skill->nama_skill }}" onclick="openScConfirmModal(this.closest('form'), 'Hapus Skill Profil', 'Apakah Anda yakin ingin menghapus skill ' + (this.getAttribute('data-skill-name') || 'ini') + ' dari profil Anda?', 'Ya, Hapus')">
                                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            @empty
                                <p style="color: #9aa2cc; font-size: 14px; font-style: italic;">
                                    Belum ada keahlian yang ditambahkan. Gunakan formulir di sebelah untuk memilih skill.
                                </p>
                            @endforelse
                        </div>
                        @if($userSkills->count() > 0)
                            <div class="level-legend">
                                <span class="level-legend-item"><span class="level-badge level-Beginner"></span> Beginner</span>
                                <span class="level-legend-item"><span class="level-badge level-Intermediate"></span> Intermediate</span>
                                <span class="level-legend-item"><span class="level-badge level-Advanced"></span> Advanced</span>
                            </div>
                        @endif
                    </div>
                @endif
            </div>

            <!-- KOLOM KANAN: FORMULIR EDIT PROFIL -->
            <div class="card">
                <div class="card-header-styled">
                    <h2>
                        <svg width="22" height="22" fill="none" stroke="#7b6cf6" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                        @if($user->role === 'admin')
                            Edit Profil Administrator
                        @elseif($user->role === 'creator')
                            Edit Identitas Creator
                        @else
                            Edit Identitas & Master Skill
                        @endif
                    </h2>
                </div>

                @if($user->role === 'member')
                    <!-- Form tersembunyi untuk submit Tambah Master Skill -->
                    <form id="addSkillForm" action="{{ route('profile.skill.add') }}" method="POST" style="display:none;">
                        @csrf
                    </form>
                @endif

                <!-- FORM UTAMA EDIT PROFIL -->
                <form action="{{ route('profile.skill.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="form-group">
                        <label for="foto_profil">Foto Profil</label>
                        <div style="display: flex; align-items: center; gap: 16px;">
                            <div id="preview-avatar-box" style="width: 60px; height: 60px; border-radius: 50%; overflow: hidden; background: #eef2ff; display: flex; align-items: center; justify-content: center; flex-shrink: 0; border: 2.5px solid #7b6cf6; box-shadow: 0 4px 12px rgba(123,108,246,0.25); cursor: pointer;" onclick="document.getElementById('foto_profil').click()" title="Klik untuk pilih foto">
                                @if($user->foto_profil)
                                    <img id="avatar-preview-img" src="{{ asset('storage/' . $user->foto_profil) }}" alt="{{ $user->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                @else
                                    <span id="avatar-preview-initial" style="font-family: 'Fredoka', sans-serif; font-size: 22px; font-weight: 700; color: #7b6cf6;">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                                    <img id="avatar-preview-img" src="" alt="Preview" style="width: 100%; height: 100%; object-fit: cover; display: none;">
                                @endif
                            </div>
                            <div style="flex: 1;">
                                <input type="file" id="foto_profil" name="foto_profil" accept="image/png, image/jpeg, image/jpg, image/webp" class="form-control" style="padding: 9px 12px; font-size: 13.5px;" onchange="previewAvatar(this)">
                                <div class="hint" style="margin-top: 4px;">Pilih foto baru (JPG, PNG, atau WEBP, maks. 2MB).</div>
                                <div id="foto_profil_error" style="color: #cf113b; font-size: 13px; font-weight: 700; margin-top: 6px; display: none;"></div>
                                @error('foto_profil')
                                    <div style="color: #cf113b; font-size: 13px; font-weight: 700; margin-top: 6px;">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="name">
                            @if($user->role === 'admin')
                                Username / Nama Administrator <span class="req">*</span>
                            @else
                                Nama Lengkap <span class="req">*</span>
                            @endif
                        </label>
                        <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $user->name) }}" required placeholder="Contoh: Admin SkillConnect" oninput="const el = document.getElementById('preview-profile-name'); if(el) el.innerText = this.value || '{{ $user->name }}'">
                        @if($user->role === 'admin')
                            <div class="hint" style="margin-top: 4px;">Username ini akan ditampilkan pada sistem dan header panel Administrator.</div>
                        @endif
                    </div>

                    @if($user->role !== 'admin')
                        @if($user->role === 'member')
                            {{-- CV Link Section (Khusus Member) --}}
                            <div class="form-group" id="cv-upload-section">
                                <label for="cv_link">
                                    Tautan CV (Google Drive) <span class="req">*</span>
                                </label>

                                {{-- Input link Google Drive --}}
                                <div class="cv-link-input-wrap" id="profile_cv_wrapper">
                                    <div class="cv-link-icon">
                                        <svg width="22" height="22" fill="none" stroke="#7b6cf6" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
                                    </div>
                                    <input type="url" id="cv_link" name="cv_link"
                                        class="form-control"
                                        style="border:none; outline:none; background:transparent; flex:1; padding:0;"
                                        value="{{ old('cv_link', $user->cv_path) }}"
                                        placeholder="https://drive.google.com/file/d/..."
                                        pattern="https://drive\.google\.com/(file/d/|open\?id=).+"
                                        title="Tautan harus berupa file dokumen PDF di Google Drive (https://drive.google.com/file/d/...)"
                                        required>
                                </div>
                                <div id="profile_cv_feedback" style="display: none; margin-top: 8px; font-size: 12.5px; border-radius: 10px; padding: 9px 13px; line-height: 1.45;"></div>

                                {{-- Peringatan ketat ketentuan CV --}}
                                <div class="cv-strict-notice" style="background: #fff8f0; border: 1.5px solid #fbd38d; border-radius: 12px; padding: 12px 14px; margin-top: 10px; font-size: 12.5px; color: #744210;">
                                    <div style="display: flex; align-items: center; gap: 8px; font-weight: 700; color: #c05621; margin-bottom: 6px; font-size: 13px;">
                                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" style="flex-shrink:0;">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                        </svg>
                                        <span>Ketentuan Ketat Tautan CV (Wajib Berkas Dokumen PDF)</span>
                                    </div>
                                    <ul style="margin: 0; padding-left: 20px; line-height: 1.55; color: #744210;">
                                        <li><strong>Khusus Google Drive:</strong> Wajib format tautan file resmi (<code>https://drive.google.com/file/d/...</code>).</li>
                                        <li><strong>Wajib Format PDF:</strong> Hanya dokumen CV berformat <strong>PDF</strong> yang diizinkan. Dilarang menautkan link folder, foto/gambar (JPG/PNG), video, atau audio.</li>
                                        <li><strong>Akses Terbuka:</strong> Pastikan izin file disetel ke <strong>"Siapa saja yang memiliki tautan" (Anyone with the link → Viewer)</strong> agar Project Creator dapat membuka berkas CV Anda.</li>
                                    </ul>
                                </div>

                                @error('cv_link')
                                    <p style="color: #e0244d; font-size: 12px; margin-top: 6px; font-weight: 600;">{{ $message }}</p>
                                @enderror
                                <div class="hint" style="margin-top: 8px;">
                                    Tautan CV ini akan ditampilkan di profil Anda dan dapat dilihat oleh Project Creator saat Anda melamar proyek.
                                </div>
                            </div>
                        @endif

                        <div class="form-group">
                            <label for="portofolio">
                                @if($user->role === 'creator')
                                    Tautan Profil / Portofolio <span style="font-size: 12px; color: #64748b; font-weight: normal;">(Opsional)</span>
                                @else
                                    Tautan Bukti Portofolio <span class="req">*</span>
                                @endif
                            </label>
                            <input type="url" id="portofolio" name="portofolio" class="form-control" value="{{ old('portofolio', $user->portofolio) }}" placeholder="{{ $user->role === 'creator' ? 'https://linkedin.com/in/username atau website organisasi/karya' : 'https://github.com/username atau https://behance.net/username' }}">
                            <div class="hint">
                                {{ $user->role === 'creator' ? 'Opsional: tampilkan tautan LinkedIn, website, atau karya Anda untuk menambah kepercayaan calon anggota tim.' : 'Harus format tautan URL valid (misal: GitHub, Figma, Dribbble, atau Website Personal).' }}
                            </div>
                        </div>

                    @if($user->role === 'member')
                        <!-- SEKSI PENGELOLAAN SKILL (KHUSUS MEMBER) -->
                        <div style="margin-top: 28px; padding-top: 20px; border-top: 1.5px dashed #d6d9fb;">
                            <label style="font-family: 'Fredoka', sans-serif; font-size: 16px; font-weight: 700; color: var(--ink); margin-bottom: 14px; display: flex; align-items: center; gap: 8px;">
                                <svg width="18" height="18" fill="none" stroke="#7b6cf6" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                Keahlian & Spesialisasi (Skills)
                            </label>

                            <!-- 1. TAMBAH MASTER SKILL (ATAS) -->
                            <div class="skill-adder-box" style="margin-bottom: 16px;">
                                <h4 style="font-size: 14px; margin-bottom: 10px;">
                                    <svg width="16" height="16" fill="none" stroke="#2b3a8f" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                                    Tambah Master Skill ke Profil
                                </h4>
                                <div class="skill-adder-grid">
                                    <div>
                                        <select name="skill_id" form="addSkillForm" class="form-control" required>
                                            <option value="" disabled selected>-- Pilih Master Skill --</option>
                                            @foreach($masterSkills as $ms)
                                                <option value="{{ $ms->id }}">{{ $ms->nama_skill }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <select name="tingkat_keahlian" form="addSkillForm" class="form-control" required>
                                            <option value="Beginner">Beginner</option>
                                            <option value="Intermediate" selected>Intermediate</option>
                                            <option value="Advanced">Advanced</option>
                                        </select>
                                    </div>
                                    <button type="submit" form="addSkillForm" class="btn pri" style="padding: 12px 18px;">
                                        + Tambah
                                    </button>
                                </div>
                            </div>

                            <!-- 2. TAMBAH CUSTOM SKILL (BAWAH) -->
                            <div class="form-group" style="margin-bottom: 0;">
                                <label style="font-size: 13.5px; font-weight: 700; color: #4b5686; margin-bottom: 6px; display: block;">
                                    Atau Tambah Custom Skill Khusus (Opsional):
                                </label>
                                <div style="display: grid; grid-template-columns: 1.4fr 1fr; gap: 10px;">
                                    <input type="text" name="custom_skill" class="form-control" placeholder="Nama skill baru...">
                                    <select name="custom_level" class="form-control">
                                        <option value="Beginner">Beginner</option>
                                        <option value="Intermediate" selected>Intermediate</option>
                                        <option value="Advanced">Advanced</option>
                                    </select>
                                </div>
                                <div class="hint" style="margin-top: 4px;">Custom skill baru akan tersimpan saat Anda menekan tombol "Simpan Perubahan".</div>
                            </div>
                        </div>
                    @endif
                    @endif

                    <div style="margin-top: 32px; display: flex; justify-content: flex-end; gap: 14px;">
                        <a href="{{ $user->role === 'admin' ? '/admin/dashboard' : route('dashboard') }}" class="btn outline">Batal</a>
                        <button type="submit" class="btn pri">
                            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
                            Simpan Perubahan
                        </button>
                    </div>
                </form>

            </div>

        </div>

    </main>

    <!-- Modal Peringatan Ukuran Foto (Tengah Layar) -->
    <div class="modal-overlay" id="photoSizeModal" onclick="if(event.target === this) closePhotoSizeModal();">
        <div class="modal-center-card" role="dialog" aria-modal="true" aria-labelledby="photoModalTitle">
            <div class="modal-icon-box">
                <svg width="32" height="32" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
            </div>
            <h3 class="modal-title-custom" id="photoModalTitle">Ukuran Foto Terlalu Besar</h3>
            <p class="modal-desc-custom" id="photoModalDesc">
                Ukuran foto profil tidak boleh melebihi <strong>2MB</strong>. Silakan pilih foto lain dengan ukuran yang lebih kecil.
            </p>
            <button type="button" class="modal-btn-confirm" onclick="closePhotoSizeModal()">
                Mengerti & Pilih Foto Lain
            </button>
        </div>
    </div>

<script>
function showPhotoSizeModal(fileSizeMB) {
    const modal = document.getElementById('photoSizeModal');
    const desc = document.getElementById('photoModalDesc');
    if (desc) {
        desc.innerHTML = 'Ukuran foto profil yang Anda pilih <strong>' + fileSizeMB + ' MB</strong>, melebihi batas maksimal <strong>2MB</strong>.<br><br>Foto tidak dapat diunggah. Silakan pilih foto lain dengan ukuran maksimal 2MB.';
    }
    if (modal) {
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
}

function closePhotoSizeModal() {
    const modal = document.getElementById('photoSizeModal');
    if (modal) {
        modal.classList.remove('active');
        document.body.style.overflow = '';
    }
    const photoInput = document.getElementById('foto_profil');
    if (photoInput) {
        photoInput.focus();
    }
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closePhotoSizeModal();
    }
});

function previewAvatar(input) {
    const errorEl = document.getElementById('foto_profil_error');
    if (errorEl) {
        errorEl.style.display = 'none';
        errorEl.textContent = '';
    }

    if (input.files && input.files[0]) {
        const file = input.files[0];
        const maxSizeBytes = 2 * 1024 * 1024; // 2MB

        if (file.size > maxSizeBytes) {
            const fileSizeMB = (file.size / (1024 * 1024)).toFixed(2);
            
            if (errorEl) {
                errorEl.textContent = 'Ukuran file (' + fileSizeMB + ' MB) melebihi batas maksimal 2MB.';
                errorEl.style.display = 'block';
            }
            
            // Batalkan input file agar tidak dapat diunggah
            input.value = '';

            // Kembalikan preview ke kondisi sebelumnya
            const previewImg = document.getElementById('avatar-preview-img');
            const initialSpan = document.getElementById('avatar-preview-initial');
            @if($user->foto_profil)
                if (previewImg) {
                    previewImg.src = "{{ asset('storage/' . $user->foto_profil) }}";
                    previewImg.style.display = 'block';
                }
            @else
                if (previewImg) previewImg.style.display = 'none';
                if (initialSpan) initialSpan.style.display = 'block';
            @endif

            // Tampilkan modal popup di tengah layar (menggantikan browser alert)
            showPhotoSizeModal(fileSizeMB);
            return false;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
            // 1. Preview pada form edit foto
            const previewImg = document.getElementById('avatar-preview-img');
            const initialSpan = document.getElementById('avatar-preview-initial');
            if (previewImg) {
                previewImg.src = e.target.result;
                previewImg.style.display = 'block';
            }
            if (initialSpan) {
                initialSpan.style.display = 'none';
            }

            // 2. Preview pada kartu profil besar di sisi kiri
            const bigImg = document.getElementById('big-avatar-img');
            const bigInitial = document.getElementById('big-avatar-initial');
            if (bigImg) {
                bigImg.src = e.target.result;
                bigImg.style.display = 'block';
            }
            if (bigInitial) {
                bigInitial.style.display = 'none';
            }

            // 3. Preview pada avatar di top bar header
            const topImg = document.getElementById('top-bar-avatar-img');
            const topInitial = document.getElementById('top-bar-avatar-initial');
            if (topImg) {
                topImg.src = e.target.result;
                topImg.style.display = 'block';
            }
            if (topInitial) {
                topInitial.style.display = 'none';
            }
        };
        reader.readAsDataURL(file);
    }
}

// Validasi Tautan CV Google Drive Khusus File Dokumen PDF
function validateProfileCvDriveUrl(val) {
    val = (val || '').trim();
    if (!val) return { valid: true, empty: true };

    if (!/^https?:\/\//i.test(val)) {
        return { valid: false, msg: 'Tautan harus diawali dengan https://' };
    }

    try {
        const urlObj = new URL(val);
        const host = urlObj.hostname.toLowerCase();

        if (host !== 'drive.google.com') {
            if (host.includes('photos.google') || host.includes('photos.app.goo.gl')) {
                return { valid: false, msg: 'Tautan Google Photos ditolak! CV harus berupa dokumen file PDF di Google Drive, bukan foto/gambar.' };
            }
            if (host.includes('youtube.com') || host.includes('youtu.be') || host.includes('tiktok') || host.includes('instagram')) {
                return { valid: false, msg: 'Tautan video/sosmed ditolak! CV harus berupa dokumen file PDF di Google Drive, bukan video.' };
            }
            return { valid: false, msg: 'Tautan wajib berasal dari Google Drive resmi (https://drive.google.com/file/d/...). Tautan selain Google Drive tidak diterima.' };
        }

        if (val.includes('/folders/') || urlObj.pathname.includes('/folders/')) {
            return { valid: false, msg: 'Tautan folder ditolak! Anda menempelkan tautan folder. Harap buka file CV PDF di Google Drive, klik Bagikan > Salin tautan file (format: /file/d/...).' };
        }

        if (/\.(jpe?g|png|gif|webp|bmp|svg|mp4|mov|avi|mkv|webm|mp3|wav|m4a|zip|rar|7z)(\?|$)/i.test(val)) {
            return { valid: false, msg: 'Format file tidak sesuai! Tautan CV khusus berkas dokumen PDF. File foto, video, audio, atau arsip dilarang.' };
        }

        const isDriveFile = /^\/(file\/d\/[a-zA-Z0-9_-]+|open|uc)/i.test(urlObj.pathname) || urlObj.searchParams.has('id');
        if (!isDriveFile) {
            return { valid: false, msg: 'Format tautan Google Drive tidak valid. Gunakan format file resmi: https://drive.google.com/file/d/<ID_FILE>/view.' };
        }
    } catch (e) {
        return { valid: false, msg: 'Format tautan URL tidak valid.' };
    }

    return {
        valid: true,
        msg: 'Format tautan Google Drive terverifikasi. Pastikan file tersebut adalah dokumen CV (format PDF) dan hak akses "Anyone with the link" (Viewer) telah aktif.'
    };
}

function checkProfileCvLinkInput(inputEl, wrapperEl, feedbackEl) {
    if (!inputEl) return true;
    const res = validateProfileCvDriveUrl(inputEl.value);

    if (res.empty) {
        if (wrapperEl) {
            wrapperEl.style.borderColor = '#c4c9f0';
            wrapperEl.style.boxShadow = 'none';
        }
        if (feedbackEl) feedbackEl.style.display = 'none';
        return true;
    }

    if (!res.valid) {
        if (wrapperEl) {
            wrapperEl.style.borderColor = '#dc2626';
            wrapperEl.style.boxShadow = '0 0 0 3px rgba(220, 38, 38, 0.15)';
        }
        if (feedbackEl) {
            feedbackEl.style.display = 'block';
            feedbackEl.style.background = '#fef2f2';
            feedbackEl.style.border = '1px solid #fca5a5';
            feedbackEl.style.color = '#b91c1c';
            feedbackEl.innerHTML = '<strong>⚠️ Peringatan Ketat:</strong> ' + res.msg;
        }
        return false;
    } else {
        if (wrapperEl) {
            wrapperEl.style.borderColor = '#16a34a';
            wrapperEl.style.boxShadow = '0 0 0 3px rgba(22, 163, 74, 0.15)';
        }
        if (feedbackEl) {
            feedbackEl.style.display = 'block';
            feedbackEl.style.background = '#f0fdf4';
            feedbackEl.style.border = '1px solid #86efac';
            feedbackEl.style.color = '#15803d';
            feedbackEl.innerHTML = '<strong>✓ Format Tautan Valid:</strong> ' + res.msg;
        }
        return true;
    }
}

// Pencegahan tambahan saat submit form
document.addEventListener('DOMContentLoaded', function() {
    const profileForm = document.querySelector('form[action="{{ route('profile.skill.update') }}"]');
    const cvInput = document.getElementById('cv_link');
    const cvWrapper = document.getElementById('profile_cv_wrapper');
    const cvFeedback = document.getElementById('profile_cv_feedback');

    if (cvInput) {
        ['input', 'paste', 'change', 'blur'].forEach(evt => {
            cvInput.addEventListener(evt, () => {
                setTimeout(() => checkProfileCvLinkInput(cvInput, cvWrapper, cvFeedback), 10);
            });
        });

        if (cvInput.value.trim()) {
            checkProfileCvLinkInput(cvInput, cvWrapper, cvFeedback);
        }
    }

    if (profileForm) {
        profileForm.addEventListener('submit', function(e) {
            // Validasi ukuran foto
            const photoInput = document.getElementById('foto_profil');
            if (photoInput && photoInput.files && photoInput.files[0]) {
                if (photoInput.files[0].size > 2 * 1024 * 1024) {
                    e.preventDefault();
                    const sizeMB = (photoInput.files[0].size / (1024 * 1024)).toFixed(2);
                    showPhotoSizeModal(sizeMB);
                    photoInput.value = '';
                    return false;
                }
            }

            // Validasi ketat tautan CV
            if (cvInput && !checkProfileCvLinkInput(cvInput, cvWrapper, cvFeedback)) {
                @if($user->role !== 'creator')
                    e.preventDefault();
                    cvInput.focus();
                    return false;
                @else
                    if (cvInput.value.trim().length > 0) {
                        e.preventDefault();
                        cvInput.focus();
                        return false;
                    }
                @endif
            }
        });
    }
});
</script>
</body>
</html>
