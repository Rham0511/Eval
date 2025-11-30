<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Register | Employee</title>
  <link rel="icon" type="image/png" href="{{ asset('images/minsu-logo.png') }}">
  <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
  <style>
    body{margin:0;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Helvetica,Arial,"Noto Sans";background:#052e16;color:var(--text);min-height:100vh}
    .auth-background{position:fixed;inset:0;background-size:cover;background-position:center;filter:brightness(0.5);z-index:0;opacity:0.9}
    .auth-background::after{content:'';position:absolute;inset:0;background:linear-gradient(120deg,rgba(4,47,32,0.95),rgba(13,148,84,0.65));mix-blend-mode:multiply}
    .auth-wrapper{position:relative;z-index:1;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:24px 14px}
    .auth-card{width:100%;max-width:980px;display:flex;border-radius:28px;overflow:hidden;box-shadow:0 28px 60px rgba(2,6,23,0.32);border:1px solid rgba(255,255,255,0.45);background:rgba(247,249,246,0.92);backdrop-filter:blur(18px);-webkit-backdrop-filter:blur(18px)}
    .auth-pane{flex:1;position:relative}
    .auth-pane-visual{flex:0.95;background:radial-gradient(circle at 20% 20%,rgba(200,162,0,0.35),rgba(3,62,24,0.85));display:flex;align-items:center;justify-content:center;padding:28px}
    .auth-pane-visual::before{content:'';position:absolute;inset:0;background:url('{{ asset('images/hero-green-blur.jpg') }}') center/cover;opacity:0.25}
    .auth-visual-inner{position:relative;z-index:1;text-align:center;color:#fff;max-width:360px}
    .auth-logo-ring{width:210px;height:210px;border-radius:50%;margin:0 auto 18px;display:flex;align-items:center;justify-content:center;background:rgba(10,43,24,0.65);border:3px solid rgba(255,255,255,0.35);box-shadow:0 15px 28px rgba(0,0,0,0.3)}
    .auth-logo-ring img{width:165px;height:165px;border-radius:50%;object-fit:cover;border:4px solid rgba(255,255,255,0.7)}
    .auth-visual-inner h2{margin:0;font-size:26px;font-weight:800;line-height:1.15}
    .auth-visual-inner p{margin:10px 0 0;font-size:16px;color:rgba(255,255,255,0.9)}
    .auth-pane-form{flex:1.05;padding:36px 42px;background:linear-gradient(180deg,#fdfdfd,#f5f9f6);display:flex;flex-direction:column;justify-content:center}
    .auth-form-eyebrow{text-transform:uppercase;font-weight:700;color:var(--primary-1);letter-spacing:.24px;margin:0 0 8px;font-size:12px}
    .auth-form-title{margin:0;font-size:28px;font-weight:800;color:#0b1a10}
    .auth-form-subtitle{margin:4px 0 24px;font-size:14px;color:var(--muted)}
    .auth-alert{background:#fee2e2;color:#991b1b;padding:10px 12px;border-radius:10px;border:1px solid #f87171;font-weight:600;margin-bottom:16px}
    .stepper{display:flex;gap:8px;margin-bottom:18px}
    .stepper-item{flex:1;display:flex;align-items:center;gap:10px;padding:10px 12px;border-radius:14px;border:1px solid rgba(11,107,58,0.15);background:#fff;font-size:13px;font-weight:600;color:#0b1a10;opacity:0.65;transition:.2s}
    .stepper-item .stepper-count{width:30px;height:30px;border-radius:50%;border:2px solid rgba(11,107,58,0.4);display:inline-flex;align-items:center;justify-content:center;font-weight:800}
    .stepper-item.active{opacity:1;border-color:var(--primary-1);box-shadow:0 10px 18px rgba(11,107,58,0.1)}
    .stepper-item.active .stepper-count{background:var(--primary-1);color:#fff;border-color:var(--primary-1)}
    .stepper-item.completed{opacity:1;border-color:#059669;background:rgba(5,150,105,0.08)}
    .stepper-item.completed .stepper-count{background:#059669;color:#fff;border-color:#059669}
    .form-steps{position:relative;min-height:320px}
    .form-step{display:none;animation:fade .2s ease}
    .form-step.active{display:block}
    @keyframes fade{from{opacity:0;transform:translateY(6px)}to{opacity:1;transform:translateY(0)}}
    .input-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:14px}
    .input-field{display:flex;flex-direction:column}
    .input-field label{font-weight:600;color:var(--primary-1);margin-bottom:6px;font-size:13px;text-transform:uppercase;letter-spacing:.4px}
    .input-control{width:100%;padding:12px 44px 12px 14px;border-radius:12px;border:1px solid var(--border);font-size:14px;font-weight:500;color:var(--text);background:#fff;box-shadow:0 8px 18px rgba(11,107,58,0.08)}
    .input-control:focus{outline:2px solid rgba(11,107,58,0.2);border-color:var(--primary-1)}
    .input-select{padding:12px 14px}
    .password-field{position:relative}
    .password-field .input-control{padding-right:54px}
    .password-toggle{position:absolute;right:14px;top:calc(67%);transform:translateY(-50%);background:transparent;border:0;padding:4px;display:inline-flex;align-items:center;justify-content:center;color:var(--primary-1);cursor:pointer}
    .password-toggle svg{width:21px;height:21px;display:block}
    .password-toggle .eye-open{display:none}
    .password-toggle[data-visible="true"] .eye-open{display:block}
    .password-toggle[data-visible="true"] .eye-closed{display:none}
    .password-toggle[data-visible="false"] .eye-open{display:none}
    .password-toggle[data-visible="false"] .eye-closed{display:block}
    .photo-upload{display:flex;align-items:center;gap:16px;padding:18px;border:1px dashed var(--border);border-radius:16px;background:rgba(11,107,58,0.03)}
    .photo-preview{width:86px;height:86px;border-radius:50%;overflow:hidden;border:3px solid var(--primary-1);background:#e2e8f0;display:inline-flex;align-items:center;justify-content:center;font-weight:700;color:#0b1a10;flex:0 0 86px;aspect-ratio:1/1}
    .photo-preview img{width:100%;height:100%;object-fit:cover;border-radius:50%;display:block}
    .photo-preview span{font-size:28px}
    .photo-upload button{border:0;background:#0f9d58;color:#fff;padding:10px 14px;border-radius:12px;font-weight:700;cursor:pointer;box-shadow:0 10px 18px rgba(15,157,88,0.24)}
    .photo-hint{font-size:12px;color:var(--muted);margin-top:4px}
    .step-controls{display:flex;align-items:center;justify-content:space-between;margin-top:12px;gap:12px;flex-wrap:wrap}
    .step-indicator{font-size:13px;font-weight:600;color:var(--muted)}
    .step-btn{padding:11px 18px;border-radius:14px;border:1px solid var(--border);background:#fff;font-weight:700;color:var(--primary-1);cursor:pointer;box-shadow:0 10px 18px rgba(11,107,58,0.05)}
    .step-btn[disabled]{opacity:0.35;cursor:not-allowed}
    .form-btn{border:0;border-radius:14px;padding:12px 20px;font-size:15px;font-weight:700;background:#0b6b3a;color:#fff;cursor:pointer;box-shadow:0 14px 24px rgba(11,107,58,0.26);transition:all .2s;display:inline-flex;align-items:center;justify-content:center}
    .form-btn:hover{filter:brightness(1.03);transform:translateY(-1px)}
    .info-chip{display:inline-flex;align-items:center;gap:8px;margin-top:10px;background:rgba(11,107,58,0.08);color:var(--primary-1);padding:10px 12px;border-radius:11px;font-size:12px;font-weight:600;border:1px solid rgba(11,107,58,0.2)}
    .info-chip svg{width:16px;height:16px}
    .auth-links{margin-top:20px;display:flex;flex-wrap:wrap;gap:12px;align-items:center;justify-content:space-between;font-size:13px}
    .home-link{color:var(--primary-1);font-weight:700;text-decoration:none;display:inline-flex;align-items:center;gap:6px}
    .home-link span{font-size:18px;line-height:1}
    .muted-link{color:var(--muted);text-decoration:none;font-weight:600}
    .muted-link:hover,.home-link:hover{opacity:.8}
    @media(max-width:1080px){.auth-card{flex-direction:column;max-width:700px}.auth-pane-visual{padding:24px}.auth-pane-form{padding:30px}}
    @media(max-width:520px){.auth-logo-ring{width:170px;height:170px}.auth-logo-ring img{width:135px;height:135px}.auth-pane-form{padding:24px 20px}.auth-links{flex-direction:column;align-items:flex-start}.stepper{flex-direction:column}}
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
          <div style="margin-top:26px;text-align:left;font-size:14px;line-height:1.6;color:rgba(255,255,255,0.9)">
            <strong>3 Easy Steps</strong>
            <ul style="padding-left:18px;margin:10px 0 0">
              <li>Provide your personal information</li>
              <li>Share employment details</li>
              <li>Secure your account & upload a photo</li>
            </ul>
          </div>
        </div>
      </div>
      <div class="auth-pane auth-pane-form">
        <p class="auth-form-eyebrow">Employee Sign-up</p>
        <h1 class="auth-form-title">Create Your Account</h1>
        <p class="auth-form-subtitle">Register to receive evaluations and monitor your progress.</p>

        @if($errors->any())
          <div class="auth-alert">
            <ul style="margin:0;padding-left:18px;font-size:14px">
              @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data" id="employeeRegisterForm">
          @csrf
          <div class="stepper" id="registerStepper">
            <div class="stepper-item active" data-step-index="0">
              <span class="stepper-count">1</span>
              <div>
                <div>Personal</div>
                <small style="color:var(--muted)">Identity</small>
              </div>
            </div>
            <div class="stepper-item" data-step-index="1">
              <span class="stepper-count">2</span>
              <div>
                <div>Employment</div>
                <small style="color:var(--muted)">Details</small>
              </div>
            </div>
            <div class="stepper-item" data-step-index="2">
              <span class="stepper-count">3</span>
              <div>
                <div>Security</div>
                <small style="color:var(--muted)">Password & Photo</small>
              </div>
            </div>
          </div>

          <div class="form-steps">
            <section class="form-step active" data-step="0">
              <div class="input-grid">
                <div class="input-field">
                  <label>Full Name<span style="color:#dc2626"> *</span></label>
                  <input class="input-control" name="name" placeholder="Juan Dela Cruz" value="{{ old('name') }}" required autofocus>
                </div>
                <div class="input-field">
                  <label>Email Address<span style="color:#dc2626"> *</span></label>
                  <input class="input-control" type="email" name="email" placeholder="your.email@example.com" value="{{ old('email') }}" required>
                </div>
              </div>
            </section>

            <section class="form-step" data-step="1">
              <div class="input-grid">
                <div class="input-field">
                  <label>Position / Title<span style="color:#dc2626"> *</span></label>
                  <input class="input-control" name="position" placeholder="e.g., Administrative Assistant" value="{{ old('position') }}" required>
                </div>
                <div class="input-field">
                  <label>Department<span style="color:#dc2626"> *</span></label>
                  <select class="input-control input-select" name="department" required>
                    <option value="" disabled {{ old('department') ? '' : 'selected' }}>Select Department</option>
                    @php($departments = ['Human Resources','Information Technology','Finance','Operations','Marketing','Academic Affairs','Administration','Other'])
                    @foreach($departments as $dept)
                      <option value="{{ $dept }}" {{ old('department') === $dept ? 'selected' : '' }}>{{ $dept }}</option>
                    @endforeach
                  </select>
                </div>
                <div class="input-field">
                  <label>Date Hired<span style="color:#dc2626"> *</span></label>
                  <input class="input-control" type="date" name="date_hired" value="{{ old('date_hired') }}" required>
                </div>
              </div>
            </section>

            <section class="form-step" data-step="2">
              <div class="input-grid">
                <div class="input-field password-field">
                  <label>Password<span style="color:#dc2626"> *</span></label>
                  <input class="input-control" type="password" name="password" id="registerPassword" placeholder="Minimum 6 characters" required>
                  <button type="button" class="password-toggle" data-toggle-password="registerPassword" data-visible="false" aria-label="Toggle password visibility">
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
                <div class="input-field password-field">
                  <label>Confirm Password<span style="color:#dc2626"> *</span></label>
                  <input class="input-control" type="password" name="password_confirmation" id="registerPasswordConfirm" placeholder="Confirm password" required>
                  <button type="button" class="password-toggle" data-toggle-password="registerPasswordConfirm" data-visible="false" aria-label="Toggle password visibility">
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
              </div>
              <div class="input-field" style="margin-top:18px">
                <label>Profile Photo</label>
                <div class="photo-upload">
                  <div class="photo-preview" id="photoPreview">
                    @if(old('name'))
                      <span>{{ strtoupper(substr(old('name'), 0, 1)) }}</span>
                    @else
                      <span>?</span>
                    @endif
                  </div>
                  <div>
                    <p style="margin:0 0 8px;font-weight:600;color:#0b1a10">Upload a clear headshot (optional but recommended)</p>
                    <input type="file" name="profile_photo" id="profilePhotoInput" accept="image/*" style="display:none">
                    <button type="button" id="profileUploadBtn">Choose Image</button>
                    <div class="photo-hint">PNG or JPG, up to 2MB. Your photo appears on dashboards and evaluations.</div>
                  </div>
                </div>
              </div>
            </section>
          </div>

          <div class="step-controls">
            <button type="button" class="step-btn" data-prev disabled>Previous</button>
            <div class="step-indicator" id="stepCounter">Step 1 of 3</div>
            <div style="display:flex;gap:10px">
              <button type="button" class="step-btn" data-next>Next Step</button>
              <button class="form-btn" type="submit" data-submit style="display:none">Submit for Approval</button>
            </div>
          </div>

          <div class="info-chip">
            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M12 22C17.5228 22 22 17.5228 22 12C22 6.477 17.5228 2 12 2C6.477 2 2 6.477 2 12C2 17.5228 6.477 22 12 22Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M12 16V12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M12 8H12.01" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            Account requires admin approval before sign in.
          </div>
        </form>

        <div class="auth-links">
          <a class="home-link" href="{{ route('landing') }}"><span>&larr;</span> Back home</a>
          <a class="muted-link" href="{{ route('login') }}">Already have an account? Sign in</a>
        </div>
      </div>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const steps = Array.from(document.querySelectorAll('.form-step'));
      const stepperItems = Array.from(document.querySelectorAll('.stepper-item'));
      const prevBtn = document.querySelector('[data-prev]');
      const nextBtn = document.querySelector('[data-next]');
      const submitBtn = document.querySelector('[data-submit]');
      const stepCounter = document.getElementById('stepCounter');
      let currentStep = 0;

      function updateUI() {
        steps.forEach((step, idx) => step.classList.toggle('active', idx === currentStep));
        stepperItems.forEach((item, idx) => {
          item.classList.toggle('active', idx === currentStep);
          item.classList.toggle('completed', idx < currentStep);
        });
        prevBtn.disabled = currentStep === 0;
        if (stepCounter) stepCounter.textContent = `Step ${currentStep + 1} of ${steps.length}`;
        if (nextBtn) nextBtn.style.display = currentStep === steps.length - 1 ? 'none' : 'inline-flex';
        if (submitBtn) submitBtn.style.display = currentStep === steps.length - 1 ? 'inline-flex' : 'none';
      }

      function validateStep() {
        const activeFields = steps[currentStep].querySelectorAll('input, select');
        for (const field of activeFields) {
          if (!field.checkValidity()) {
            field.reportValidity();
            return false;
          }
        }
        return true;
      }

      nextBtn?.addEventListener('click', () => {
        if (!validateStep()) return;
        if (currentStep < steps.length - 1) {
          currentStep++;
          updateUI();
        }
      });

      prevBtn?.addEventListener('click', () => {
        if (currentStep > 0) {
          currentStep--;
          updateUI();
        }
      });

      updateUI();

      document.querySelectorAll('[data-toggle-password]')?.forEach(btn => {
        btn.addEventListener('click', () => {
          const target = document.getElementById(btn.dataset.togglePassword);
          if (!target) return;
          const isHidden = target.type === 'password';
          target.type = isHidden ? 'text' : 'password';
          btn.setAttribute('data-visible', isHidden ? 'true' : 'false');
        });
      });

      const uploadBtn = document.getElementById('profileUploadBtn');
      const fileInput = document.getElementById('profilePhotoInput');
      const preview = document.getElementById('photoPreview');
      uploadBtn?.addEventListener('click', () => fileInput?.click());
      fileInput?.addEventListener('change', () => {
        const file = fileInput.files?.[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = e => {
          if (preview) {
            preview.innerHTML = `<img src="${e.target.result}" alt="Preview">`;
          }
        };
        reader.readAsDataURL(file);
      });
    });
  </script>
</body>
</html>
