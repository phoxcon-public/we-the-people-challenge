<main>
    <style>
        /* Gold gradient text */
        .text-gold-gradient {
            background: linear-gradient(135deg, #D4B86A 0%, #C8A951 50%, #B8993F 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Step circle styling */
        .step-circle {
            width: 64px;
            height: 64px;
            border: 2px solid #C8A951;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            transition: all 0.3s ease;
        }

        .step-circle:hover {
            background-color: rgba(200, 169, 81, 0.1);
            transform: scale(1.05);
        }

        /* Connecting line between steps */
        .step-connector {
            position: absolute;
            top: 32px;
            left: 50%;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, #C8A951 0%, #2A2A2A 100%);
            z-index: -1;
        }

        /* Track card hover effect */
        .track-card {
            position: relative;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .track-card::before {
            content: '';
            position: absolute;
            inset: 0;
            border: 1px solid rgba(200, 169, 81, 0.2);
            transition: all 0.4s ease;
            z-index: 2;
            pointer-events: none;
        }

        .track-card:hover::before {
            border-color: rgba(200, 169, 81, 0.6);
        }

        .track-card:hover {
            transform: translateY(-8px);
        }

        .track-card:hover .track-image {
            transform: scale(1.08);
        }

        .track-image {
            transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Gold overlay at bottom of track cards */
        .track-card .gold-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #C8A951, #D4B86A);
            transform: scaleX(0);
            transition: transform 0.4s ease;
        }

        .track-card:hover .gold-overlay {
            transform: scaleX(1);
        }

        /* Story card styling */
        .story-card {
            transition: all 0.4s ease;
        }

        .story-card:hover {
            transform: translateY(-6px);
        }

        .story-card:hover .story-image {
            transform: scale(1.05);
        }

        .story-image {
            transition: transform 0.5s ease;
        }



        /* Scroll animations */
        .fade-up {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.7s ease, transform 0.7s ease;
        }

        .fade-up.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .fade-up-delay-1 {
            transition-delay: 0.1s;
        }

        .fade-up-delay-2 {
            transition-delay: 0.2s;
        }

        .fade-up-delay-3 {
            transition-delay: 0.3s;
        }

        .fade-up-delay-4 {
            transition-delay: 0.4s;
        }

        /* Subtle noise texture overlay */
        .noise-overlay::before {
            content: '';
            position: fixed;
            inset: 0;
            opacity: 0.03;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)'/%3E%3C/svg%3E");
            pointer-events: none;
            z-index: 9999;
        }

        /* Story section with gradient border top */
        .stories-section {
            position: relative;
        }

        .stories-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(200, 169, 81, 0.4), transparent);
        }

        /* Play button on story card */
        .play-btn {
            width: 40px;
            height: 40px;
            background: rgba(200, 169, 81, 0.2);
            border: 1px solid rgba(200, 169, 81, 0.5);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .play-btn:hover {
            background: rgba(200, 169, 81, 0.4);
            transform: scale(1.1);
        }

        /* Scrollbar styling */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #0A0A0A;
        }

        ::-webkit-scrollbar-thumb {
            background: #2A2A2A;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #3A3A3A;
        }


        /* Step number styling */
        .step-number {
            position: absolute;
            top: -10px;
            right: -10px;
            width: 28px;
            height: 28px;
            background: #C8A951;
            color: #0A0A0A;
            font-size: 12px;
            font-weight: 700;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Responsive step connector */
        @media (max-width: 1023px) {
            .step-connector {
                display: none;
            }
        }
    </style>
    <!-- Page Header Section -->
    <section class="pt-24 lg:pt-32 pb-12 lg:pb-16 px-4 sm:px-6 lg:px-12 xl:px-20">
        <div class="max-w-7xl mx-auto text-center fade-up visible">
            <h1 class="font-display text-3xl sm:text-4xl lg:text-5xl xl:text-6xl tracking-wide text-white mb-3">THE
                CHALLENGE</h1>
            <nav class="text-xs tracking-[0.2em] uppercase">
                <a href="{{ route('home') }}" wire:navigate class="text-brand-gold">Home</a>
                <span class="text-brand-gold mx-2">/</span>
                <span class="text-brand-gold">Challenge</span>
            </nav>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="py-12 lg:py-20 px-4 sm:px-6 lg:px-12 xl:px-20">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-12 lg:mb-16 fade-up">
                <h2 class="font-display text-2xl sm:text-3xl lg:text-4xl tracking-wide text-white mb-3">HOW IT WORKS
                </h2>
                <p class="text-white/50 text-sm lg:text-base tracking-wide">A simple process. A life-changing journey.
                </p>
            </div>

            <div class="relative grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-8 lg:gap-6">
                <!-- Step 1: Apply -->
                <div class="flex flex-col items-center text-center fade-up fade-up-delay-1">
                    <div class="step-circle mb-4 relative">
                        <span class="step-number">1</span>
                        <i class="fas fa-clipboard-list text-gold text-xl"></i>
                    </div>
                    <h3 class="text-gold text-xs tracking-[0.2em] uppercase font-semibold mb-2">APPLY</h3>
                    <p class="text-white/50 text-xs leading-relaxed max-w-[160px]">Apply with your application and
                        skills</p>
                </div>

                <!-- Step 2: Train -->
                <div class="flex flex-col items-center text-center fade-up fade-up-delay-2">
                    <div class="step-circle mb-4 relative">
                        <span class="step-number">2</span>
                        <i class="fas fa-award text-gold text-xl"></i>
                    </div>
                    <h3 class="text-gold text-xs tracking-[0.2em] uppercase font-semibold mb-2">TRAIN</h3>
                    <p class="text-white/50 text-xs leading-relaxed max-w-[160px]">Complete the training, refine your
                        skills</p>
                </div>

                <!-- Step 3: Build -->
                <div class="flex flex-col items-center text-center fade-up fade-up-delay-3">
                    <div class="step-circle mb-4 relative">
                        <span class="step-number">3</span>
                        <i class="fas fa-user text-gold text-xl"></i>
                    </div>
                    <h3 class="text-gold text-xs tracking-[0.2em] uppercase font-semibold mb-2">BUILD</h3>
                    <p class="text-white/50 text-xs leading-relaxed max-w-[160px]">Work on a real-world capstone project
                    </p>
                </div>

                <!-- Step 4: Compete -->
                <div class="flex flex-col items-center text-center fade-up fade-up-delay-4">
                    <div class="step-circle mb-4 relative">
                        <span class="step-number">4</span>
                        <i class="fas fa-users text-gold text-xl"></i>
                    </div>
                    <h3 class="text-gold text-xs tracking-[0.2em] uppercase font-semibold mb-2">COMPETE</h3>
                    <p class="text-white/50 text-xs leading-relaxed max-w-[160px]">Participate in community to solve
                        problems</p>
                </div>

                <!-- Step 5: Transform -->
                <div class="flex flex-col items-center text-center fade-up fade-up-delay-4 col-span-2 md:col-span-1">
                    <div class="step-circle mb-4 relative">
                        <span class="step-number">5</span>
                        <i class="fas fa-sync-alt text-gold text-xl"></i>
                    </div>
                    <h3 class="text-gold text-xs tracking-[0.2em] uppercase font-semibold mb-2">TRANSFORM</h3>
                    <p class="text-white/50 text-xs leading-relaxed max-w-[160px]">Create sustainable change</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Challenge Tracks Section -->
    <section class="py-12 lg:py-20 px-4 sm:px-6 lg:px-12 xl:px-20">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-12 lg:mb-16 fade-up">
                <h2 class="font-display text-2xl sm:text-3xl lg:text-4xl tracking-wide text-white mb-3">CHALLENGE TRACKS
                </h2>
                <p class="text-white/50 text-sm lg:text-base tracking-wide">Choose your path. Develop your purpose.
                    Change your world.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 lg:gap-6 mb-10 lg:mb-12">
                <!-- Leadership Track -->
                <div class="track-card bg-dark-card fade-up fade-up-delay-1">
                    <div class="relative overflow-hidden" style="aspect-ratio: 3/4;">
                        <img src="{{ asset('images/leadership.jpeg') }}" alt="Leadership"
                            class="track-image w-full h-full object-cover">
                        <div class="gold-overlay"></div>
                    </div>
                    <div class="p-4 lg:p-5 text-center">
                        <h3 class="text-gold text-xs tracking-[0.2em] uppercase font-semibold mb-2">LEADERSHIP</h3>
                        <p class="text-white/50 text-xs leading-relaxed">Develop the mindset and skills to lead with
                            purpose.</p>
                    </div>
                </div>

                <!-- Innovation Track -->
                <div class="track-card bg-dark-card fade-up fade-up-delay-2">
                    <div class="relative overflow-hidden" style="aspect-ratio: 3/4;">
                        <img src="{{ asset('images/innovation.jpeg') }}" alt="Innovation"
                            class="track-image w-full h-full object-cover">
                        <div class="gold-overlay"></div>
                    </div>
                    <div class="p-4 lg:p-5 text-center">
                        <h3 class="text-gold text-xs tracking-[0.2em] uppercase font-semibold mb-2">INNOVATION</h3>
                        <p class="text-white/50 text-xs leading-relaxed">Create solutions that solve real problems.</p>
                    </div>
                </div>

                <!-- Community Impact Track -->
                <div class="track-card bg-dark-card fade-up fade-up-delay-3">
                    <div class="relative overflow-hidden" style="aspect-ratio: 3/4;">
                        <img src="{{ asset('images/community.jpeg') }}" alt="Community Impact"
                            class="track-image w-full h-full object-cover">
                        <div class="gold-overlay"></div>
                    </div>
                    <div class="p-4 lg:p-5 text-center">
                        <h3 class="text-gold text-xs tracking-[0.2em] uppercase font-semibold mb-2">COMMUNITY IMPACT
                        </h3>
                        <p class="text-white/50 text-xs leading-relaxed">Create solutions that solve real community
                            problems.</p>
                    </div>
                </div>

                <!-- Entrepreneurship Track -->
                <div class="track-card bg-dark-card fade-up fade-up-delay-4">
                    <div class="relative overflow-hidden" style="aspect-ratio: 3/4;">
                        <img src="{{ asset('images/enterpreneurship.jpeg') }}" alt="Entrepreneurship"
                            class="track-image w-full h-full object-cover">
                        <div class="gold-overlay"></div>
                    </div>
                    <div class="p-4 lg:p-5 text-center">
                        <h3 class="text-gold text-xs tracking-[0.2em] uppercase font-semibold mb-2">ENTREPRENEURSHIP
                        </h3>
                        <p class="text-white/50 text-xs leading-relaxed">Build sustainable business and achieve economic
                            freedom.</p>
                    </div>
                </div>
            </div>

            <div class="text-center fade-up">
                <a href="#"
                    class="btn-gold inline-block px-10 py-3.5 text-xs tracking-[0.2em] uppercase rounded-sm">Apply
                    Now</a>
            </div>
        </div>
    </section>

    <!-- Stories of Impact Section -->
    <section class="stories-section py-12 lg:py-20 px-4 sm:px-6 lg:px-12 xl:px-20">
        <div class="max-w-7xl mx-auto">
            <!-- Section Header -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-8 lg:mb-12 fade-up">
                <h2 class="font-display text-xl sm:text-2xl lg:text-3xl tracking-wide text-white mb-2 sm:mb-0">STORIES
                    OF IMPACT</h2>

            </div>

            <div class="text-center mb-10 lg:mb-14 fade-up">
                <h3 class="font-display text-xl sm:text-2xl lg:text-3xl tracking-wide text-white mb-3">REAL PEOPLE.
                    REAL STORIES. REAL IMPACT.</h3>
                <p class="text-white/50 text-sm lg:text-base tracking-wide">Be inspired by those who took the challenge
                    and changed their lives.</p>
            </div>

            <!-- Story Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8 mb-10 lg:mb-12">
                @foreach ($stories as $story)
                    <div class="story-card bg-dark-card overflow-hidden fade-up fade-up-delay-1">
                        <div class="flex">
                            <div class="w-2/5 relative overflow-hidden">
                                <img src="{{ $story->image_url }}" alt="{{ $story->title }}"
                                    class="story-image w-full h-full object-cover" style="min-height: 200px;">
                            </div>
                            <div class="w-3/5 p-4 lg:p-5 flex flex-col justify-center">
                                <h4 class="text-white text-xs tracking-[0.15em] uppercase font-semibold mb-2">
                                    {{ $story->title }}</h4>
                                <p class="text-white/40 text-[11px] leading-relaxed mb-4">
                                    {{ $story->short_content }}</p>
                                <a href="{{ route('story', $story->slug) }}"
                                    class="flex items-center gap-2 text-gold text-[11px] tracking-wider uppercase hover:opacity-80 transition-opacity">
                                    <span class="play-btn w-7 h-7 flex items-center justify-center">
                                        <i class="fas fa-arrow-right text-[8px] ml-0.5"></i>
                                    </span>
                                    <span>Read story</span>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach

            </div>

            <div class="text-center fade-up">
                <a href="{{ route('stories') }}"
                    class="btn-outline inline-block px-10 py-3.5 text-xs tracking-[0.2em] uppercase rounded-sm">View
                    All Stories</a>
            </div>
        </div>
    </section>
</main>

@script
    <script>
        // Scroll animations (Intersection Observer)
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        document.querySelectorAll('.fade-up').forEach(el => {
            observer.observe(el);
        });

        // Navbar scroll effect
        const navbar = document.getElementById('navbar');
        let lastScroll = 0;

        window.addEventListener('scroll', () => {
            const currentScroll = window.pageYOffset;

            if (currentScroll > 50) {
                navbar.classList.add('nav-scrolled');
            } else {
                navbar.classList.remove('nav-scrolled');
            }

            lastScroll = currentScroll;
        });

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                if (href !== '#') {
                    e.preventDefault();
                    const target = document.querySelector(href);
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                }
            });
        });

        // Button click feedback
        document.querySelectorAll('.btn-gold, .btn-outline').forEach(btn => {
            btn.addEventListener('click', function(e) {
                if (this.getAttribute('href') === '#') {
                    e.preventDefault();
                    // Create ripple effect
                    const ripple = document.createElement('span');
                    ripple.style.cssText = `
            position: absolute;
            background: rgba(255,255,255,0.3);
            border-radius: 50%;
            transform: scale(0);
            animation: ripple 0.6s ease-out;
            pointer-events: none;
          `;
                    this.style.position = 'relative';
                    this.style.overflow = 'hidden';
                    this.appendChild(ripple);

                    const rect = this.getBoundingClientRect();
                    const size = Math.max(rect.width, rect.height);
                    ripple.style.width = ripple.style.height = size + 'px';
                    ripple.style.left = (e.clientX - rect.left - size / 2) + 'px';
                    ripple.style.top = (e.clientY - rect.top - size / 2) + 'px';

                    setTimeout(() => ripple.remove(), 600);
                }
            });
        });

        // Add ripple keyframe animation
        const style = document.createElement('style');
        style.textContent = `
      @keyframes ripple {
        to {
          transform: scale(4);
          opacity: 0;
        }
      }
    `;
        document.head.appendChild(style);
    </script>
@endscript
