<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Verifikasi Email OTP - SkillConnect</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700&family=Nunito:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
:root {
  --ink: #1c2766;
  --mute: #5b6594;
  --line: #dfe3f8;
  --blue: #2b3a8f;
  --violet: #7b6cf6;
  --card: #ffffff;
}
* { box-sizing: border-box; margin: 0; padding: 0; }
body {
  min-height: 100vh;
  background: linear-gradient(155deg, #eef0ff 0%, #f5f1ff 50%, #e8f0ff 100%);
  color: var(--ink);
  font-family: 'Nunito', system-ui, sans-serif;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 24px 16px;
}
.otp-card {
  width: 100%;
  max-width: 440px;
  background: var(--card);
  border: 1.5px solid var(--line);
  border-radius: 24px;
  padding: 32px 28px;
  box-shadow: 0 24px 60px -20px rgba(43, 58, 143, 0.22);
}
.brand {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  text-decoration: none;
  margin-bottom: 18px;
}
.brand span {
  font-family: 'Fredoka', sans-serif;
  font-weight: 700;
  font-size: 18px;
  letter-spacing: .04em;
  background: linear-gradient(90deg, #1c2766, #7b6cf6);
  -webkit-background-clip: text;
  background-clip: text;
  color: transparent;
}
.otp-icon {
  width: 56px;
  height: 56px;
  border-radius: 16px;
  background: linear-gradient(135deg, #eef0ff, #f4ebff);
  border: 1.5px solid #d6d9fb;
  color: #4f5fe0;
  display: flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 14px;
}
h1 {
  font-family: 'Fredoka', sans-serif;
  font-size: 24px;
  color: var(--ink);
  margin-bottom: 6px;
}
.desc {
  font-size: 14px;
  color: var(--mute);
  line-height: 1.55;
  margin-bottom: 20px;
}
.alert {
  padding: 12px 14px;
  border-radius: 12px;
  font-size: 13px;
  font-weight: 700;
  margin-bottom: 16px;
  line-height: 1.5;
}
.alert-success { background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; }
.alert-error { background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; }
.alert-info { background: #eef2ff; border: 1px solid #c7d2fe; color: #3730a3; }
.form-group { margin-bottom: 16px; }
label {
  display: block;
  font-size: 13px;
  font-weight: 700;
  color: var(--ink);
  margin-bottom: 6px;
}
input[type="email"], input[type="text"] {
  width: 100%;
  padding: 12px 14px;
  border: 1.5px solid var(--line);
  border-radius: 12px;
  font-family: inherit;
  font-size: 14.5px;
  color: var(--ink);
  background: #f9faff;
  outline: none;
  transition: border-color .2s, box-shadow .2s;
}
input:focus {
  border-color: var(--violet);
  box-shadow: 0 0 0 3px rgba(123, 108, 246, 0.16);
  background: #fff;
}
.otp-input {
  text-align: center;
  font-family: 'Fredoka', monospace;
  font-size: 26px !important;
  font-weight: 700;
  letter-spacing: 0.45em;
  padding-left: 20px !important;
}
.btn-pri {
  width: 100%;
  padding: 13px 18px;
  border: none;
  border-radius: 12px;
  background: linear-gradient(135deg, #2b3a8f, #7b6cf6);
  color: #fff;
  font-family: inherit;
  font-size: 14.5px;
  font-weight: 800;
  cursor: pointer;
  box-shadow: 0 10px 24px -8px rgba(123, 108, 246, 0.65);
  transition: transform .15s ease, box-shadow .15s ease;
}
.btn-pri:hover { transform: translateY(-1px); }
.resend-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 10px;
  margin-top: 16px;
  padding-top: 16px;
  border-top: 1px solid #edf0ff;
  font-size: 13px;
  color: var(--mute);
}
.btn-resend {
  background: #eef2ff;
  border: 1px solid #c7d2fe;
  color: #3730a3;
  font-family: inherit;
  font-weight: 700;
  font-size: 12.5px;
  padding: 8px 14px;
  border-radius: 10px;
  cursor: pointer;
}
.btn-resend:disabled {
  opacity: 0.55;
  cursor: not-allowed;
}
.back-link {
  display: block;
  text-align: center;
  margin-top: 16px;
  font-size: 13px;
  font-weight: 700;
  color: var(--mute);
  text-decoration: none;
}
.back-link:hover { color: var(--ink); text-decoration: underline; }
</style>
    @include('shared.favicon')
</head>
<body>
  <main class="otp-card">
    <a class="brand" href="{{ url('/') }}">
      <svg width="36" height="18" viewBox="0 0 64 32" fill="none">
        <defs><linearGradient id="otp_g" x1="0" x2="1"><stop offset="0" stop-color="#4d6bff"/><stop offset="1" stop-color="#9b5cff"/></linearGradient></defs>
        <path d="M12 16C12 5 26 5 32 16C38 27 52 27 52 16C52 5 38 5 32 16C26 27 12 27 12 16Z" stroke="url(#otp_g)" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
      <span>SKILL CONNECT</span>
    </a>

    <div class="otp-icon">
      <svg width="26" height="26" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
    </div>

    <h1>Verifikasi Kode OTP</h1>
    <p class="desc">
      Masukkan kode OTP 6 digit yang telah dikirim ke alamat email Gmail Anda untuk mengaktifkan akun.
    </p>

    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
      <div class="alert alert-error">{{ $errors->first() }}</div>
    @endif

    @if(session('otp_preview_code'))
      <div class="alert alert-info">
        Mode Mail Log Aktif — Kode OTP Anda: <strong style="font-size:15px; letter-spacing:2px;">{{ session('otp_preview_code') }}</strong>
      </div>
    @endif

    <form action="{{ route('verification.otp.verify') }}" method="POST">
      @csrf
      <div class="form-group">
        <label for="otp_email">Email Terdaftar</label>
        <input type="email" id="otp_email" name="email" value="{{ old('email', $email) }}" placeholder="nama@gmail.com" required>
      </div>

      <div class="form-group">
        <label for="otp_code">Kode OTP (6 Digit)</label>
        <input type="text" id="otp_code" name="otp" class="otp-input" maxlength="6" inputmode="numeric" pattern="\d{6}" placeholder="000000" required autofocus autocomplete="one-time-code">
      </div>

      <button type="submit" class="btn-pri">Verifikasi Email Sekarang</button>
    </form>

    <div class="resend-row">
      <span>Tidak menerima kode?</span>
      <form action="{{ route('verification.otp.resend') }}" method="POST" style="margin:0;">
        @csrf
        <input type="hidden" name="email" id="resendEmailInput" value="{{ old('email', $email) }}">
        <button type="submit" class="btn-resend" id="btnResendOtp">Kirim Ulang OTP</button>
      </form>
    </div>

    <a href="{{ url('/#masuk') }}" class="back-link">&larr; Kembali ke halaman Masuk</a>
  </main>

  <script>
    const emailInput = document.getElementById('otp_email');
    const resendEmail = document.getElementById('resendEmailInput');
    if (emailInput && resendEmail) {
      emailInput.addEventListener('input', function() {
        resendEmail.value = this.value;
      });
    }
    const otpInput = document.getElementById('otp_code');
    if (otpInput) {
      otpInput.addEventListener('input', function() {
        this.value = this.value.replace(/\D/g, '').slice(0, 6);
      });
    }
  </script>
</body>
</html>
