@php
    $isAuthenticated = false;
    try {
        $isAuthenticated = auth()->check();
    } catch (\Throwable $e) {
        $isAuthenticated = false;
    }

    $homeUrl = $isAuthenticated ? route('dashboard') : route('welcome');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>404 — SkillConnect</title>
<meta name="description" content="Halaman yang Anda cari tidak ditemukan di SkillConnect.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700&family=Nunito:wght@400;500;600;700;800&display=swap" rel="stylesheet">
@include('shared.favicon')
<style>
*, *::before, *::after {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
}

:root {
  --ink: #1c2766;
  --mute: #5b6594;
  --line: #d6d9fb;
  --blue: #2b3a8f;
  --violet: #7b6cf6;
  --purple: #c26bf0;
}

html, body {
  min-height: 100vh;
  font-family: 'Nunito', system-ui, -apple-system, sans-serif;
  color: var(--ink);
  background:
    radial-gradient(50% 60% at 25% 30%, rgba(123, 108, 246, 0.18), transparent 70%),
    radial-gradient(45% 55% at 80% 20%, rgba(236, 170, 255, 0.28), transparent 70%),
    radial-gradient(45% 55% at 50% 90%, rgba(120, 180, 255, 0.22), transparent 70%),
    linear-gradient(155deg, #eef0ff 0%, #f6f3ff 52%, #fbf6ff 100%);
  display: flex;
  flex-direction: column;
}

a {
  color: inherit;
  text-decoration: none;
}

a:focus-visible,
button:focus-visible {
  outline: 2.5px solid var(--violet);
  outline-offset: 3px;
}

.page {
  flex: 1;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  text-align: center;
  padding: 32px 20px;
}

.brand {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  font-family: 'Fredoka', sans-serif;
  font-weight: 700;
  font-size: 18px;
  letter-spacing: 0.05em;
  margin-bottom: 36px;
}

.brand svg {
  width: 42px;
  height: 21px;
}

.brand span {
  background: linear-gradient(90deg, #1c2766, #7b6cf6);
  -webkit-background-clip: text;
  background-clip: text;
  color: transparent;
}

.code-wrap {
  position: relative;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 12px;
}

.code-wrap::before {
  content: "";
  position: absolute;
  width: 220px;
  height: 120px;
  border-radius: 999px;
  background: radial-gradient(circle, rgba(123, 108, 246, 0.22), transparent 70%);
  filter: blur(18px);
  pointer-events: none;
}

.code {
  position: relative;
  font-family: 'Fredoka', sans-serif;
  font-size: clamp(96px, 20vw, 156px);
  font-weight: 700;
  line-height: 0.95;
  letter-spacing: 0.02em;
  background: linear-gradient(135deg, #1c2766 0%, #4d6bff 48%, #7b6cf6 76%, #c26bf0 100%);
  -webkit-background-clip: text;
  background-clip: text;
  color: transparent;
  user-select: none;
}

.title {
  font-family: 'Fredoka', sans-serif;
  font-size: clamp(22px, 3.6vw, 30px);
  font-weight: 600;
  color: var(--ink);
  margin-bottom: 10px;
}

.desc {
  max-width: 420px;
  font-size: 15px;
  line-height: 1.65;
  color: var(--mute);
  margin-bottom: 30px;
}

.actions {
  display: flex;
  align-items: center;
  justify-content: center;
  flex-wrap: wrap;
  gap: 12px;
}

.btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  padding: 12px 24px;
  border-radius: 14px;
  font-family: 'Nunito', sans-serif;
  font-size: 14.5px;
  font-weight: 700;
  cursor: pointer;
  border: 1.5px solid transparent;
  transition: transform 0.18s ease, box-shadow 0.2s ease, background 0.2s ease, border-color 0.2s ease;
}

.btn-primary {
  background: linear-gradient(90deg, #2b3a8f, #7b6cf6 70%, #c26bf0);
  color: #ffffff;
  box-shadow: 0 12px 24px -10px rgba(123, 108, 246, 0.55);
}

.btn-primary:hover {
  transform: translateY(-2px);
  box-shadow: 0 16px 28px -10px rgba(123, 108, 246, 0.7);
}

.btn-secondary {
  background: rgba(255, 255, 255, 0.85);
  color: var(--ink);
  border-color: var(--line);
  backdrop-filter: blur(8px);
}

.btn-secondary:hover {
  background: #ffffff;
  border-color: #b7bff6;
  transform: translateY(-2px);
}

@media (max-width: 480px) {
  .brand {
    margin-bottom: 28px;
  }

  .actions {
    width: 100%;
    max-width: 300px;
    flex-direction: column;
  }

  .btn {
    width: 100%;
  }
}
</style>
</head>
<body>
<main class="page">
  <a class="brand" href="{{ route('welcome') }}" aria-label="SkillConnect">
    <svg viewBox="0 0 64 32" fill="none" aria-hidden="true">
      <defs>
        <linearGradient id="scBrandGrad" x1="0" x2="1">
          <stop offset="0" stop-color="#4d6bff"/>
          <stop offset="1" stop-color="#9b5cff"/>
        </linearGradient>
      </defs>
      <path d="M12 16C12 5 26 5 32 16C38 27 52 27 52 16C52 5 38 5 32 16C26 27 12 27 12 16Z" stroke="url(#scBrandGrad)" stroke-width="4" stroke-linejoin="round"/>
    </svg>
    <span>SKILL CONNECT</span>
  </a>

  <div class="code-wrap">
    <div class="code">404</div>
  </div>

  <h1 class="title">Halaman Tidak Ditemukan</h1>
  <p class="desc">
    Maaf, halaman yang Anda cari tidak tersedia atau mungkin sudah dipindahkan.
  </p>

  <div class="actions">
    <a href="{{ $homeUrl }}" class="btn btn-primary">
      {{ $isAuthenticated ? 'Kembali ke Dashboard' : 'Kembali ke Beranda' }}
    </a>
    <button type="button" class="btn btn-secondary" onclick="goBackSafely()">
      Kembali
    </button>
  </div>
</main>

<script>
function goBackSafely() {
  if (window.history.length > 1 && document.referrer && document.referrer.indexOf(window.location.origin) === 0) {
    window.history.back();
  } else {
    window.location.href = @json($homeUrl);
  }
}
</script>
</body>
</html>
