<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login | Employee Evaluation Tool</title>
  <link rel="icon" type="image/png" href="{{ asset('images/minsu-logo.png') }}">
  <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
  <style>
    body{margin:0;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Helvetica,Arial,"Noto Sans";background:#052e16;color:var(--text);min-height:100vh}
    .auth-background{position:fixed;inset:0;background-size:cover;background-position:center;filter:brightness(0.5);z-index:0;opacity:0.9}
    .auth-background::after{content:'';position:absolute;inset:0;background:linear-gradient(120deg,rgba(4,47,32,0.95),rgba(13,148,84,0.65));mix-blend-mode:multiply}
    .auth-wrapper{position:relative;z-index:1;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:24px 14px}
    .auth-card{width:100%;max-width:860px;display:flex;border-radius:28px;overflow:hidden;box-shadow:0 28px 60px rgba(2,6,23,0.28);border:1px solid rgba(255,255,255,0.4);background:rgba(247,249,246,0.9);backdrop-filter:blur(18px);-webkit-backdrop-filter:blur(18px)}
    .auth-pane{flex:1;position:relative}
    .auth-pane-visual{flex:1;background:radial-gradient(circle at 20% 20%,rgba(200,162,0,0.35),rgba(3,62,24,0.85));display:flex;align-items:center;justify-content:center;padding:26px}
    .auth-pane-visual::before{content:'';position:absolute;inset:0;background:url('{{ asset('images/hero-green-blur.jpg') }}') center/cover;opacity:0.25}
    .auth-visual-inner{position:relative;z-index:1;text-align:center;color:#fff;max-width:360px}
    .auth-logo-ring{width:220px;height:220px;border-radius:50%;margin:0 auto 18px;display:flex;align-items:center;justify-content:center;background:rgba(10,43,24,0.65);border:3px solid rgba(255,255,255,0.35);box-shadow:0 15px 28px rgba(0,0,0,0.3)}
    .auth-logo-ring img{width:170px;height:170px;border-radius:50%;object-fit:cover;border:4px solid rgba(255,255,255,0.7)}
    .auth-visual-inner h2{margin:0;font-size:26px;font-weight:800;line-height:1.15}
    .auth-visual-inner p{margin:10px 0 0;font-size:16px;color:rgba(255,255,255,0.9)}
    .auth-pane-form{flex:1;padding:34px 40px;background:linear-gradient(180deg,#fdfdfd,#f5f9f6);display:flex;flex-direction:column;justify-content:center}
    .auth-form-eyebrow{text-transform:uppercase;font-weight:700;color:var(--primary-1);letter-spacing:.24px;margin:0 0 8px;font-size:12px}
    .auth-form-title{margin:0;font-size:26px;font-weight:800;color:#0b1a10}
    .auth-form-subtitle{margin:4px 0 20px;font-size:14px;color:var(--muted)}
    form{display:flex;flex-direction:column;gap:14px}
    .input-field{position:relative}
    .input-field input{width:100%;padding:12px 44px 12px 14px;border-radius:12px;border:1px solid var(--border);font-size:14px;font-weight:500;color:var(--text);background:#fff;box-shadow:0 8px 18px rgba(11,107,58,0.08)}
    .input-field input:focus{outline:2px solid rgba(11,107,58,0.2);border-color:var(--primary-1)}
    .input-icon{position:absolute;right:16px;top:50%;transform:translateY(-50%);color:var(--primary-1);font-size:18px}
    .password-field{position:relative}
    .password-field input{padding-right:54px}
    .password-toggle{position:absolute;right:12px;top:50%;transform:translateY(-50%);background:transparent;border:0;padding:4px;display:inline-flex;align-items:center;justify-content:center;color:var(--primary-1);cursor:pointer}
    .password-toggle svg{width:21px;height:21px;display:block}
    .password-toggle .eye-open{display:none}
    .password-toggle[data-visible="true"] .eye-open{display:block}
    .password-toggle[data-visible="true"] .eye-closed{display:none}
    .password-toggle[data-visible="false"] .eye-open{display:none}
    .password-toggle[data-visible="false"] .eye-closed{display:block}
    .form-btn{border:0;border-radius:14px;padding:12px;font-size:15px;font-weight:700;background:#f2c200;color:#0b1a10;cursor:pointer;box-shadow:0 16px 28px rgba(241,194,15,0.28);transition:all .2s}
    .form-btn:hover{filter:brightness(0.97);transform:translateY(-1px)}
    .auth-links{margin-top:20px;display:flex;flex-wrap:wrap;gap:12px;align-items:center;justify-content:space-between;font-size:13px}
    .home-link{color:var(--primary-1);font-weight:700;text-decoration:none;display:inline-flex;align-items:center;gap:6px}
    .home-link span{font-size:18px;line-height:1}
    .muted-link{color:var(--muted);text-decoration:none;font-weight:600}
    .muted-link:hover,.home-link:hover{opacity:.8}
    .auth-alert{background:#fee2e2;color:#991b1b;padding:10px 12px;border-radius:10px;border:1px solid #f87171;text-align:center;font-weight:600}
    @media(max-width:1024px){.auth-card{flex-direction:column;max-width:640px}.auth-pane-visual{padding:24px}.auth-pane-form{padding:28px}}
    @media(max-width:520px){.auth-logo-ring{width:180px;height:180px}.auth-logo-ring img{width:140px;height:140px}.auth-pane-form{padding:24px 20px}.auth-links{flex-direction:column;align-items:flex-start}}
  </style>
</head>
<body>
  <div class="auth-background" style="background-image:url('{{ asset('images/hero-green-blur.jpg') }}')" aria-hidden="true"></div>
  <div class="auth-wrapper">
    <div class="auth-card">
      <div class="auth-pane auth-pane-visual">
        <div class="auth-visual-inner">
          <div class="auth-logo-ring">
            <img src="{{ asset('images/minsu-logo.png') }}" alt="Mindoro State University seal">
          </div>
          <h2>Mindoro State University</h2>
          <p>Employee Job Evaluation Tool</p>
        </div>
      </div>
      <div class="auth-pane auth-pane-form">
        <p class="auth-form-eyebrow">Admin & Employee Portal</p>
        <h1 class="auth-form-title">Employee Job Evaluation Tool</h1>
        <p class="auth-form-subtitle">Sign in to start your session</p>

        @if(session('error'))
          <div class="auth-alert">{{ session('error') }}</div>
        @endif

        <form method="POST" action="/login">
          @csrf
          <div class="input-field">
            <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
            <span class="input-icon">&#9993;</span>
          </div>
          <div class="input-field password-field">
            <input type="password" name="password" id="loginPassword" placeholder="Password" required>
            <button type="button" class="password-toggle" data-toggle-password="loginPassword" data-visible="false" aria-label="Toggle password visibility">
              <svg class="eye-open" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M1 12c2.5-4.5 7-7 11-7s8.5 2.5 11 7c-2.5 4.5-7 7-11 7S3.5 16.5 1 12Z"/>
                <circle cx="12" cy="12" r="3"/>
              </svg>
              <svg class="eye-closed" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M1 12c2.5-4.5 7-7 11-7 2.2 0 4.3.6 6.2 1.8"/>
                <path d="M22 12c-2.5 4.5-7 7-11 7-2.2 0-4.3-.6-6.2-1.8"/>
                <path d="M3 3l18 18"/>
              </svg>
            </button>
          </div>
          <button class="form-btn" type="submit">Sign In</button>
        </form>

        <div class="auth-links">
          <a class="home-link" href="{{ route('landing') }}"><span>&larr;</span> Back home</a>
          <a class="muted-link" href="{{ route('register') }}">Need an account? Create one</a>
        </div>
      </div>
    </div>
  </div>
  <script>
  document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-toggle-password]')?.forEach(btn => {
      btn.addEventListener('click', () => {
        const target = document.getElementById(btn.dataset.togglePassword);
        if (!target) return;
        const revealing = target.type === 'password';
        target.type = revealing ? 'text' : 'password';
        btn.setAttribute('data-visible', revealing ? 'true' : 'false');
      });
    });
  });
  </script>
</body>
</html>
