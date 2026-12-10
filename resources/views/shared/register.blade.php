<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Daftar Akun - SkillConnect</title>
<meta name="description" content="Buat akun SkillConnect dan mulai terhubung dengan peluang proyek terbaik.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700&family=Nunito:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
:root {
  --bg: #eef0ff;
  --ink: #1c2766;
  --mute: #64748b;
  --line: #d6d9fb;
  --card: #ffffff;
  --blue: #2b3a8f;
  --violet: #7b6cf6;
  --purple: #c26bf0;
}
html, body {
  min-height: 100vh;
  font-family: 'Nunito', system-ui, sans-serif;
  color: var(--ink);
  background: radial-gradient(55% 65% at 28% 48%, rgba(123, 108, 246, 0.22), transparent 70%),
              radial-gradient(40% 50% at 82% 20%, rgba(236, 170, 255, 0.35), transparent 70%),
              radial-gradient(45% 55% at 10% 85%, rgba(120, 180, 255, 0.32), transparent 70%),
              linear-gradient(135deg, #eef0ff 0%, #f6f3ff 50%, #fcf5ff 100%);
  background-attachment: fixed;
  overflow-x: hidden;
}
a { color: inherit; text-decoration: none; }

/* Top Header */
.top-header {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  padding: 24px 5vw;
  display: flex;
  align-items: center;
  justify-content: space-between;
  z-index: 10;
}
.brand {
  display: flex;
  align-items: center;
  gap: 10px;
  font-family: 'Fredoka', sans-serif;
  font-weight: 700;
  font-size: 19px;
  letter-spacing: .05em;
  color: var(--ink);
}
.brand svg { width: 44px; height: 22px; }
.brand span {
  background: linear-gradient(90deg, #1c2766, #7b6cf6);
  -webkit-background-clip: text;
  background-clip: text;
  color: transparent;
}

/* Page Layout */
.auth-container {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 100px 6vw 50px;
  max-width: 1300px;
  margin: 0 auto;
  gap: 40px;
}

/* Left Illustration Panel */
.visual-panel {
  flex: 1;
  display: flex;
  align-items: center;
  justify-content: center;
  position: relative;
  min-height: 480px;
}
#avatarCanvas {
  width: 100%;
  max-width: 480px;
  height: 480px;
  display: block;
  filter: drop-shadow(0 15px 35px rgba(123, 108, 246, 0.25));
}

/* Right Card Panel */
.card-panel {
  flex: none;
  width: 100%;
  max-width: 470px;
}
.auth-card {
  background: var(--card);
  border: 1px solid rgba(214, 217, 251, 0.85);
  border-radius: 28px;
  padding: 34px 38px;
  box-shadow: 0 25px 60px -15px rgba(100, 90, 210, 0.18), 0 10px 25px -5px rgba(0, 0, 0, 0.03);
  position: relative;
  backdrop-filter: blur(8px);
}

/* Segmented Tab Pill */
.tab-switch {
  display: grid;
  grid-template-columns: 1fr 1fr;
  background: #eef2ff;
  border-radius: 14px;
  padding: 4px;
  gap: 4px;
  margin-bottom: 24px;
}
.tab-btn {
  text-align: center;
  padding: 10px 16px;
  font-size: 14px;
  font-weight: 600;
  color: var(--mute);
  border-radius: 10px;
  transition: all 0.2s ease;
  cursor: pointer;
  border: none;
  background: transparent;
}
.tab-btn.active {
  background: #ffffff;
  color: var(--ink);
  font-weight: 700;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
}

/* Role Tabs Switcher */
.role-tabs-wrapper {
  margin-bottom: 22px;
}
.role-tabs-label {
  display: flex;
  align-items: center;
  justify-content: space-between;
  font-size: 13px;
  font-weight: 700;
  color: var(--ink);
  margin-bottom: 9px;
}
.role-tabs-label .role-badge-tag {
  font-size: 11px;
  font-weight: 800;
  padding: 3px 9px;
  border-radius: 20px;
  background: rgba(123, 108, 246, 0.12);
  color: var(--violet);
  letter-spacing: 0.05em;
  transition: all 0.25s ease;
}
.role-tabs-label .role-badge-tag.tag-creator {
  background: rgba(194, 107, 240, 0.16);
  color: #9333ea;
}
.role-tabs {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 12px;
}
.role-tab-btn {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 12px 14px;
  border-radius: 16px;
  border: 1.5px solid var(--line);
  background: #fcfdff;
  cursor: pointer;
  transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
  text-align: left;
  position: relative;
  outline: none;
  width: 100%;
}
.role-tab-btn:hover {
  background: #ffffff;
  border-color: #b9c2f6;
  transform: translateY(-1px);
  box-shadow: 0 4px 14px rgba(100, 90, 210, 0.08);
}
.role-tab-btn .role-icon-box {
  width: 40px;
  height: 40px;
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  background: #eef2ff;
  color: #4338ca;
  transition: all 0.25s ease;
}
.role-tab-btn .role-icon-box svg {
  width: 20px;
  height: 20px;
}
.role-tab-btn .role-info {
  display: flex;
  flex-direction: column;
  min-width: 0;
}
.role-tab-btn .role-name {
  font-family: 'Fredoka', sans-serif;
  font-size: 15px;
  font-weight: 700;
  color: var(--ink);
  line-height: 1.2;
}
.role-tab-btn .role-tagline {
  font-size: 11px;
  color: var(--mute);
  margin-top: 2px;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}
.role-tab-btn .role-check {
  position: absolute;
  top: 8px;
  right: 8px;
  width: 18px;
  height: 18px;
  border-radius: 50%;
  background: transparent;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.2s ease;
}
.role-tab-btn .role-check svg {
  width: 11px;
  height: 11px;
  color: #ffffff;
  opacity: 0;
  transform: scale(0.5);
  transition: all 0.2s ease;
}

/* Active Member State */
.role-tab-btn.active.role-member {
  border-color: #4f46e5;
  background: #ffffff;
  box-shadow: 0 8px 24px -6px rgba(79, 70, 229, 0.22);
}
.role-tab-btn.active.role-member .role-icon-box {
  background: linear-gradient(135deg, #2b3a8f, #4f46e5 80%);
  color: #ffffff;
  box-shadow: 0 4px 10px rgba(79, 70, 229, 0.35);
}
.role-tab-btn.active.role-member .role-name {
  color: #312e81;
}
.role-tab-btn.active.role-member .role-check {
  background: #4f46e5;
}
.role-tab-btn.active.role-member .role-check svg {
  opacity: 1;
  transform: scale(1);
}

/* Active Creator State */
.role-tab-btn.active.role-creator {
  border-color: #9333ea;
  background: #ffffff;
  box-shadow: 0 8px 24px -6px rgba(147, 51, 234, 0.22);
}
.role-tab-btn.active.role-creator .role-icon-box {
  background: linear-gradient(135deg, #7b6cf6, #c26bf0 80%);
  color: #ffffff;
  box-shadow: 0 4px 10px rgba(147, 51, 234, 0.35);
}
.role-tab-btn.active.role-creator .role-name {
  color: #581c87;
}
.role-tab-btn.active.role-creator .role-check {
  background: #9333ea;
}
.role-tab-btn.active.role-creator .role-check svg {
  opacity: 1;
  transform: scale(1);
}

/* Card Header */
.card-title {
  font-family: 'Fredoka', sans-serif;
  font-size: 26px;
  font-weight: 700;
  color: var(--ink);
  margin-bottom: 6px;
  line-height: 1.2;
}
.card-subtitle {
  font-size: 14px;
  color: var(--mute);
  margin-bottom: 22px;
}

/* Form Groups */
.form-group {
  margin-bottom: 16px;
}
.form-label {
  display: block;
  font-size: 13px;
  font-weight: 700;
  color: var(--ink);
  margin-bottom: 7px;
}
.input-wrap {
  position: relative;
  display: flex;
  align-items: center;
}
.form-input {
  width: 100%;
  padding: 12px 16px;
  font-family: 'Nunito', sans-serif;
  font-size: 14px;
  color: var(--ink);
  background: #ffffff;
  border: 1.5px solid var(--line);
  border-radius: 12px;
  outline: none;
  transition: all 0.2s ease;
}
.form-input:focus {
  border-color: var(--violet);
  box-shadow: 0 0 0 3px rgba(123, 108, 246, 0.15);
}
.form-input::placeholder {
  color: #94a3b8;
}

/* Password Toggle */
.btn-toggle-pw {
  position: absolute;
  right: 10px;
  top: 50%;
  transform: translateY(-50%);
  background: none;
  border: none;
  color: var(--mute);
  width: 34px;
  height: 34px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  padding: 0;
  border-radius: 8px;
  transition: color 0.2s, background 0.2s;
}
.btn-toggle-pw:hover {
  color: var(--violet);
  background: #eef0ff;
}

/* Password Strength Indicator */
.pw-strength {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 5px;
  margin-top: 8px;
}
.strength-bar {
  height: 4px;
  background: #e2e8f0;
  border-radius: 2px;
  transition: background 0.3s ease;
}
.strength-bar.weak { background: #f87171; }
.strength-bar.fair { background: #fbbf24; }
.strength-bar.good { background: #60a5fa; }
.strength-bar.strong { background: #34d399; }

/* Submit Button */
.btn-submit {
  width: 100%;
  padding: 13px 20px;
  margin-top: 10px;
  margin-bottom: 18px;
  font-family: 'Nunito', sans-serif;
  font-size: 15px;
  font-weight: 700;
  color: #ffffff;
  background: linear-gradient(90deg, #2b3a8f, #7b6cf6 70%, #c26bf0);
  border: none;
  border-radius: 12px;
  cursor: pointer;
  box-shadow: 0 10px 24px -8px rgba(123, 108, 246, 0.65);
  transition: all 0.2s ease;
}
.btn-submit:hover {
  transform: translateY(-2px);
  box-shadow: 0 14px 28px -8px rgba(123, 108, 246, 0.75);
}
.btn-submit:active {
  transform: translateY(0);
}

/* Divider & Google Login */
.divider {
  display: flex;
  align-items: center;
  gap: 12px;
  margin: 10px 0 16px;
  color: #94a3b8;
  font-size: 12px;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: .04em;
}
.divider::before, .divider::after {
  content: "";
  flex: 1;
  height: 1px;
  background: var(--line);
}
.btn-google {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
  width: 100%;
  padding: 11px 18px;
  background: #ffffff;
  border: 1.5px solid var(--line);
  border-radius: 12px;
  color: var(--ink);
  font-size: 14px;
  font-weight: 700;
  transition: all 0.2s ease;
  margin-bottom: 18px;
}
.btn-google:hover {
  background: #f8faff;
  border-color: #b9c2f6;
  transform: translateY(-1px);
}

/* Card Bottom Footer */
.card-footer {
  text-align: center;
  font-size: 13.5px;
  color: var(--mute);
}
.card-footer a {
  color: var(--blue);
  font-weight: 700;
  text-decoration: underline;
  transition: color 0.2s;
}
.card-footer a:hover {
  color: var(--violet);
}

/* Alert Notification */
.alert {
  padding: 12px 16px;
  border-radius: 12px;
  font-size: 13px;
  font-weight: 600;
  margin-bottom: 16px;
  line-height: 1.4;
}
.alert-danger {
  background: #fee2e2;
  color: #b91c1c;
  border: 1px solid #fecaca;
}

/* Responsive */
@media (max-width: 960px) {
  .visual-panel { display: none; }
  .auth-container { justify-content: center; padding: 90px 4vw 40px; }
  .card-panel { max-width: 440px; }
}
@media (max-width: 480px) {
  .auth-container { padding: 76px 14px 30px; }
  .card-panel { padding: 24px 16px; border-radius: 20px; }
}
</style>
    @include('shared.favicon')
</head>
<body>

<header class="top-header">
  <a class="brand" href="/" aria-label="SkillConnect">
    <svg viewBox="0 0 64 32" fill="none">
      <defs>
        <linearGradient id="g" x1="0" x2="1">
          <stop offset="0" stop-color="#4d6bff"/>
          <stop offset="1" stop-color="#9b5cff"/>
        </linearGradient>
      </defs>
      <path d="M12 16C12 5 26 5 32 16C38 27 52 27 52 16C52 5 38 5 32 16C26 27 12 27 12 16Z" stroke="url(#g)" stroke-width="4" stroke-linejoin="round"/>
    </svg>
    <span>SKILL CONNECT</span>
  </a>
</header>

<main class="auth-container">
  <!-- Left Particle Avatar Illustration -->
  <div class="visual-panel">
    <canvas id="avatarCanvas" width="480" height="480" aria-label="Partikel ilustrasi profil pengguna"></canvas>
  </div>

  <!-- Right Form Card -->
  <div class="card-panel">
    @php
      $activeRole = old('role', request('role', 'member'));
      if (!in_array($activeRole, ['member', 'creator'])) {
        $activeRole = 'member';
      }
    @endphp
    <div class="auth-card">
      <!-- Tabs: Masuk / Daftar -->
      <div class="tab-switch">
        <a href="{{ route('login', ['role' => $activeRole]) }}" class="tab-btn" id="tab-link-login">Masuk</a>
        <a href="{{ route('register', ['role' => $activeRole]) }}" class="tab-btn active" id="tab-link-register">Daftar</a>
      </div>

      <h1 class="card-title">Buat akun SkillConnect</h1>
      <p class="card-subtitle" id="card-subtitle">
        {{ $activeRole === 'creator' ? 'Mulai publikasikan proyek dan rekrut talenta terbaik untuk tim Anda.' : 'Mulai bergabung ke proyek impian dan kembangkan keahlian terbaik Anda.' }}
      </p>

      {{-- Flash Message Single Error / Validation Errors --}}
      @if (session('error') || (isset($errors) && $errors->any()))
        <div class="alert alert-danger">
          @if (session('error'))
            <div>{{ session('error') }}</div>
          @endif
          @if (isset($errors) && $errors->any())
            @php
              $cleanErrors = array_filter($errors->all(), function($e) {
                return $e !== session('error');
              });
            @endphp
            @if (count($cleanErrors) === 1 && !session('error'))
              <div>{{ reset($cleanErrors) }}</div>
            @elseif (count($cleanErrors) > 0)
              <ul class="alert-list" style="margin: {{ session('error') ? '6px 0 0' : '0' }}; padding-left: 20px;">
                @foreach ($cleanErrors as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            @endif
          @endif
        </div>
      @endif

      <form action="{{ route('register') }}" method="POST">
        @csrf

        <!-- Tab Pemilihan Peran (Member vs Creator) -->
        <div class="role-tabs-wrapper">
          <div class="role-tabs-label">
            <span>Daftar Sebagai</span>
            <span class="role-badge-tag {{ $activeRole === 'creator' ? 'tag-creator' : '' }}" id="role-badge-tag">{{ strtoupper($activeRole) }}</span>
          </div>

          <div class="role-tabs" role="tablist" aria-label="Pilih peran akun">
            <button type="button" 
              class="role-tab-btn role-member {{ $activeRole === 'member' ? 'active' : '' }}" 
              id="tab-btn-member" 
              onclick="switchRole('member')" 
              role="tab" 
              aria-selected="{{ $activeRole === 'member' ? 'true' : 'false' }}">
              <div class="role-icon-box">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                  <circle cx="12" cy="7" r="4"/>
                </svg>
              </div>
              <div class="role-info">
                <span class="role-name">Member</span>
                <span class="role-tagline">Cari & Garap Proyek</span>
              </div>
              <div class="role-check">
                <svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                  <polyline points="2.5 6 4.8 8.5 9.5 3.5"/>
                </svg>
              </div>
            </button>

            <button type="button" 
              class="role-tab-btn role-creator {{ $activeRole === 'creator' ? 'active' : '' }}" 
              id="tab-btn-creator" 
              onclick="switchRole('creator')" 
              role="tab" 
              aria-selected="{{ $activeRole === 'creator' ? 'true' : 'false' }}">
              <div class="role-icon-box">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z"/>
                  <path d="m12 15-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-6 11a22.35 22.35 0 0 1-4 2z"/>
                  <path d="M9 12H4s.55-3.03 2-4c1.62-1.08 5 0 5 0"/>
                  <path d="M12 15v5s3.03-.55 4-2c1.08-1.62 0-5 0-5"/>
                </svg>
              </div>
              <div class="role-info">
                <span class="role-name">Creator</span>
                <span class="role-tagline">Buat & Kelola Proyek</span>
              </div>
              <div class="role-check">
                <svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                  <polyline points="2.5 6 4.8 8.5 9.5 3.5"/>
                </svg>
              </div>
            </button>
          </div>

          <!-- Hidden Form Radios for Payload -->
          <input type="radio" name="role" value="member" id="radio-member" {{ $activeRole === 'member' ? 'checked' : '' }} style="display: none;">
          <input type="radio" name="role" value="creator" id="radio-creator" {{ $activeRole === 'creator' ? 'checked' : '' }} style="display: none;">

          @error('role')
            <span class="error-message" style="color: #dc3545; font-size: 0.85rem; margin-top: 6px; display: block;">{{ $message }}</span>
          @enderror
        </div>

        <!-- Nama Lengkap -->
        <div class="form-group">
          <label class="form-label" for="name">Nama lengkap</label>
          <div class="input-wrap">
            <input type="text" id="name" name="name" class="form-input @error('name') is-invalid @enderror" placeholder="Nama lengkap" value="{{ old('name') }}" required autofocus>
          </div>
          @error('name')
            <span class="error-message" style="color: #dc3545; font-size: 0.85rem; margin-top: 4px; display: block;">{{ $message }}</span>
          @enderror
        </div>

        <!-- Email -->
        <div class="form-group">
          <label class="form-label" for="email">Email</label>
          <div class="input-wrap">
            <input type="email" id="email" name="email" class="form-input @error('email') is-invalid @enderror" placeholder="nama@email.com" value="{{ old('email') }}" required>
          </div>
          @error('email')
            <span class="error-message" style="color: #dc3545; font-size: 0.85rem; margin-top: 4px; display: block;">{{ $message }}</span>
          @enderror
        </div>

        <!-- Kata Sandi -->
        <div class="form-group">
          <label class="form-label" for="password">Kata sandi</label>
          <div class="input-wrap">
            <input type="password" id="password" name="password" class="form-input @error('password') is-invalid @enderror" placeholder="Minimal 8 karakter" required style="padding-right: 46px;">
            <button type="button" class="btn-toggle-pw" id="togglePassword" aria-label="Tampilkan kata sandi" title="Tampilkan kata sandi"><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg></button>
          </div>
          <!-- 4-segment strength bar -->
          <div class="pw-strength">
            <span class="strength-bar" id="bar1"></span>
            <span class="strength-bar" id="bar2"></span>
            <span class="strength-bar" id="bar3"></span>
            <span class="strength-bar" id="bar4"></span>
          </div>
          @error('password')
            <span class="error-message" style="color: #dc3545; font-size: 0.85rem; margin-top: 4px; display: block;">{{ $message }}</span>
          @enderror
        </div>

        <!-- Konfirmasi Kata Sandi -->
        <div class="form-group">
          <label class="form-label" for="password_confirmation">Konfirmasi kata sandi</label>
          <div class="input-wrap">
            <input type="password" id="password_confirmation" name="password_confirmation" class="form-input" placeholder="Ulangi kata sandi" required autocomplete="new-password" style="padding-right: 46px;">
            <button type="button" class="btn-toggle-pw" id="toggleConfirm" aria-label="Tampilkan kata sandi" title="Tampilkan kata sandi"><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg></button>
          </div>
        </div>

        <button type="submit" class="btn-submit" id="btn-submit-daftar">
          Daftar sebagai {{ $activeRole === 'creator' ? 'Creator' : 'Member' }}
        </button>
      </form>

      <div class="divider">atau</div>

      <a href="{{ route('google.login', ['role' => $activeRole]) }}" class="btn-google" id="btn-google-sso">
        <svg width="18" height="18" viewBox="0 0 24 24">
          <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
          <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
          <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/>
          <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/>
        </svg>
        <span id="label-google-sso">Daftar sebagai {{ $activeRole === 'creator' ? 'Creator' : 'Member' }} dengan Google</span>
      </a>
    </div>
  </div>
</main>

<script>
function switchRole(role) {
  const radioMember = document.getElementById('radio-member');
  const radioCreator = document.getElementById('radio-creator');
  const tabMember = document.getElementById('tab-btn-member');
  const tabCreator = document.getElementById('tab-btn-creator');
  const submitBtn = document.getElementById('btn-submit-daftar');
  const subTitle = document.getElementById('card-subtitle');
  const badgeTag = document.getElementById('role-badge-tag');
  const googleBtn = document.getElementById('btn-google-sso');
  const googleLabel = document.getElementById('label-google-sso');
  const footerLink = document.getElementById('footer-role-link');
  const tabLogin = document.getElementById('tab-link-login');

  const isCreator = role === 'creator';
  const roleName = isCreator ? 'Creator' : 'Member';

  if (isCreator) {
    if (radioCreator) radioCreator.checked = true;
    if (radioMember) radioMember.checked = false;
    if (tabMember) {
      tabMember.classList.remove('active');
      tabMember.setAttribute('aria-selected', 'false');
    }
    if (tabCreator) {
      tabCreator.classList.add('active');
      tabCreator.setAttribute('aria-selected', 'true');
    }
    if (badgeTag) {
      badgeTag.classList.add('tag-creator');
    }
    if (subTitle) {
      subTitle.textContent = 'Mulai publikasikan proyek dan rekrut talenta terbaik untuk tim Anda.';
    }
  } else {
    if (radioMember) radioMember.checked = true;
    if (radioCreator) radioCreator.checked = false;
    if (tabCreator) {
      tabCreator.classList.remove('active');
      tabCreator.setAttribute('aria-selected', 'false');
    }
    if (tabMember) {
      tabMember.classList.add('active');
      tabMember.setAttribute('aria-selected', 'true');
    }
    if (badgeTag) {
      badgeTag.classList.remove('tag-creator');
    }
    if (subTitle) {
      subTitle.textContent = 'Mulai bergabung ke proyek impian dan kembangkan keahlian terbaik Anda.';
    }
  }

  if (badgeTag) badgeTag.textContent = roleName.toUpperCase();
  if (submitBtn) submitBtn.textContent = 'Daftar sebagai ' + roleName;
  if (googleBtn) googleBtn.href = "{{ url('/auth/google') }}?role=" + role;
  if (googleLabel) googleLabel.textContent = 'Daftar sebagai ' + roleName + ' dengan Google';
  if (footerLink) {
    footerLink.href = "{{ route('login') }}?role=" + role;
    footerLink.textContent = 'Masuk sebagai ' + roleName;
  }
  if (tabLogin) {
    tabLogin.href = "{{ route('login') }}?role=" + role;
  }

  // Update query string in browser without reload
  try {
    const url = new URL(window.location);
    url.searchParams.set('role', role);
    window.history.replaceState({}, '', url);
  } catch(e) {}
}

function updateRegisterRole(role) {
  switchRole(role);
}
</script>

<script>
// Toggle Password Visibility
const eyeOpenSvg = '<svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>';
const eyeOffSvg = '<svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19m-6.72-1.07a3 3 0 11-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>';
const togglePw = (btnId, inputId) => {
  const btn = document.getElementById(btnId);
  const input = document.getElementById(inputId);
  if (!btn || !input) return;
  btn.addEventListener('click', () => {
    const show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    btn.innerHTML = show ? eyeOffSvg : eyeOpenSvg;
    btn.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
    btn.setAttribute('title', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
  });
};
togglePw('togglePassword', 'password');
togglePw('toggleConfirm', 'password_confirmation');

// Password Strength Meter
const pwInput = document.getElementById('password');
const bars = [document.getElementById('bar1'), document.getElementById('bar2'), document.getElementById('bar3'), document.getElementById('bar4')];
if (pwInput) {
  pwInput.addEventListener('input', () => {
    const val = pwInput.value;
    let score = 0;
    if (val.length >= 8) score++;
    if (/[A-Z]/.test(val) && /[a-z]/.test(val)) score++;
    if (/[0-9]/.test(val)) score++;
    if (/[^A-Za-z0-9]/.test(val)) score++;

    bars.forEach((b, i) => {
      b.className = 'strength-bar';
      if (val.length > 0 && i < score) {
        if (score === 1) b.classList.add('weak');
        else if (score === 2) b.classList.add('fair');
        else if (score === 3) b.classList.add('good');
        else if (score >= 4) b.classList.add('strong');
      }
    });
  });
}

// Particle Avatar Canvas Illustration
(function() {
  const canvas = document.getElementById('avatarCanvas');
  if (!canvas) return;
  const ctx = canvas.getContext('2d');
  let width, height, dpr;
  const particles = [];
  const mouse = { x: -999, y: -999 };

  function resize() {
    dpr = window.devicePixelRatio || 1;
    const rect = canvas.getBoundingClientRect();
    width = rect.width || 480;
    height = rect.height || 480;
    canvas.width = width * dpr;
    canvas.height = height * dpr;
    ctx.scale(dpr, dpr);
  }

  // Generate target shapes for avatar: head circle, body arc, and plus badge
  function generateTargets() {
    const targets = [];
    const cx = 230, cy = 250;

    // 1. Head circle: center (cx, cy - 40), radius 55
    const headRadius = 55;
    for (let i = 0; i < 300; i++) {
      const angle = Math.random() * Math.PI * 2;
      const r = headRadius + (Math.random() - 0.5) * 8;
      targets.push({
        x: cx + Math.cos(angle) * r,
        y: (cy - 50) + Math.sin(angle) * r,
        colorRatio: (angle / (Math.PI * 2))
      });
    }

    // 2. Shoulders / Chest curve (stippled dots along arc)
    for (let i = 0; i < 550; i++) {
      const u = Math.random();
      const angle = Math.PI * 0.12 + u * Math.PI * 0.76; // arc across shoulders
      const rx = 100 + (Math.random() - 0.5) * 14;
      const ry = 80 + (Math.random() - 0.5) * 14;
      const x = cx + Math.cos(angle) * rx * 1.05;
      const y = (cy + 75) - Math.sin(angle) * ry;
      targets.push({
        x: x,
        y: y,
        colorRatio: u
      });
    }

    // Inner shoulder fill dots
    for (let i = 0; i < 180; i++) {
      const angle = Math.PI * 0.2 + Math.random() * Math.PI * 0.6;
      const r = 40 + Math.random() * 45;
      targets.push({
        x: cx + Math.cos(angle) * r * 1.1,
        y: (cy + 78) - Math.sin(angle) * r * 0.8,
        colorRatio: Math.random()
      });
    }

    // 3. Plus badge: center (cx + 65, cy - 85), radius 24
    const bx = cx + 72, by = cy - 90, br = 26;
    // Badge circle
    for (let i = 0; i < 160; i++) {
      const angle = Math.random() * Math.PI * 2;
      const r = br + (Math.random() - 0.5) * 5;
      targets.push({
        x: bx + Math.cos(angle) * r,
        y: by + Math.sin(angle) * r,
        colorRatio: 0.8
      });
    }
    // Plus cross horizontal
    for (let i = 0; i < 40; i++) {
      targets.push({
        x: bx - 12 + Math.random() * 24,
        y: by + (Math.random() - 0.5) * 4,
        colorRatio: 0.9
      });
    }
    // Plus cross vertical
    for (let i = 0; i < 40; i++) {
      targets.push({
        x: bx + (Math.random() - 0.5) * 4,
        y: by - 12 + Math.random() * 24,
        colorRatio: 0.9
      });
    }

    return targets;
  }

  function init() {
    const targets = generateTargets();
    particles.length = 0;
    const colors = [
      'rgba(43, 58, 143, 0.85)',   // deep blue
      'rgba(79, 95, 224, 0.85)',   // royal blue
      'rgba(123, 108, 246, 0.9)',  // violet
      'rgba(176, 73, 224, 0.85)',  // purple
      'rgba(194, 107, 240, 0.85)'  // magenta
    ];

    targets.forEach((t) => {
      const cIndex = Math.min(colors.length - 1, Math.floor(t.colorRatio * colors.length));
      particles.push({
        origX: t.x,
        origY: t.y,
        x: t.x + (Math.random() - 0.5) * 40,
        y: t.y + (Math.random() - 0.5) * 40,
        vx: 0,
        vy: 0,
        color: colors[cIndex],
        size: 1.6 + Math.random() * 1.5,
        phase: Math.random() * Math.PI * 2
      });
    });
  }

  function animate(time) {
    ctx.clearRect(0, 0, width, height);

    const t = time * 0.002;
    for (let i = 0; i < particles.length; i++) {
      const p = particles[i];
      // Subtle organic floating
      const targetX = p.origX + Math.sin(t + p.phase) * 2;
      const targetY = p.origY + Math.cos(t + p.phase) * 2.5;

      // Mouse repulsion
      const dx = p.x - mouse.x;
      const dy = p.y - mouse.y;
      const dist = Math.sqrt(dx * dx + dy * dy);
      if (dist < 70 && dist > 0) {
        const force = (1 - dist / 70) * 8;
        p.vx += (dx / dist) * force;
        p.vy += (dy / dist) * force;
      }

      // Spring to target
      p.vx += (targetX - p.x) * 0.05;
      p.vy += (targetY - p.y) * 0.05;
      p.vx *= 0.82;
      p.vy *= 0.82;

      p.x += p.vx;
      p.y += p.vy;

      ctx.fillStyle = p.color;
      ctx.beginPath();
      ctx.arc(p.x, p.y, p.size, 0, Math.PI * 2);
      ctx.fill();
    }

    requestAnimationFrame(animate);
  }

  canvas.addEventListener('mousemove', (e) => {
    const rect = canvas.getBoundingClientRect();
    mouse.x = e.clientX - rect.left;
    mouse.y = e.clientY - rect.top;
  });
  canvas.addEventListener('mouseleave', () => {
    mouse.x = -999;
    mouse.y = -999;
  });

  window.addEventListener('resize', () => {
    resize();
    init();
  });

  resize();
  init();
  requestAnimationFrame(animate);
})();
</script>
</body>
</html>
