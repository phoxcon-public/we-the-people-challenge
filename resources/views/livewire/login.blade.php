<main>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Oswald:wght@700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">

    <section class="hero">
        <div class="hero-bg"></div>
      
        <div class="hero-container">
            <div class="hero-left">
                <h1 class="hero-headline fade-in-up delay-1">
                    THE FUTURE IS BUILT BY <span class="gold">THE PEOPLE.</span>
                </h1>
                <div class="hero-tagline fade-in-up delay-2">
                    <span class="hero-tagline-text">TRUTH. LEADERSHIP. STEWARDSHIP. TRANSFORMATION.</span>
                    <span class="hero-tagline-line"></span>
                </div>
                <p class="hero-description fade-in-up delay-3">
                    The We The People Challenge is a leadership and transformation movement designed to develop
                    builders,
                    strengthen communities, and restore our future.
                </p>
                <p class="hero-cta-text fade-in-up delay-4">Are you ready to build?</p>
            </div>

            <div class="hero-right fade-in-up delay-5">
                <div class="login-card">
                    <h2 class="login-title">WELCOME BACK</h2>
                    <p class="login-subtitle">Login to your account</p>

                    <form id="loginForm" wire:submit="login">
                        <div class="form-group">
                            <label class="form-label" for="email">Email Address</label>
                            <input type="email" id="email" class="form-input" placeholder="Email" required
                                wire:model="email">
                            @error('email')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="password">Password</label>
                            <div class="form-input-wrapper">
                                <input type="password" id="password" class="form-input with-icon" wire:model="password"
                                    placeholder="Password" required>
                                <button type="button" class="input-toggle" id="togglePassword"
                                    aria-label="Toggle password visibility">
                                    <svg id="eyeIcon" width="18" height="18" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg>
                                    <svg id="eyeOffIcon" width="18" height="18" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" style="display: none;">
                                        <path
                                            d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24" />
                                        <line x1="1" y1="1" x2="23" y2="23" />
                                    </svg>
                                </button>
                            </div>
                            @error('password')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-row">
                            <label class="checkbox-wrapper">
                                <input type="checkbox" id="remember" wire:model="remember">
                                <span class="checkbox-label">Remember Me</span>
                            </label>
                            <a href="{{ route('reset-password') }}" class="forgot-link" wire:navigate>Forgot
                                Password?</a>
                        </div>

                        <button type="submit" class="login-btn">
                            <span wire:loading.remove>Login</span>
                            <span wire:loading>Logging in...</span>
                        </button>
                    </form>

                    <p class="login-footer">
                        Don't have an account? <a href="{{ route('register') }}" wire:navigate>Apply Now</a>
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== PILLARS SECTION ===== -->
    <section class="pillars">
        <div class="pillars-container">
            <div class="section-heading reveal">
                <span class="section-heading-line"></span>
                <span class="section-heading-text">YOU WILL DEVELOP.</span>
                <span class="section-heading-line"></span>
            </div>

            <div class="pillars-grid">
                <div class="pillar-card reveal">
                    <div class="pillar-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5h3a2.5 2.5 0 0 1 2.5 2.5V12" />
                            <path d="M18 9h1.5a2.5 2.5 0 0 0 0-5h-3a2.5 2.5 0 0 0-2.5 2.5V12" />
                            <circle cx="12" cy="7" r="3" />
                            <path d="M8 21v-2a4 4 0 0 1 8 0v2" />
                            <path d="M12 14v7" />
                        </svg>
                    </div>
                    <h3 class="pillar-title">LEADERSHIP</h3>
                    <p class="pillar-desc">Build the mindset and skills to lead with purpose.</p>
                </div>

                <div class="pillar-card reveal">
                    <div class="pillar-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10" />
                            <polyline points="12 6 12 12 16 14" />
                        </svg>
                    </div>
                    <h3 class="pillar-title">DISCIPLINE</h3>
                    <p class="pillar-desc">Develop daily habits that create lasting impact.</p>
                </div>

                <div class="pillar-card reveal">
                    <div class="pillar-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                            <circle cx="9" cy="7" r="4" />
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                        </svg>
                    </div>
                    <h3 class="pillar-title">TEAMWORK</h3>
                    <p class="pillar-desc">Work with a team to solve real problems.</p>
                </div>

                <div class="pillar-card reveal">
                    <div class="pillar-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path
                                d="M15 14c.2-1 .7-1.7 1.5-2.5 1-.9 1.5-2.2 1.5-3.5A6 6 0 0 0 6 8c0 1 .2 2.2 1.5 3.5.7.7 1.3 1.5 1.5 2.5" />
                            <path d="M9 18h6" />
                            <path d="M10 22h4" />
                        </svg>
                    </div>
                    <h3 class="pillar-title">INNOVATION</h3>
                    <p class="pillar-desc">Create solutions that strengthen communities.</p>
                </div>

                <div class="pillar-card reveal">
                    <div class="pillar-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                        </svg>
                    </div>
                    <h3 class="pillar-title">STEWARDSHIP</h3>
                    <p class="pillar-desc">Protect resources. Build responsibly. Leave a legacy.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== TWO ROADS SECTION ===== -->
    <section class="two-roads reveal">
        <h2 class="two-roads-heading">TWO ROADS. TWO FUTURES. ONE CHOICE.</h2>
        <p class="two-roads-subtext">Every decision you make today shapes the world you will live in tomorrow.</p>
        <a href="#" class="two-roads-btn">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10" />
                <polygon points="10 8 16 12 10 16 10 8" />
            </svg>
            WATCH THE TWO ROADS EXPERIENCE
        </a>
    </section>

    <!-- ===== STATS SECTION ===== -->
    <section class="stats">
        <div class="stats-divider"></div>
        <div class="stats-grid">
            <div class="stat-item reveal">
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path
                            d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
                    </svg>
                </div>
                <p class="stat-number">10,000+</p>
                <p class="stat-label">LIVES IMPACTED</p>
            </div>

            <div class="stat-item reveal">
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                        <polyline points="9 22 9 12 15 12 15 22" />
                    </svg>
                </div>
                <p class="stat-number">100+</p>
                <p class="stat-label">COMMUNITIES</p>
            </div>

            <div class="stat-item reveal">
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <polyline points="12 6 12 12 16 14" />
                    </svg>
                </div>
                <p class="stat-number">1M+</p>
                <p class="stat-label">HOURS INVESTED</p>
            </div>

            <div class="stat-item reveal">
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                        <circle cx="12" cy="7" r="4" />
                    </svg>
                </div>
                <p class="stat-number">1</p>
                <p class="stat-label">GOAL</p>
                <p class="stat-label">TRANSFORMATION</p>
            </div>
        </div>
    </section>

    <!-- ===== BOTTOM BANNER ===== -->
    {{-- <div class="bottom-banner">
        <span class="bottom-banner-text">MAIN HOMEPAGE / LOGIN</span>
    </div> --}}


</main>
@script
    <script>
        // ===== PASSWORD TOGGLE =====
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');
        const eyeOffIcon = document.getElementById('eyeOffIcon');

        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            eyeIcon.style.display = type === 'password' ? 'block' : 'none';
            eyeOffIcon.style.display = type === 'password' ? 'none' : 'block';
        });

        // ===== SCROLL REVEAL =====
        const revealElements = document.querySelectorAll('.reveal');

        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    revealObserver.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -40px 0px'
        });

        revealElements.forEach(el => revealObserver.observe(el));
    </script>
@endscript
