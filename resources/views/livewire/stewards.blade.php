<main>
    <style>
        /* Buttons */
        .btn-primary {
            background: linear-gradient(135deg, #D4A84B 0%, #B8942F 100%);
            color: #000;
            font-weight: 600;
            letter-spacing: 0.05em;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(212, 168, 75, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(212, 168, 75, 0.4);
            background: linear-gradient(135deg, #E8C87A 0%, #D4A84B 100%);
        }

        .btn-outline-red {
            border: 2px solid #E63946;
            color: #E63946;
            font-weight: 600;
            letter-spacing: 0.05em;
            transition: all 0.3s ease;
        }

        .btn-outline-red:hover {
            background: rgba(230, 57, 70, 0.1);
            transform: translateY(-2px);
        }

        .btn-outline-gold {
            border: 2px solid #D4A84B;
            color: #D4A84B;
            font-weight: 600;
            letter-spacing: 0.05em;
            transition: all 0.3s ease;
        }

        .btn-outline-gold:hover {
            background: rgba(212, 168, 75, 0.1);
            transform: translateY(-2px);
        }

        /* Two Roads Hero */
        .two-roads-hero {
            position: relative;
            min-height: 100vh;
            background: url('{{ asset('images/hero3.png') }}');
            background-size: cover;
            background-position: center;
        }


        /* Comparison Rows */
        .comparison-row {
            position: relative;
            min-height: 200px;
        }



        /* Play Button */
        .play-btn {
            width: 50px;
            height: 50px;
            background: rgba(255, 255, 255, 0.15);
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            backdrop-filter: blur(4px);
        }

        .play-btn:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: scale(1.1);
            border-color: rgba(255, 255, 255, 0.5);
        }

        .play-btn::after {
            content: '';
            width: 0;
            height: 0;
            border-left: 14px solid white;
            border-top: 8px solid transparent;
            border-bottom: 8px solid transparent;
            margin-left: 3px;
        }

        /* Chevron divider */
        .chevron-divider {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            width: 40px;
            height: 40px;
            background: #0A0A0A;
            border: 2px solid rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10;
        }

        .chevron-divider svg {
            width: 20px;
            height: 20px;
            color: white;
        }

        /* Bottom CTA Section */
        .bottom-cta {
            background: url('{{ asset('images/earth.png') }}');
            background-size: cover;
            background-position: center;
        }

        .bottom-cta::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            width: 50%;
            height: 100%;

            opacity: 0.6;
        }

        .bottom-cta::after {
            content: '';
            position: absolute;
            right: 0;
            top: 0;
            width: 50%;
            height: 100%;

            opacity: 0.6;
        }

        /* Pillars */
        .pillar-item {
            text-align: center;
            transition: all 0.3s ease;
        }

        .pillar-item:hover {
            transform: translateY(-5px);
        }

        .pillar-item:hover .pillar-icon {
            filter: drop-shadow(0 0 10px rgba(212, 168, 75, 0.5));
        }

        .pillar-icon {
            transition: all 0.3s ease;
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes pulse {

            0%,
            100% {
                box-shadow: 0 0 20px rgba(212, 168, 75, 0.3);
            }

            50% {
                box-shadow: 0 0 40px rgba(212, 168, 75, 0.6);
            }
        }

        .animate-fade-in-up {
            animation: fadeInUp 0.8s ease forwards;
        }





        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #0A0A0A;
        }

        ::-webkit-scrollbar-thumb {
            background: #D4A84B;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #E8C87A;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .comparison-row {
                flex-direction: column;
            }
        }
    </style>
    <section id="home" class="two-roads-hero pt-20">
        <div class="grid lg:grid-cols-2 min-h-[calc(100vh-80px)]">
            <!-- Left Road - Destruction -->
            <div class="road-left relative flex flex-col items-center justify-center p-8 lg:p-16 text-center">
                <div class="absolute inset-0 bg-gradient-to-b from-black/60 via-transparent to-black/80"></div>
                <div class="relative z-10 max-w-md">
                    <p class="font-oswald text-sm text-white/80 uppercase tracking-widest mb-2">The Road Of</p>
                    <h2
                        class="font-oswald text-5xl sm:text-6xl lg:text-7xl font-bold text-red-700 uppercase tracking-wider mb-4">
                        Destruction
                    </h2>
                    <p class="font-oswald text-sm text-white/70 uppercase tracking-wider mb-6">
                        Extraction. Control. Dependency
                    </p>
                    <p class="text-white/60 text-sm leading-relaxed mb-8">
                        A system that takes, pollutes, controls, and destroys. The planet pays the price.
                    </p>
                    <a href="#destruction"
                        class="btn-outline-red inline-flex items-center gap-2 px-6 py-3 rounded font-oswald uppercase tracking-wider text-sm">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z"
                                clip-rule="evenodd" />
                        </svg>
                        Watch The Path
                    </a>
                </div>
            </div>

            <!-- Right Road - Stewardship -->
            <div class="road-right relative flex flex-col items-center justify-center p-8 lg:p-16 text-center">
                <div class="absolute inset-0 bg-gradient-to-b from-black/40 via-transparent to-black/60"></div>
                <div class="relative z-10 max-w-md">
                    <p class="font-oswald text-sm text-white/80 uppercase tracking-widest mb-2">The Road Of</p>
                    <h2
                        class="font-oswald text-5xl sm:text-6xl lg:text-7xl font-bold text-red-700 uppercase tracking-wider mb-4">
                        Stewardship
                    </h2>
                    <p class="font-oswald text-sm text-white/70 uppercase tracking-wider mb-6">
                        Truth. Responsibility. Restoration
                    </p>
                    <p class="text-white/60 text-sm leading-relaxed mb-8">
                        A system that builds, restores, and multiplies life. The planet thrives with us.
                    </p>
                    <a href="#stewardship"
                        class="btn-primary inline-flex items-center gap-2 px-6 py-3 rounded font-oswald uppercase tracking-wider text-sm">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z"
                                clip-rule="evenodd" />
                        </svg>
                        Watch The Path
                    </a>
                </div>
            </div>
        </div>

        <!-- Center Message -->
        <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 text-center z-20">
            <p class="font-oswald text-white text-lg uppercase tracking-wider font-bold">The Choice Is Yours.</p>
            <p class="font-oswald text-white/60 text-sm uppercase tracking-wider mt-1">The future is the fruit of the
                road you choose.</p>
            <div class="mt-4 flex justify-center">
                <div
                    class="w-10 h-10 rounded-full border-2 border-white/30 flex items-center justify-center animate-bounce">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                    </svg>
                </div>
            </div>
        </div>
    </section>

    <!-- Comparison Section 1: Identity -->
    <section class="relative">
        <div class="comparison-row flex flex-col lg:flex-row">
            <!-- Left - Identity Taken -->
            <div class="comparison flex-1 p-8 lg:p-12 relative min-h-[250px] flex items-center"
                style="background: url('{{ asset('images/identity_taken.png') }}') ; background-size: cover; background-position: center;">
                <div class="absolute inset-0 bg-gradient-to-r from-black/90 via-black/70 to-transparent"></div>
                <div class="relative z-10 max-w-lg">
                    <div class="flex items-center gap-4 mb-4">
                        <span class="font-oswald text-3xl font-bold text-white/30">01</span>
                        <h3 class="font-oswald text-2xl lg:text-3xl font-bold text-white uppercase tracking-wider">
                            Identity Taken</h3>
                    </div>
                    <div class="flex items-start gap-4">
                        <div
                            class="w-12 h-12 rounded-lg bg-brand-red/20 border border-brand-red/30 flex items-center justify-center flex-shrink-0 mt-1">
                            <svg class="w-6 h-6 text-brand-red" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-white/70 text-sm leading-relaxed">You become a number.</p>
                            <p class="text-white/70 text-sm leading-relaxed">You lose privacy.</p>
                            <p class="text-white/70 text-sm leading-relaxed">You lose control.</p>
                            <p class="text-white/70 text-sm leading-relaxed">You are tracked.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Center Play Button -->
            <div class="hidden lg:flex absolute left-1/2 top-1/2 transform -translate-x-1/2 -translate-y-1/2 z-20">
                <div class="play-btn"></div>
            </div>

            <!-- Right - Identity Restored -->
            <div class="flex-1 p-8 lg:p-12 relative min-h-[250px] flex items-center justify-end"
                style="background: url('{{ asset('images/identity_restored.png') }}'); background-size: cover; background-position: center;">
                <div class="absolute inset-0 bg-gradient-to-l from-black/80 via-black/60 to-transparent"></div>
                <div class="relative z-10 max-w-lg text-right">
                    <div class="flex items-center justify-end gap-4 mb-4">
                        <h3 class="font-oswald text-2xl lg:text-3xl font-bold text-white uppercase tracking-wider">
                            Identity Restored</h3>
                        <span class="font-oswald text-3xl font-bold text-white/30">01</span>
                    </div>
                    <div class="flex items-start justify-end gap-4">
                        <div class="text-right">
                            <p class="text-white/70 text-sm leading-relaxed">You know who you are.</p>
                            <p class="text-white/70 text-sm leading-relaxed">You own your purpose.</p>
                            <p class="text-white/70 text-sm leading-relaxed">You lead your life.</p>
                            <p class="text-white/70 text-sm leading-relaxed">You are free.</p>
                        </div>
                        <div
                            class="w-12 h-12 rounded-lg bg-brand-gold/20 border border-brand-gold/30 flex items-center justify-center flex-shrink-0 mt-1">
                            <svg class="w-6 h-6 text-brand-gold" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Chevron Divider -->
        <div class="chevron-divider" style="bottom: -20px;">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
            </svg>
        </div>
    </section>

    <!-- Comparison Section 2: Resources -->
    <section class="relative pt-10">
        <div class="comparison-row flex flex-col lg:flex-row">
            <!-- Left - Resources Controlled -->
            <div class="flex-1 p-8 lg:p-12 relative min-h-[250px] flex items-center"
                style="background: url('{{ asset('images/resourcescontrolleed.png') }}'); background-size: cover; background-position: center;">
                <div class="absolute inset-0 bg-gradient-to-r from-black/90 via-black/70 to-transparent"></div>
                <div class="relative z-10 max-w-lg">
                    <div class="flex items-center gap-4 mb-4">
                        <span class="font-oswald text-3xl font-bold text-white/30">02</span>
                        <h3 class="font-oswald text-2xl lg:text-3xl font-bold text-white uppercase tracking-wider">
                            Resources Controlled</h3>
                    </div>
                    <div class="flex items-start gap-4">
                        <div
                            class="w-12 h-12 rounded-lg bg-brand-red/20 border border-brand-red/30 flex items-center justify-center flex-shrink-0 mt-1">
                            <svg class="w-6 h-6 text-brand-red" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M19.428 15.428a2 2 0 00-1.022-.547l-2.384-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-white/70 text-sm leading-relaxed">Water is charged.</p>
                            <p class="text-white/70 text-sm leading-relaxed">Access is restricted.</p>
                            <p class="text-white/70 text-sm leading-relaxed">You pay to live.</p>
                            <p class="text-white/70 text-sm leading-relaxed">Dependence grows.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Center Play Button -->
            <div class="hidden lg:flex absolute left-1/2 top-1/2 transform -translate-x-1/2 -translate-y-1/2 z-20">
                <div class="play-btn"></div>
            </div>

            <!-- Right - Resources Protected -->
            <div class="comparison-right flex-1 p-8 lg:p-12 relative min-h-[250px] flex items-center justify-end"
                style=" background-image: url('{{ asset('images/resources_protected.png') }}'); background-size: cover; background-position: center;">
                <div class="absolute inset-0 bg-gradient-to-l from-black/80 via-black/60 to-transparent"></div>
                <div class="relative z-10 max-w-lg text-right">
                    <div class="flex items-center justify-end gap-4 mb-4">
                        <h3 class="font-oswald text-2xl lg:text-3xl font-bold text-white uppercase tracking-wider">
                            Resources Protected</h3>
                        <span class="font-oswald text-3xl font-bold text-white/30">02</span>
                    </div>
                    <div class="flex items-start justify-end gap-4">
                        <div class="text-right">
                            <p class="text-white/70 text-sm leading-relaxed">Water is protected.</p>
                            <p class="text-white/70 text-sm leading-relaxed">Access is a right.</p>
                            <p class="text-white/70 text-sm leading-relaxed">Stewardship is the standard.</p>
                            <p class="text-white/70 text-sm leading-relaxed">Communities thrive.</p>
                        </div>
                        <div
                            class="w-12 h-12 rounded-lg bg-brand-gold/20 border border-brand-gold/30 flex items-center justify-center flex-shrink-0 mt-1">
                            <svg class="w-6 h-6 text-brand-gold" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Chevron Divider -->
        <div class="chevron-divider" style="bottom: -20px;">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M19 14l-7 7m0 0l-7-7m7 7V3" />
            </svg>
        </div>
    </section>

    <!-- Comparison Section 3: Rights -->
    <section class="relative pt-10">
        <div class="comparison-row flex flex-col lg:flex-row">
            <!-- Left - Rights Removed -->
            <div class="comparison-left flex-1 p-8 lg:p-12 relative min-h-[250px] flex items-center"
                style="background: url('{{ asset('images/rights_removed.png') }}'); background-size: cover; background-position: center;">
                <div class="absolute inset-0 bg-gradient-to-r from-black/90 via-black/70 to-transparent"></div>
                <div class="relative z-10 max-w-lg">
                    <div class="flex items-center gap-4 mb-4">
                        <span class="font-oswald text-3xl font-bold text-white/30">03</span>
                        <h3 class="font-oswald text-2xl lg:text-3xl font-bold text-white uppercase tracking-wider">
                            Rights Removed</h3>
                    </div>
                    <div class="flex items-start gap-4">
                        <div
                            class="w-12 h-12 rounded-lg bg-brand-red/20 border border-brand-red/30 flex items-center justify-center flex-shrink-0 mt-1">
                            <svg class="w-6 h-6 text-brand-red" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-white/70 text-sm leading-relaxed">Rights are stripped.</p>
                            <p class="text-white/70 text-sm leading-relaxed">Freedom is limited.</p>
                            <p class="text-white/70 text-sm leading-relaxed">Permissions control you.</p>
                            <p class="text-white/70 text-sm leading-relaxed">You obey or suffer.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Center Play Button -->
            <div class="hidden lg:flex absolute left-1/2 top-1/2 transform -translate-x-1/2 -translate-y-1/2 z-20">
                <div class="play-btn"></div>
            </div>

            <!-- Right - Rights Honored -->
            <div class="comparison-right flex-1 p-8 lg:p-12 relative min-h-[250px] flex items-center justify-end"
                style="background: url('{{ asset('images/rightsrestored.png') }}') center/cover">
                <div class="absolute inset-0 bg-gradient-to-l from-black/80 via-black/60 to-transparent"></div>
                <div class="relative z-10 max-w-lg text-right">
                    <div class="flex items-center justify-end gap-4 mb-4">
                        <h3 class="font-oswald text-2xl lg:text-3xl font-bold text-white uppercase tracking-wider">
                            Rights Honored</h3>
                        <span class="font-oswald text-3xl font-bold text-white/30">03</span>
                    </div>
                    <div class="flex items-start justify-end gap-4">
                        <div class="text-right">
                            <p class="text-white/70 text-sm leading-relaxed">Rights are protected.</p>
                            <p class="text-white/70 text-sm leading-relaxed">Freedom is upheld.</p>
                            <p class="text-white/70 text-sm leading-relaxed">We the people decide.</p>
                            <p class="text-white/70 text-sm leading-relaxed">Justice is restored.</p>
                        </div>
                        <div
                            class="w-12 h-12 rounded-lg bg-brand-gold/20 border border-brand-gold/30 flex items-center justify-center flex-shrink-0 mt-1">
                            <svg class="w-6 h-6 text-brand-gold" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Chevron Divider -->
        <div class="chevron-divider" style="bottom: -20px;">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M19 14l-7 7m0 0l-7-7m7 7V3" />
            </svg>
        </div>
    </section>

    <!-- Comparison Section 4: Planet -->
    <section class="relative pt-10">
        <div class="comparison-row flex flex-col lg:flex-row">
            <!-- Left - Planet Destroyed -->
            <div class="comparison-left flex-1 p-8 lg:p-12 relative min-h-[250px] flex items-center"
                style="background: url('{{ asset('images/planet_destroyed.png') }}') center/cover">
                <div class="absolute inset-0 bg-gradient-to-r from-black/90 via-black/70 to-transparent"></div>
                <div class="relative z-10 max-w-lg">
                    <div class="flex items-center gap-4 mb-4">
                        <span class="font-oswald text-3xl font-bold text-white/30">04</span>
                        <h3 class="font-oswald text-2xl lg:text-3xl font-bold text-white uppercase tracking-wider">
                            Planet Destroyed</h3>
                    </div>
                    <div class="flex items-start gap-4">
                        <div
                            class="w-12 h-12 rounded-lg bg-brand-red/20 border border-brand-red/30 flex items-center justify-center flex-shrink-0 mt-1">
                            <svg class="w-6 h-6 text-brand-red" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-white/70 text-sm leading-relaxed">Pollution increases.</p>
                            <p class="text-white/70 text-sm leading-relaxed">Land is poisoned.</p>
                            <p class="text-white/70 text-sm leading-relaxed">Oceans die.</p>
                            <p class="text-white/70 text-sm leading-relaxed">The future is stolen.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Center Play Button -->
            <div class="hidden lg:flex absolute left-1/2 top-1/2 transform -translate-x-1/2 -translate-y-1/2 z-20">
                <div class="play-btn"></div>
            </div>

            <!-- Right - Planet Restored -->
            <div class="comparison-right flex-1 p-8 lg:p-12 relative min-h-[250px] flex items-center justify-end"
                style="background:url('{{ asset('images/planet_restored.png') }}') center/cover">
                <div class="absolute inset-0 bg-gradient-to-l from-black/80 via-black/60 to-transparent"></div>
                <div class="relative z-10 max-w-lg text-right">
                    <div class="flex items-center justify-end gap-4 mb-4">
                        <h3 class="font-oswald text-2xl lg:text-3xl font-bold text-white uppercase tracking-wider">
                            Planet Restored</h3>
                        <span class="font-oswald text-3xl font-bold text-white/30">04</span>
                    </div>
                    <div class="flex items-start justify-end gap-4">
                        <div class="text-right">
                            <p class="text-white/70 text-sm leading-relaxed">Land is healed.</p>
                            <p class="text-white/70 text-sm leading-relaxed">Oceans are clean.</p>
                            <p class="text-white/70 text-sm leading-relaxed">Air is pure.</p>
                            <p class="text-white/70 text-sm leading-relaxed">The future is secured.</p>
                        </div>
                        <div
                            class="w-12 h-12 rounded-lg bg-brand-gold/20 border border-brand-gold/30 flex items-center justify-center flex-shrink-0 mt-1">
                            <svg class="w-6 h-6 text-brand-gold" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Chevron Divider -->
        <div class="chevron-divider" style="bottom: -20px;">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M19 14l-7 7m0 0l-7-7m7 7V3" />
            </svg>
        </div>
    </section>

    <!-- Bottom CTA Section -->
    <section class="bottom-cta relative py-20 lg:py-32">
        <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2
                class="font-oswald text-4xl sm:text-5xl lg:text-6xl font-bold text-white uppercase tracking-wider mb-2">
                Two Roads. Two Futures.
            </h2>
            <h3
                class="font-oswald text-3xl sm:text-4xl lg:text-5xl font-bold text-brand-gold uppercase tracking-wider mb-8">
                One Choice.
            </h3>
            <p class="text-white/70 text-base lg:text-lg leading-relaxed max-w-2xl mx-auto mb-10">
                The road of destruction leads to a dead planet and a lost people. The road of stewardship leads to a
                restored planet and a free people. Choose truth. Choose responsibility. Choose the future.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="#framework"
                    class="btn-primary px-8 py-4 rounded font-oswald uppercase tracking-wider text-sm">
                    Enter The People Framework
                </a>
                <a href="#learn-more"
                    class="btn-outline-gold px-8 py-4 rounded font-oswald uppercase tracking-wider text-sm">
                    Learn More
                </a>
            </div>
        </div>
    </section>

    <!-- Pillars Section -->
    <section class="bg-black py-12 border-t border-white/5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-8 gap-6">
                <!-- Truth -->
                <div class="pillar-item reveal">
                    <div class="pillar-icon mb-3 flex justify-center">
                        <svg class="w-10 h-10 text-brand-gold" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <h3 class="font-oswald text-xs font-bold text-brand-gold uppercase tracking-wider">Truth</h3>
                </div>

                <!-- Discipline -->
                <div class="pillar-item reveal">
                    <div class="pillar-icon mb-3 flex justify-center">
                        <svg class="w-10 h-10 text-brand-gold" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="font-oswald text-xs font-bold text-brand-gold uppercase tracking-wider">Discipline</h3>
                </div>

                <!-- Skill -->
                <div class="pillar-item reveal">
                    <div class="pillar-icon mb-3 flex justify-center">
                        <svg class="w-10 h-10 text-brand-gold" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <h3 class="font-oswald text-xs font-bold text-brand-gold uppercase tracking-wider">Skill</h3>
                </div>

                <!-- Teamwork -->
                <div class="pillar-item reveal">
                    <div class="pillar-icon mb-3 flex justify-center">
                        <svg class="w-10 h-10 text-brand-gold" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <h3 class="font-oswald text-xs font-bold text-brand-gold uppercase tracking-wider">Teamwork</h3>
                </div>

                <!-- Stewardship -->
                <div class="pillar-item reveal">
                    <div class="pillar-icon mb-3 flex justify-center">
                        <svg class="w-10 h-10 text-brand-gold" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="font-oswald text-xs font-bold text-brand-gold uppercase tracking-wider">Stewardship</h3>
                </div>

                <!-- Community -->
                <div class="pillar-item reveal">
                    <div class="pillar-icon mb-3 flex justify-center">
                        <svg class="w-10 h-10 text-brand-gold" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <h3 class="font-oswald text-xs font-bold text-brand-gold uppercase tracking-wider">Community</h3>
                </div>

                <!-- Legacy -->
                <div class="pillar-item reveal">
                    <div class="pillar-icon mb-3 flex justify-center">
                        <svg class="w-10 h-10 text-brand-gold" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                        </svg>
                    </div>
                    <h3 class="font-oswald text-xs font-bold text-brand-gold uppercase tracking-wider">Legacy</h3>
                </div>

                <!-- Legacy (duplicate as in image) -->
                <div class="pillar-item reveal">
                    <div class="pillar-icon mb-3 flex justify-center">
                        <svg class="w-10 h-10 text-brand-gold" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M19.428 15.428a2 2 0 00-1.022-.547l-2.384-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                        </svg>
                    </div>
                    <h3 class="font-oswald text-xs font-bold text-brand-gold uppercase tracking-wider">Legacy</h3>
                </div>
            </div>
        </div>
    </section>
</main>
