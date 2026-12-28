<main id="page-content">
    <style>
        .gold-border {
            border: 1px solid #D4AF37;
        }

        .gold-glow:hover {
            box-shadow: 0 0 15px rgba(212, 175, 55, 0.4);
            transition: all 0.3s ease-in-out;
        }



        .stat-overlay {
            background: rgba(0, 0, 0, 0.7);
        }
    </style>
    <section class="pt-24 lg:pt-32 pb-12 lg:pb-16 px-4 sm:px-6 lg:px-12 xl:px-20">
        <div class="max-w-7xl mx-auto text-center fade-up visible">
            <h1 class="font-display text-3xl sm:text-4xl lg:text-5xl xl:text-6xl tracking-wide text-white mb-3">ABOUT THE
                MOVEMENT
            </h1>
            <nav class="text-xs tracking-[0.2em] uppercase font-bold text-white/50">
                <a href="{{ route('home') }}" wire:navigate class="text-brand-gold">Home</a>
                <span class="text-brand-gold mx-2">/</span>
                <span class="text-brand-gold">About</span>
            </nav>
        </div>
    </section>
    <section class="relative min-h-[700px] flex items-center pt-12" id="hero">
        <!-- Background Image -->
        <div class="absolute inset-0 z-0 overflow-hidden">
            <img alt="Leaders Silhouette" class="w-full h-full object-cover object-center opacity-80"
                src="{{ asset('images/about.jpeg') }}" style="object-position: top center;" />
            <div class="absolute inset-0 hero-gradient"></div>
        </div>
        <div class="container mx-auto px-6 lg:px-12 relative z-10">
            <div class="max-w-2xl">

                <h1 class="text-5xl md:text-7xl font-heading font-bold leading-tight mb-8">
                    WE THE PEOPLE.<br />
                    <span class="text-gold">ONE PURPOSE.</span><br />
                    A BETTER FUTURE.
                </h1>
                <div class="space-y-6 text-gray-300 text-sm md:text-base max-w-lg leading-relaxed font-light">
                    <p>The people challenge is a movement built on truth, accountability, and leadership.</p>
                    <p>We believe every community has untapped potential. Our mission is to develop people with the
                        means, heart, and courage to create impact.</p>
                    <p class="font-semibold text-white">We are not just building leaders. We are building a legacy.</p>
                </div>
            </div>
        </div>
    </section>
    <!-- END: Hero Section -->
    <!-- BEGIN: Core Pillars -->
    <section class="py-16 bg-black px-6 lg:px-12" id="pillars">
        <div class="container mx-auto">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Mission Card -->
                <div class="gold-border p-8 text-center flex flex-col items-center gold-glow cursor-default group"
                    data-purpose="core-pillar-card">
                    <div class="w-16 h-16 mb-6 flex items-center justify-center">
                        <svg class="w-12 h-12 text-gold group-hover:scale-110 transition-transform" fill="none"
                            stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></path>
                        </svg>
                    </div>
                    <h3 class="font-heading text-2xl text-gold mb-4 uppercase font-bold tracking-wider">Our Mission</h3>
                    <p class="text-sm text-gray-300 leading-relaxed">To develop leaders and builders. Who create
                        measurable impact.</p>
                </div>
                <!-- Vision Card -->
                <div class="gold-border p-8 text-center flex flex-col items-center gold-glow cursor-default group"
                    data-purpose="core-pillar-card">
                    <div class="w-16 h-16 mb-6 flex items-center justify-center">
                        <svg class="w-12 h-12 text-gold group-hover:scale-110 transition-transform" fill="none"
                            stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></path>
                        </svg>
                    </div>
                    <h3 class="font-heading text-2xl text-gold mb-4 uppercase font-bold tracking-wider">Our Vision</h3>
                    <p class="text-sm text-gray-300 leading-relaxed">Stronger communities. Stronger purpose. A
                        transformed world.</p>
                </div>
                <!-- Values Card -->
                <div class="gold-border p-8 text-center flex flex-col items-center gold-glow cursor-default group"
                    data-purpose="core-pillar-card">
                    <div class="w-16 h-16 mb-6 flex items-center justify-center">
                        <svg class="w-12 h-12 text-gold group-hover:scale-110 transition-transform" fill="none"
                            stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-7.714 2.143L11 21l-2.286-6.857L1 12l7.714-2.143L11 3z"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></path>
                        </svg>
                    </div>
                    <h3 class="font-heading text-2xl text-gold mb-4 uppercase font-bold tracking-wider">Our Values</h3>
                    <p class="text-sm text-gray-300 leading-relaxed">Truth. Discipline. Service. Stewardship.
                        Excellence.</p>
                </div>
                <!-- Promise Card -->
                <div class="gold-border p-8 text-center flex flex-col items-center gold-glow cursor-default group"
                    data-purpose="core-pillar-card">
                    <div class="w-16 h-16 mb-6 flex items-center justify-center">
                        <svg class="w-12 h-12 text-gold group-hover:scale-110 transition-transform" fill="none"
                            stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></path>
                        </svg>
                    </div>
                    <h3 class="font-heading text-2xl text-gold mb-4 uppercase font-bold tracking-wider">Our Promise</h3>
                    <p class="text-sm text-gray-300 leading-relaxed">We will equip you. We will challenge you. We will
                        walk with you.</p>
                </div>
            </div>
        </div>
    </section>
    <!-- END: Core Pillars -->
    <!-- BEGIN: Impact Section -->
    <section class="relative py-20 px-6 lg:px-12 overflow-hidden" id="impact">
        <!-- Cityscape Background -->
        <div class="absolute inset-0 z-0">
            <img alt="City Background" class="w-full h-full object-cover filter grayscale"
                src="{{ asset('images/about2.jpeg') }}" />
            <div class="absolute inset-0 bg-black/60"></div>
        </div>
        <div class="container mx-auto relative z-10 gold-border p-10">
            <h3
                class="font-heading text-2xl text-gold mb-12 uppercase font-bold tracking-widest border-b border-gold/30 pb-4 inline-block">
                Our Impact</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                <!-- Stat 1 -->
                <div class="flex items-center space-x-4">
                    <div class="p-3 bg-gold/10 rounded-lg">
                        <svg class="w-8 h-8 text-gold" fill="none" stroke="currentColor" viewbox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                        </svg>
                    </div>
                    <div>
                        <div class="text-2xl font-bold text-white">10,000+</div>
                        <div class="text-[10px] uppercase tracking-widest text-gray-400">Lives Impacted</div>
                    </div>
                </div>
                <!-- Stat 2 -->
                <div class="flex items-center space-x-4">
                    <div class="p-3 bg-gold/10 rounded-lg">
                        <svg class="w-8 h-8 text-gold" fill="none" stroke="currentColor" viewbox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                        </svg>
                    </div>
                    <div>
                        <div class="text-2xl font-bold text-white">100+</div>
                        <div class="text-[10px] uppercase tracking-widest text-gray-400">Communities</div>
                    </div>
                </div>
                <!-- Stat 3 -->
                <div class="flex items-center space-x-4">
                    <div class="p-3 bg-gold/10 rounded-lg">
                        <svg class="w-8 h-8 text-gold" fill="none" stroke="currentColor" viewbox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                        </svg>
                    </div>
                    <div>
                        <div class="text-2xl font-bold text-white">1M+</div>
                        <div class="text-[10px] uppercase tracking-widest text-gray-400">Meals Provided</div>
                    </div>
                </div>
                <!-- Stat 4 -->
                <div class="flex items-center space-x-4">
                    <div class="p-3 bg-gold/10 rounded-lg">
                        <svg class="w-8 h-8 text-gold" fill="none" stroke="currentColor" viewbox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                        </svg>
                    </div>
                    <div>
                        <div class="text-2xl font-bold text-white">500+</div>
                        <div class="text-[10px] uppercase tracking-widest text-gray-400">Projects Completed</div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- END: Impact Section -->
    <!-- BEGIN: Training & Programs -->
    <section class="py-20 px-6 lg:px-12 bg-black" id="training">
        <div class="container mx-auto">
            <header class="text-center mb-16">
                <h2 class="text-gold tracking-[0.3em] font-heading text-xl font-bold mb-2 uppercase">Training &amp;
                    Programs</h2>
                <div
                    class="flex justify-center items-center space-x-2 text-gray-400 text-xs font-bold uppercase tracking-widest mb-10">
                    <span>Home</span>
                    <span class="text-gold">/</span>
                    <span class="text-gold">Programs</span>
                </div>
                <h3 class="text-4xl md:text-5xl font-heading font-bold mb-4 tracking-widest">LEARN.GROW.LEAD.</h3>
                <p class="text-gray-400 text-sm max-w-lg mx-auto">Access world-class training designed to develop
                    leaders and builders.</p>
            </header>
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
                <!-- Left: Topics List -->
                <div class="lg:col-span-5 gold-border p-8 bg-black/20" data-purpose="topics-container">
                    <ul class="space-y-8">
                        <li class="flex items-start group">
                            <div class="mr-4 mt-1"><svg class="w-5 h-5 text-gold" fill="currentColor"
                                    viewbox="0 0 20 20">
                                    <path
                                        d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a.997.997 0 00-.12-.47c1.183.394 2.12 1.33 2.12 2.47v3H16z">
                                    </path>
                                </svg></div>
                            <div>
                                <h4 class="text-gold font-bold uppercase text-sm tracking-widest mb-1">Leadership
                                    Development</h4>
                                <p class="text-xs text-gray-400">Build confidence and leadership skills.</p>
                            </div>
                        </li>
                        <li class="flex items-start group">
                            <div class="mr-4 mt-1"><svg class="w-5 h-5 text-gold" fill="currentColor"
                                    viewbox="0 0 20 20">
                                    <path d="M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4z"></path>
                                    <path clip-rule="evenodd"
                                        d="M18 9H2v5a2 2 0 002 2h12a2 2 0 002-2V9zM4 13a1 1 0 011-1h1a1 1 0 110 2H5a1 1 0 01-1-1zm5-1a1 1 0 100 2h1a1 1 0 100-2H9z"
                                        fill-rule="evenodd"></path>
                                </svg></div>
                            <div>
                                <h4 class="text-gold font-bold uppercase text-sm tracking-widest mb-1">Financial
                                    Literacy</h4>
                                <p class="text-xs text-gray-400">Build wisdom and wealth.</p>
                            </div>
                        </li>
                        <li class="flex items-start group">
                            <div class="mr-4 mt-1"><svg class="w-5 h-5 text-gold" fill="currentColor"
                                    viewbox="0 0 20 20">
                                    <path
                                        d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z">
                                    </path>
                                </svg></div>
                            <div>
                                <h4 class="text-gold font-bold uppercase text-sm tracking-widest mb-1">Personal Growth
                                </h4>
                                <p class="text-xs text-gray-400">Build identity and life skills.</p>
                            </div>
                        </li>
                        <li class="flex items-start group">
                            <div class="mr-4 mt-1"><svg class="w-5 h-5 text-gold" fill="currentColor"
                                    viewbox="0 0 20 20">
                                    <path clip-rule="evenodd"
                                        d="M6.672 1.911a1 1 0 10-1.932.518l.259.966a1 1 0 001.932-.518l-.259-.966zM2.429 4.74a1 1 0 10-.517 1.932l.966.259a1 1 0 00.517-1.932l-.966-.259zM19.803 12.938a1 1 0 00-1.547-1.266l-1.42 1.734a1 1 0 101.547 1.266l1.42-1.734zm-2.302-3.834a1 1 0 00-1.339-1.484l-1.335 1.201a1 1 0 101.34 1.484l1.334-1.201zM16.149 3.011a1 1 0 01.121 1.409l-4.738 5.79a3.999 3.999 0 000 5.578l4.738 5.79a1 1 0 01-1.547 1.266l-4.738-5.79a5.999 5.999 0 010-8.368l4.738-5.79a1 1 0 011.409-.121z"
                                        fill-rule="evenodd"></path>
                                </svg></div>
                            <div>
                                <h4 class="text-gold font-bold uppercase text-sm tracking-widest mb-1">Project
                                    Management</h4>
                                <p class="text-xs text-gray-400">Execute ideas effectively.</p>
                            </div>
                        </li>
                        <li class="flex items-start group">
                            <div class="mr-4 mt-1"><svg class="w-5 h-5 text-gold" fill="currentColor"
                                    viewbox="0 0 20 20">
                                    <path d="M13 7H7v6h6V7z"></path>
                                    <path clip-rule="evenodd"
                                        d="M7 2a1 1 0 012 0v1h2V2a1 1 0 112 0v1h2a2 2 0 012 2v2h1a1 1 0 110 2h-1v2h1a1 1 0 110 2h-1v2a2 2 0 01-2 2h-2v1a1 1 0 11-2 0v-1H9v1a1 1 0 11-2 0v-1H5a2 2 0 01-2-2v-2H2a1 1 0 110-2h1V9H2a1 1 0 010-2h1V5a2 2 0 012-2h2V2zM5 5v10h10V5H5z"
                                        fill-rule="evenodd"></path>
                                </svg></div>
                            <div>
                                <h4 class="text-gold font-bold uppercase text-sm tracking-widest mb-1">Community
                                    Solutions</h4>
                                <p class="text-xs text-gray-400">Solve real community problems.</p>
                            </div>
                        </li>
                        <li class="flex items-start group">
                            <div class="mr-4 mt-1"><svg class="w-5 h-5 text-gold" fill="currentColor"
                                    viewbox="0 0 20 20">
                                    <path
                                        d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z">
                                    </path>
                                </svg></div>
                            <div>
                                <h4 class="text-gold font-bold uppercase text-sm tracking-widest mb-1">Learn how to
                                    build dreams</h4>
                                <p class="text-xs text-gray-400">Turn vision into reality.</p>
                            </div>
                        </li>
                    </ul>
                </div>
                <!-- Middle: Feature Summary -->
                <div class="lg:col-span-3 flex flex-col justify-between">
                    <div class="gold-border p-8 flex-grow mb-6 bg-black/20" data-purpose="summary-card">
                        <h4 class="font-heading text-lg font-bold text-white mb-6 uppercase tracking-widest">Learn at
                            your pace</h4>
                        <ul class="space-y-4">
                            <li class="flex items-center text-sm">
                                <span class="w-2 h-2 bg-gold rounded-full mr-3"></span>
                                <span class="text-gray-300">Online Courses</span>
                            </li>
                            <li class="flex items-center text-sm">
                                <span class="w-2 h-2 bg-gold rounded-full mr-3"></span>
                                <span class="text-gray-300">Live Coaching</span>
                            </li>
                            <li class="flex items-center text-sm">
                                <span class="w-2 h-2 bg-gold rounded-full mr-3"></span>
                                <span class="text-gray-300">Workshops</span>
                            </li>
                            <li class="flex items-center text-sm">
                                <span class="w-2 h-2 bg-gold rounded-full mr-3"></span>
                                <span class="text-gray-300">Field Projects</span>
                            </li>
                            <li class="flex items-center text-sm">
                                <span class="w-2 h-2 bg-gold rounded-full mr-3"></span>
                                <span class="text-gray-300">Mentorship</span>
                            </li>
                        </ul>
                    </div>
                    <button
                        class="gold-border py-4 px-8 text-gold font-bold uppercase tracking-widest text-xs hover:bg-gold hover:text-black transition-all duration-300">
                        Start Learning
                    </button>
                </div>
                <!-- Right: Trophy Image -->
                <div class="lg:col-span-4 flex items-center justify-center relative min-h-[400px]">
                    <div class="absolute inset-0 bg-gold/5 blur-3xl rounded-full scale-75"></div>
                    <img alt="Excellence Trophy"
                        class="relative z-10 w-full max-w-[280px] h-auto rounded shadow-2xl p-2"
                        src="{{ asset('images/award.jpeg') }}" />
                </div>
            </div>
        </div>
    </section>
</main>
