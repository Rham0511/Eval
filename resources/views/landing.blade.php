<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Employee Job Evaluation Tool</title>
  <link rel="icon" type="image/png" href="{{ asset('images/minsu-logo.png') }}">
  <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar">
    <div class="container nav-inner">
      <div class="nav-brand">
        <img src="{{ asset('images/minsu-logo.png') }}" alt="MINSU Logo" width="48" height="48" style="border-radius:50%;object-fit:cover;border:2px solid #c8a200">
        <div>
          <p class="site-title">Employee Job Evaluation Tool</p>
          <span style="font-size:13px;color:var(--muted);font-weight:600">Mindoro State University</span>
        </div>
      </div>
      <div class="nav-links">
        <a href="#about">About</a>
        <a href="#campus">Campus</a>
        <a href="#features">Highlights</a>
      </div>
      <div class="nav-actions">
        <a href="#about" class="btn btn-secondary">Explore Tool</a>
        <a href="/login" class="btn btn-primary">Login</a>
      </div>
    </div>
  </nav>

  <main>
    @php
      $heroSlides = [
        [
          'file' => 'images/hero-campus-1.jpg',
          'fallback' => 'https://www.minsu.edu.ph/sites/default/files/styles/slideshow_large/public/2023-05/minsu-main-campus_0.jpg',
          'label' => 'Mindoro State University • Bongabong Campus'
        ],
        [
          'file' => 'images/hero-campus-2.jpg',
          'fallback' => 'https://www.minsu.edu.ph/sites/default/files/inline-images/minsu-main-campus.jpg',
          'label' => 'Main Campus Central Grounds'
        ],
        [
          'file' => 'images/hero-campus-3.jpg',
          'fallback' => 'https://www.minsu.edu.ph/sites/default/files/inline-images/minsu-library.jpg',
          'label' => 'Bongabong Campus • Library'
        ],
        [
          'file' => 'images/hero-campus-5.jpg',
          'fallback' => 'https://www.minsu.edu.ph/sites/default/files/inline-images/minsu-greenery.jpg',
          'label' => 'Calapan Campus • Library'
        ],
        [
          'file' => 'images/hero-campus-4.jpg',
          'fallback' => 'https://www.minsu.edu.ph/sites/default/files/styles/slideshow_large/public/2019-09/minsu-lab-high-school-campus.jpg',
          'label' => 'Main Campus • Library'
        ],
      ];
    @endphp
    <!-- Hero -->
    <section class="hero">
      <div class="container hero-grid">
        <div class="hero-content">
          <div class="hero-badges">
            <span class="hero-badge">University-wide Evaluations</span>
            <span class="hero-badge">AI Insights Ready</span>
          </div>
          <h1>Empower MINSU Personnel with Guided Performance Reviews</h1>
          <p class="hero-sub">Centralize evaluator feedback, track coaching plans, and celebrate achievements through a unified Mindoro State University experience.</p>
          <div class="hero-ctas">
            <a href="/login" class="btn btn-primary">Get Started</a>
            <a href="#campus" class="btn btn-secondary">See MINSU Culture</a>
          </div>
          <div class="focus-stats">
            <div class="stat-pill">
              <strong>120+</strong>
              <span>Evaluations Logged</span>
            </div>
            <div class="stat-pill">
              <strong>45%</strong>
              <span>Faster Feedback</span>
            </div>
            <div class="stat-pill">
              <strong>24/7</strong>
              <span>Access Anywhere</span>
            </div>
          </div>
        </div>

        <div class="hero-media">
          <div class="hero-slider" id="heroSlider">
            @foreach ($heroSlides as $index => $slide)
              <div class="hero-slide {{ $loop->first ? 'active' : '' }}">
                <img src="{{ asset($slide['file']) }}" data-fallback="{{ $slide['fallback'] }}" alt="{{ $slide['label'] }}" loading="lazy">
                <div class="slide-caption">{{ $slide['label'] }}</div>
              </div>
            @endforeach
          </div>
          <button class="hero-nav prev" id="heroPrev" type="button" aria-label="Previous campus photo">&#x2039;</button>
          <button class="hero-nav next" id="heroNext" type="button" aria-label="Next campus photo">&#x203A;</button>
          <div class="hero-dots" id="heroSliderDots">
            @foreach ($heroSlides as $index => $slide)
              <button type="button" data-slide="{{ $index }}" class="{{ $loop->first ? 'active' : '' }}" aria-label="Show {{ $slide['label'] }}"></button>
            @endforeach
          </div>
        </div>
      </div>
    </section>

    <!-- About / Highlights -->
    <section id="about" class="system-highlight">
      <div class="container">
        <p style="text-transform:uppercase;color:var(--accent);font-weight:700;letter-spacing:.3px;margin:0">Purpose-built for Job Order Employees</p>
        <h2 style="font-size:32px;margin:6px 0 10px;color:var(--primary-1)">Transparent, data-driven evaluation journeys.</h2>
        <p style="color:var(--muted);max-width:780px">From assigning evaluators to delivering growth suggestions, every step of the system is honed to Mindoro State University standards. Capture qualitative notes, quantify criteria, and notify employees instantly.</p>

        <div class="highlight-grid">
          <div class="highlight-card">
            <h3>Evaluator Links</h3>
            <p>Generate secure, one-time links to ensure each evaluation remains authentic and traceable.</p>
          </div>
          <div class="highlight-card">
            <h3>Insights Dashboard</h3>
            <p>Spot top performers and areas for improvement with digestible charts and score trends.</p>
          </div>
          <div class="highlight-card">
            <h3>Employee Guidance</h3>
            <p>Auto-send improvement nudges and recognition badges to each employee dashboard.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Campus Showcase -->
    <section id="campus" class="campus-showcase">
      <div class="container">
        <p style="text-transform:uppercase;color:#92400e;font-weight:700;margin:0">Mindoro State University pride</p>
        <h2 style="margin:6px 0 10px;font-size:30px;color:var(--primary-1)">Grounded in the culture of excellence across MINSU campuses.</h2>
        <p style="color:var(--muted);max-width:760px">Celebrate the people behind the service. These glimpses from our campuses remind us that evaluation is about nurturing the community.</p>

        <div class="gallery-grid">
          <div class="gallery-card">
            <img src="{{ asset('images/gallery-main-campus.jpg') }}" alt="MINSU main campus quad" loading="lazy" onerror="this.onerror=null;this.src='https://www.minsu.edu.ph/sites/default/files/inline-images/minsu-main-campus.jpg';">
            <span>Main Campus</span>
          </div>
          <div class="gallery-card">
            <img src="{{ asset('images/gallery-library.jpg') }}" alt="Mindoro State University library" loading="lazy" onerror="this.onerror=null;this.src='https://www.minsu.edu.ph/sites/default/files/inline-images/minsu-library.jpg';">
            <span>Learning Spaces</span>
          </div>
          <div class="gallery-card">
            <img src="{{ asset('images/gallery-greenery.jpg') }}" alt="MINSU greeneries" loading="lazy" onerror="this.onerror=null;this.src='https://www.minsu.edu.ph/sites/default/files/inline-images/minsu-greenery.jpg';">
            <span>Green Campus Life</span>
          </div>
        </div>
      </div>
    </section>

    <!-- Feature cards -->
    <section id="features" class="feature-section">
      <div class="container">
        <p style="text-transform:uppercase;color:var(--accent);font-weight:700;margin:0">Why teams love it</p>
        <h2 style="font-size:30px;margin:6px 0 12px;color:var(--primary-1)">Designed for admins, evaluators, and employees alike.</h2>

        <div class="feature-cards">
          <div class="feature-card">
            <h3>One-click assignments</h3>
            <p>Choose evaluator–employee pairs and deploy evaluation links without leaving the dashboard.</p>
          </div>
          <div class="feature-card">
            <h3>Smart notifications</h3>
            <p>Alert employees to new feedback, highlight wins, and prompt improvement plans automatically.</p>
          </div>
          <div class="feature-card">
            <h3>Progress archiving</h3>
            <p>Securely store evaluation history so leaders can reference trends for merit and development.</p>
          </div>
          <div class="feature-card">
            <h3>Responsive access</h3>
            <p>Optimized for desktops and tablets so evaluators can work wherever they are on campus.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- CTA -->
    <section class="cta-shell">
      <div class="container">
        <div class="cta-card">
          <h2>Ready to uplift every job order employee?</h2>
          <p>Launch the Employee Job Evaluation Tool and keep performance conversations meaningful.</p>
          <div class="cta-actions">
            <a href="/login" class="btn btn-primary">Launch Dashboard</a>
            <a href="#about" class="btn btn-secondary" style="background:transparent;color:#fff;border-color:#fff">Watch Overview</a>
          </div>
        </div>
      </div>
    </section>
  </main>

  <!-- Footer -->
  <footer class="site-footer">
    <div class="container">&copy; {{ date('Y') }} Employee Evaluation Tool • Mindoro State University</div>
  </footer>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const slider = document.getElementById('heroSlider');
      if (!slider) return;

      const slides = Array.from(slider.querySelectorAll('.hero-slide'));
      const dots = Array.from(document.querySelectorAll('#heroSliderDots button'));
      const prev = document.getElementById('heroPrev');
      const next = document.getElementById('heroNext');
      let current = 0;
      let timer;

      slides.forEach(slide => {
        const img = slide.querySelector('img');
        const fallback = img.dataset.fallback;
        if (fallback) {
          img.onerror = function () {
            if (img.src === fallback) return;
            img.onerror = null;
            img.src = fallback;
          };
        }
      });

      const goToSlide = (index) => {
        current = (index + slides.length) % slides.length;
        slides.forEach((slide, idx) => slide.classList.toggle('active', idx === current));
        dots.forEach((dot, idx) => dot.classList.toggle('active', idx === current));
      };

      const nextSlide = () => goToSlide(current + 1);
      const prevSlide = () => goToSlide(current - 1);

      const startAuto = () => {
        stopAuto();
        timer = setInterval(nextSlide, 7000);
      };

      const stopAuto = () => {
        if (timer) {
          clearInterval(timer);
          timer = null;
        }
      };

      next?.addEventListener('click', () => {
        nextSlide();
        startAuto();
      });

      prev?.addEventListener('click', () => {
        prevSlide();
        startAuto();
      });

      dots.forEach((dot, idx) => {
        dot.addEventListener('click', () => {
          goToSlide(idx);
          startAuto();
        });
      });

      slider.addEventListener('mouseenter', stopAuto);
      slider.addEventListener('mouseleave', startAuto);

      startAuto();
    });
  </script>
</body>
</html>
