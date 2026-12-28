<main>
    <!-- Hero Section -->
    <section id="home" class="hero-section flex items-center">
        <div class="hero-content w-full mx-auto pt-24 pb-16 sm:px-4 md:px-16">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div class="animate-fade-in-up ml-24">
                    <h1
                        class="font-oswald text-6xl sm:text-7xl lg:text-8xl xl:text-9xl font-bold leading-none tracking-tight">
                        <span class="text-white block">THE</span>
                        <span class="text-brand-gold block">PEOPLE</span>
                        <span class="text-white block">CHALLENGE</span>
                    </h1>

                    <div class="mt-6 flex items-center gap-4">
                        <div class="h-px w-16 bg-brand-gold"></div>
                        <p class="font-oswald text-brand-gold text-lg sm:text-xl uppercase tracking-wider font-medium">
                            Build Truth Lead With Purpose.
                        </p>
                    </div>

                    <p class="mt-6 text-white/70 text-base sm:text-lg leading-relaxed max-w-xl">
                        A leadership, accountability, and transformation challenge designed to identify builders capable
                        of creating measurable impact within communities through discipline, execution, teamwork,
                        service, and leadership.
                    </p>

                    <div class="mt-10 flex flex-wrap gap-4">
                        <a href="{{ route('register') }}"
                            class="btn-primary px-8 py-3.5 rounded font-oswald uppercase tracking-wider text-sm">Apply
                            Now</a>
                        <a href="#intro"
                            class="btn-outline px-8 py-3.5 rounded font-oswald uppercase tracking-wider text-sm flex items-center gap-2">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z"
                                    clip-rule="evenodd" />
                            </svg>
                            Watch Intro
                        </a>
                    </div>
                </div>

                <!-- Right side - hero image area -->
                {{-- <div class="hidden lg:block relative">
                    <div class="relative">
                        <img src="{{ asset('herro.png') }}" alt="Leadership silhouette"
                            class="w-[1200px] h-full rounded-lg "
                            style="mask-image: linear-gradient(to bottom, black 60%, transparent 100%); -webkit-mask-image: linear-gradient(to bottom, black 60%, transparent 100%);">
                    </div>
                </div> --}}
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="bg-black border-t border-b border-white/5 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-0">
                <!-- Stat 1 -->
                <div class="flex items-center justify-center gap-4 lg:gap-6">
                    <div class="text-center">
                        <div class="flex items-center justify-center gap-1 mb-2">
                            <svg class="w-8 h-8 text-brand-gold" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                        <div class="font-oswald text-3xl sm:text-4xl font-bold text-white">10,000+</div>
                        <div class="font-oswald text-xs sm:text-sm text-brand-gold uppercase tracking-wider mt-1">Lives
                            Impacted</div>
                    </div>
                    <div class="stat-divider hidden lg:block"></div>
                </div>

                <!-- Stat 2 -->
                <div class="flex items-center justify-center gap-4 lg:gap-6">
                    <div class="text-center">
                        <div class="flex items-center justify-center gap-1 mb-2">
                            <svg class="w-8 h-8 text-brand-gold" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M19.428 15.428a2 2 0 00-1.022-.547l-2.384-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                            </svg>
                        </div>
                        <div class="font-oswald text-3xl sm:text-4xl font-bold text-white">$1M+</div>
                        <div class="font-oswald text-xs sm:text-sm text-brand-gold uppercase tracking-wider mt-1">In
                            Prizes & Resources</div>
                    </div>
                    <div class="stat-divider hidden lg:block"></div>
                </div>

                <!-- Stat 3 -->
                <div class="flex items-center justify-center gap-4 lg:gap-6">
                    <div class="text-center">
                        <div class="flex items-center justify-center gap-1 mb-2">
                            <svg class="w-8 h-8 text-brand-gold" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                            </svg>
                        </div>
                        <div class="font-oswald text-3xl sm:text-4xl font-bold text-white">100+</div>
                        <div class="font-oswald text-xs sm:text-sm text-brand-gold uppercase tracking-wider mt-1">
                            Communities Engaged</div>
                    </div>
                    <div class="stat-divider hidden lg:block"></div>
                </div>

                <!-- Stat 4 -->
                <div class="flex items-center justify-center gap-4 lg:gap-6">
                    <div class="text-center">
                        <div class="flex items-center justify-center gap-1 mb-2">
                            <svg class="w-8 h-8 text-brand-gold" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                            </svg>
                        </div>
                        <div class="font-oswald text-3xl sm:text-4xl font-bold text-white">1 GOAL</div>
                        <div class="font-oswald text-xs sm:text-sm text-brand-gold uppercase tracking-wider mt-1">
                            Transformation</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- We Develop Section -->
    <section id="about" class="bg-brand-dark-alt py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16 reveal">
                <h2 class="font-oswald text-4xl sm:text-5xl lg:text-6xl font-bold text-white uppercase tracking-wider">
                    We <span class="text-brand-gold">Develop</span>
                </h2>
                <div class="flex items-center justify-center gap-4 mt-4">
                    <div class="h-px w-16 bg-brand-gold/50"></div>
                    <div class="h-px w-16 bg-brand-gold/50"></div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-0">
                <!-- Leaders -->
                <div class="develop-card reveal">
                    <div class="develop-icon mb-4">
                        <svg class="w-12 h-12 text-brand-gold mx-auto" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <h3 class="font-oswald text-lg font-bold text-brand-gold uppercase tracking-wider mb-3">Leaders
                    </h3>
                    <p class="text-white/60 text-sm leading-relaxed">We build leaders with vision, influence, and
                        growth-driven minds.</p>
                </div>

                <!-- Builders -->
                <div class="develop-card reveal">
                    <div class="develop-icon mb-4">
                        <svg class="w-12 h-12 text-brand-gold mx-auto" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z" />
                        </svg>
                    </div>
                    <h3 class="font-oswald text-lg font-bold text-brand-gold uppercase tracking-wider mb-3">Builders
                    </h3>
                    <p class="text-white/60 text-sm leading-relaxed">We develop innovators who turn ideas into impact.
                    </p>
                </div>

                <!-- Mentors -->
                <div class="develop-card reveal">
                    <div class="develop-icon mb-4">
                        <svg class="w-12 h-12 text-brand-gold mx-auto" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                    <h3 class="font-oswald text-lg font-bold text-brand-gold uppercase tracking-wider mb-3">Mentors
                    </h3>
                    <p class="text-white/60 text-sm leading-relaxed">We cultivate mentors who guide, teach, and empower
                        others.</p>
                </div>

                <!-- Innovators -->
                <div class="develop-card reveal">
                    <div class="develop-icon mb-4">
                        <svg class="w-12 h-12 text-brand-gold mx-auto" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                        </svg>
                    </div>
                    <h3 class="font-oswald text-lg font-bold text-brand-gold uppercase tracking-wider mb-3">Innovators
                    </h3>
                    <p class="text-white/60 text-sm leading-relaxed">We support innovators who solve problems and
                        create
                        solutions.</p>
                </div>

                <!-- Disciplined Executors -->
                <div class="develop-card reveal">
                    <div class="develop-icon mb-4">
                        <svg class="w-12 h-12 text-brand-gold mx-auto" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="font-oswald text-lg font-bold text-brand-gold uppercase tracking-wider mb-3">Disciplined
                        Executors</h3>
                    <p class="text-white/60 text-sm leading-relaxed">We build leaders with vision, influence, and
                        growth-driven minds.</p>
                </div>

                <!-- Community Contributors -->
                <div class="develop-card reveal">
                    <div class="develop-icon mb-4">
                        <svg class="w-12 h-12 text-brand-gold mx-auto" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <h3 class="font-oswald text-lg font-bold text-brand-gold uppercase tracking-wider mb-3">Community
                        Contributors</h3>
                    <p class="text-white/60 text-sm leading-relaxed">We build leaders with vision, influence, and
                        growth-driven minds.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- More Than Competition Section -->
    <section id="challenge" class="competition-section py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div class="reveal">
                    <h2
                        class="font-oswald text-4xl sm:text-5xl lg:text-6xl font-bold text-white uppercase tracking-wider leading-tight">
                        This Is More<br>
                        Than A <span class="text-brand-gold">Competition.</span>
                    </h2>

                    <p class="mt-6 text-white/70 text-base leading-relaxed">
                        This is a movement of people committed to becoming better, doing more, and building stronger
                        communities.
                    </p>

                    <p class="mt-4 text-white/70 text-base leading-relaxed">
                        The prize attracts attention.
                    </p>

                    <p class="mt-2 text-white/70 text-base leading-relaxed">
                        The process recruits the builders.
                    </p>

                    <a href="#learn-more"
                        class="btn-outline inline-block px-8 py-3.5 rounded font-oswald uppercase tracking-wider text-sm mt-8">Learn
                        More</a>
                </div>

                <div class="reveal">
                    <div class="video-container rounded-lg relative aspect-video">
                        <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80"
                            alt="Team of people" class="w-full h-full object-cover">
                        <div class="play-button animate-pulse-glow"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Foundational Operating Map -->
    <section id="training" class="bg-black py-20 border-t border-white/5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16 reveal">
                <h2 class="font-oswald text-3xl sm:text-4xl lg:text-5xl font-bold text-white uppercase tracking-wider">
                    Foundational Operating Map
                </h2>
                <div class="flex items-center justify-center gap-4 mt-4">
                    <div class="h-px w-24 bg-brand-gold/50"></div>
                    <div class="h-px w-24 bg-brand-gold/50"></div>
                </div>
            </div>

            <div class="flex flex-wrap justify-center gap-8 lg:gap-0">
                <!-- Truth -->
                <div class="map-item reveal px-4 lg:px-6 relative">
                    <div class="map-icon mb-3">
                        <svg class="w-10 h-10 text-brand-gold mx-auto" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3" />
                        </svg>
                    </div>
                    <h3 class="font-oswald text-sm font-bold text-brand-gold uppercase tracking-wider">Truth</h3>
                    <span class="map-arrow hidden lg:block">&#9654;</span>
                </div>

                <!-- Alignment -->
                <div class="map-item reveal px-4 lg:px-6 relative">
                    <div class="map-icon mb-3">
                        <svg class="w-10 h-10 text-brand-gold mx-auto" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                        </svg>
                    </div>
                    <h3 class="font-oswald text-sm font-bold text-brand-gold uppercase tracking-wider">Alignment</h3>
                    <span class="map-arrow hidden lg:block">&#9654;</span>
                </div>

                <!-- Identity -->
                <div class="map-item reveal px-4 lg:px-6 relative">
                    <div class="map-icon mb-3">
                        <svg class="w-10 h-10 text-brand-gold mx-auto" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
                        </svg>
                    </div>
                    <h3 class="font-oswald text-sm font-bold text-brand-gold uppercase tracking-wider">Identity</h3>
                    <span class="map-arrow hidden lg:block">&#9654;</span>
                </div>

                <!-- Discipline -->
                <div class="map-item reveal px-4 lg:px-6 relative">
                    <div class="map-icon mb-3">
                        <svg class="w-10 h-10 text-brand-gold mx-auto" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <h3 class="font-oswald text-sm font-bold text-brand-gold uppercase tracking-wider">Discipline</h3>
                    <span class="map-arrow hidden lg:block">&#9654;</span>
                </div>

                <!-- Leadership -->
                <div class="map-item reveal px-4 lg:px-6 relative">
                    <div class="map-icon mb-3">
                        <svg class="w-10 h-10 text-brand-gold mx-auto" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                        </svg>
                    </div>
                    <h3 class="font-oswald text-sm font-bold text-brand-gold uppercase tracking-wider">Leadership</h3>
                    <span class="map-arrow hidden lg:block">&#9654;</span>
                </div>

                <!-- Execution -->
                <div class="map-item reveal px-4 lg:px-6 relative">
                    <div class="map-icon mb-3">
                        <svg class="w-10 h-10 text-brand-gold mx-auto" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <h3 class="font-oswald text-sm font-bold text-brand-gold uppercase tracking-wider">Execution</h3>
                    <span class="map-arrow hidden lg:block">&#9654;</span>
                </div>

                <!-- Team -->
                <div class="map-item reveal px-4 lg:px-6 relative">
                    <div class="map-icon mb-3">
                        <svg class="w-10 h-10 text-brand-gold mx-auto" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <h3 class="font-oswald text-sm font-bold text-brand-gold uppercase tracking-wider">Team</h3>
                    <span class="map-arrow hidden lg:block">&#9654;</span>
                </div>

                <!-- Impact -->
                <div class="map-item reveal px-4 lg:px-6 relative">
                    <div class="map-icon mb-3">
                        <svg class="w-10 h-10 text-brand-gold mx-auto" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="font-oswald text-sm font-bold text-brand-gold uppercase tracking-wider">Impact</h3>
                    <span class="map-arrow hidden lg:block">&#9654;</span>
                </div>

                <!-- Transformation -->
                <div class="map-item reveal px-4 lg:px-6 relative">
                    <div class="map-icon mb-3">
                        <svg class="w-10 h-10 text-brand-gold mx-auto" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                    </div>
                    <h3 class="font-oswald text-sm font-bold text-brand-gold uppercase tracking-wider">Transformation
                    </h3>
                    <span class="map-arrow hidden lg:block">&#9654;</span>
                </div>

                <!-- Legacy -->
                <div class="map-item reveal px-4 lg:px-6 relative">
                    <div class="map-icon mb-3">
                        <svg class="w-10 h-10 text-brand-gold mx-auto" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                        </svg>
                    </div>
                    <h3 class="font-oswald text-sm font-bold text-brand-gold uppercase tracking-wider">Legacy</h3>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer Banner -->
    <section class="footer-banner py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                <h2
                    class="font-oswald text-xl sm:text-2xl lg:text-3xl font-bold text-black uppercase tracking-wider text-center sm:text-left">
                    The People. The Purpose. The Transformation
                </h2>
                <a href="{{ route('register') }}" wire:navigate
                    class="bg-black text-brand-gold px-8 py-3 rounded font-oswald uppercase tracking-wider text-sm font-bold hover:bg-gray-900 transition-colors whitespace-nowrap">
                    Join The Movement
                </a>
            </div>
        </div>
    </section>
</main>
