<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Welcome to the Movement</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <!-- Google Fonts for Typography -->
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&amp;family=Open+Sans:wght@400;600&amp;family=Dancing+Script:wght@700&amp;display=swap"
        rel="stylesheet" />
    <style data-purpose="custom-typography">
        body {
            font-family: 'Open Sans', sans-serif;
        }

        h1,
        h2,
        h3,
        .nav-link {
            font-family: 'Montserrat', sans-serif;
            letter-spacing: 0.05em;
        }

        .script-font {
            font-family: 'Dancing Script', cursive;
        }
    </style>
    <style data-purpose="custom-colors">
        :root {
            --primary-orange: #f2a94a;
            --deep-orange: #e68a00;
            --soft-grey: #e5e7eb;
            --soft-beige: #fef3c7;
            --impact-green: #d1fae5;
            --dark-green: #065f46;
        }

        .bg-primary-orange {
            background-color: var(--primary-orange);
        }

        .text-primary-orange {
            color: var(--primary-orange);
        }

        .border-primary-orange {
            border-color: var(--primary-orange);
        }
    </style>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            orange: '#f2a94a',
                            beige: '#faf3e0',
                            grey: '#f3f4f6',
                            green: '#e0f2f1',
                        }
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-white text-gray-800 antialiased">
    <!-- BEGIN: MainHeader -->
    <header class="sticky top-0 z-50 bg-white/95 backdrop-blur-sm shadow-sm">
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center h-20">
            <!-- Logo Area -->
            <div class="flex items-center space-x-2" data-purpose="logo">
                <div class="grid grid-cols-2 gap-0.5">
                    <div class="w-2 h-2 bg-brand-orange rounded-full"></div>
                    <div class="w-2 h-2 bg-brand-orange rounded-full"></div>
                    <div class="w-2 h-2 bg-brand-orange rounded-full"></div>
                    <div class="w-2 h-2 bg-brand-orange rounded-full"></div>
                </div>
                <div class="flex flex-col leading-none">
                    <span class="font-bold text-lg tracking-tighter">THE PEOPLE</span>
                    <span class="text-[10px] tracking-[0.2em] font-semibold text-gray-500 uppercase">Builders</span>
                </div>
            </div>
            <!-- Navigation Links -->
            <div class="hidden md:flex items-center space-x-8" data-purpose="nav-links">
                <a class="nav-link text-xs font-bold text-gray-700 hover:text-brand-orange transition-colors"
                    href="#">ABOUT</a>
                <a class="nav-link text-xs font-bold text-gray-700 hover:text-brand-orange transition-colors"
                    href="#">CHALLENGE</a>
                <a class="nav-link text-xs font-bold text-gray-700 hover:text-brand-orange transition-colors"
                    href="#">TRAINING</a>
                <a class="nav-link text-xs font-bold text-gray-700 hover:text-brand-orange transition-colors"
                    href="#">STORIES</a>
                <a class="nav-link text-xs font-bold text-gray-700 hover:text-brand-orange transition-colors"
                    href="#">CONTACT</a>
                <a class="bg-brand-orange hover:bg-orange-500 text-white px-6 py-2 rounded-md text-xs font-bold transition-all transform hover:scale-105"
                    href="#">APPLY NOW</a>
            </div>
            <!-- Mobile Menu Toggle -->
            <div class="md:hidden">
                <button class="text-gray-600 focus:outline-none">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                        <path d="M4 6h16M4 12h16m-7 6h7" stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="2"></path>
                    </svg>
                </button>
            </div>
        </nav>
    </header>
    <!-- END: MainHeader -->
    <main>
        <!-- BEGIN: HeroSection -->
        <section class="relative h-[600px] w-full overflow-hidden" data-purpose="hero-section">
            <!-- Background Image -->
            <img alt="Person looking at sunrise" class="absolute inset-0 w-full h-full object-cover object-center"
                src="{{ asset('images/welcome.jpeg') }}" />
            <!-- Overlay Gradient for text readability -->
            <div class="absolute inset-0 bg-gradient-to-r from-white/40 via-transparent to-transparent"></div>
            <div class="relative max-w-7xl mx-auto px-4 h-full flex flex-col justify-center">
                <div class="max-w-xl">
                    <h1 class="text-5xl md:text-6xl font-black text-gray-900 leading-tight">
                        WELCOME TO<br />
                        <span class="text-brand-orange">THE MOVEMENT.</span>
                    </h1>
                    <div class="w-24 h-1 bg-brand-orange my-6"></div>
                    <p class="text-lg text-gray-800 font-semibold leading-relaxed">
                        You've taken the first step toward becoming<br class="hidden sm:block" />
                        a builder of truth, a leader of people,<br class="hidden sm:block" />
                        and a steward of the future.
                    </p>
                </div>
            </div>
        </section>
        <!-- END: HeroSection -->
        <!-- BEGIN: ComparisonSection -->
        <section class="py-20 bg-white" data-purpose="comparison">
            <div class="max-w-5xl mx-auto px-4">
                <div class="text-center mb-16">
                    <div class="inline-flex items-center space-x-4 mb-4">
                        <div class="h-0.5 w-16 bg-brand-orange"></div>
                        <h2 class="text-3xl font-black tracking-tight uppercase">The World Has Both.</h2>
                        <div class="h-0.5 w-16 bg-brand-orange"></div>
                    </div>
                    <p class="text-gray-900 font-bold">We don't ignore the negative. We choose to build the positive</p>
                </div>
                <div class="relative grid md:grid-cols-2 gap-8 items-stretch">
                    <!-- VS Badge -->
                    <div
                        class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 z-10 hidden md:flex items-center justify-center w-14 h-14 bg-white rounded-full shadow-lg border border-gray-100 text-gray-400 font-bold text-xl italic">
                        VS
                    </div>
                    <!-- Negativity Card -->
                    <div class="bg-gray-100 rounded-lg p-10 flex flex-col items-center text-center">
                        <div class="mb-6 text-gray-600">
                            <!-- Cloud with lightning icon -->
                            <svg class="text-gray-600" fill="currentColor" height="64" viewbox="0 0 24 24"
                                width="64" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M17.5,19c-3.037,0-5.5-2.463-5.5-5.5c0-0.41,0.052-0.806,0.138-1.19C9.28,12.645,7,10.1,7,7c0-0.342,0.034-0.675,0.091-1C3.652,6.587,1,9.489,1,13c0,3.866,3.134,7,7,7h9.5c2.485,0,4.5-2.015,4.5-4.5S19.985,11,17.5,11c-0.211,0-0.416,0.017-0.617,0.05C16.425,11.018,15.969,11,15.5,11c-2.485,0-4.5,2.015-4.5,4.5S13.015,20,15.5,20c0.211,0,0.416-0.017,0.617-0.05C16.575,19.982,17.031,20,17.5,20V19z">
                                </path>
                                <path d="M13.5 8L10 13h3l-1.5 5L15 11h-3l1.5-3z"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-black mb-6 tracking-widest text-gray-700">NEGATIVITY</h3>
                        <ul class="space-y-4 text-left w-full max-w-[200px] mx-auto text-sm font-bold text-gray-600">
                            <li class="flex items-center gap-3">
                                <span class="text-lg">✕</span> Division over unity
                            </li>
                            <li class="flex items-center gap-3">
                                <span class="text-lg">✕</span> Fear over hope
                            </li>
                            <li class="flex items-center gap-3">
                                <span class="text-lg">✕</span> Short-term thinking
                            </li>
                            <li class="flex items-center gap-3">
                                <span class="text-lg">✕</span> Problems without solutions
                            </li>
                        </ul>
                    </div>
                    <!-- Positivity Card -->
                    <div class="bg-[#fef4e2] rounded-lg p-10 flex flex-col items-center text-center">
                        <div class="mb-6 text-brand-orange">
                            <!-- Sun icon -->
                            <svg class="text-brand-orange" fill="none" height="64" stroke="currentColor"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewbox="0 0 24 24"
                                width="64" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="12" cy="12" r="4"></circle>
                                <path d="M12 2v2"></path>
                                <path d="M12 20v2"></path>
                                <path d="m4.93 4.93 1.41 1.41"></path>
                                <path d="m17.66 17.66 1.41 1.41"></path>
                                <path d="M2 12h2"></path>
                                <path d="M20 12h2"></path>
                                <path d="m6.34 17.66-1.41 1.41"></path>
                                <path d="m19.07 4.93-1.41 1.41"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-black mb-6 tracking-widest text-brand-orange">POSITIVITY</h3>
                        <ul class="space-y-4 text-left w-full max-w-[200px] mx-auto text-sm font-bold text-gray-700">
                            <li class="flex items-center gap-3">
                                <span class="text-brand-orange text-lg">✓</span> Unity through purpose
                            </li>
                            <li class="flex items-center gap-3">
                                <span class="text-brand-orange text-lg">✓</span> Hope for the future
                            </li>
                            <li class="flex items-center gap-3">
                                <span class="text-brand-orange text-lg">✓</span> Long-term impact
                            </li>
                            <li class="flex items-center gap-3">
                                <span class="text-brand-orange text-lg">✓</span> Solutions that create change
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>
        <!-- END: ComparisonSection -->
        <!-- BEGIN: ImpactBanner -->
        <section class="py-6 px-4" data-purpose="impact-banner">
            <div
                class="max-w-5xl mx-auto bg-emerald-50 rounded-lg p-8 flex flex-col md:flex-row items-center justify-between border-l-8 border-emerald-500">
                <div class="flex items-center space-x-6 mb-6 md:mb-0">
                    <div class="w-16 h-16 flex items-center justify-center text-emerald-600">
                        <!-- Leaf icon -->
                        <svg fill="currentColor" height="48" viewbox="0 0 24 24" width="48"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M11 2a9 9 0 0 0-9 9 9 9 0 0 0 9 9 9 9 0 0 0 9-9V2h-9zm0 16a7 7 0 0 1-7-7 7 7 0 0 1 7-7h7v7a7 7 0 0 1-7 7z">
                            </path>
                        </svg>
                    </div>
                    <div class="text-left">
                        <h2 class="text-2xl font-black text-emerald-800 uppercase leading-tight">We focus on what we
                            can build.</h2>
                        <p class="text-emerald-900 font-semibold mt-1">We acknowledge the challenges, but we don't stay
                            there.<br />Together, we turn challenges into opportunities, and ideas into impact.</p>
                    </div>
                </div>
                <div class="w-16 h-16 flex items-center justify-center border-2 border-emerald-400 rounded-lg p-2">
                    <!-- Person with heart icon -->
                    <svg class="text-emerald-500" fill="none" height="32" stroke="currentColor"
                        stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewbox="0 0 24 24"
                        width="32" xmlns="http://www.w3.org/2000/svg">
                        <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                        <path d="M12 11v2"></path>
                        <path
                            d="M12 13s-2-2-4-2c-1.5 0-3 1.5-3 3 0 2.5 3.5 5 7 5 3.5 0 7-2.5 7-5 0-1.5-1.5-3-3-3-2 0-4 2-4 2z">
                        </path>
                    </svg>
                </div>
            </div>
        </section>
        <!-- END: ImpactBanner -->
        <!-- BEGIN: NextStepsSection -->
        <section class="py-20" data-purpose="process-steps">
            <div class="max-w-5xl mx-auto px-4 text-center">
                <div class="inline-flex items-center space-x-4 mb-12">
                    <div class="h-0.5 w-16 bg-brand-orange"></div>
                    <h2 class="text-2xl font-black tracking-tight uppercase">What happens next?</h2>
                    <div class="h-0.5 w-16 bg-brand-orange"></div>
                </div>
                <div class="grid md:grid-cols-3 gap-12">
                    <!-- Step 1 -->
                    <div class="flex flex-col items-center">
                        <div class="w-20 h-20 rounded-full bg-emerald-50 flex items-center justify-center mb-6">
                            <svg class="text-emerald-500" fill="none" height="32" stroke="currentColor"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewbox="0 0 24 24"
                                width="32" xmlns="http://www.w3.org/2000/svg">
                                <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2">
                                </path>
                                <path d="M15 2H9a1 1 0 0 0-1 1v2a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V3a1 1 0 0 0-1-1z"></path>
                                <path d="m9 14 2 2 4-4"></path>
                            </svg>
                        </div>
                        <h4 class="font-bold text-xs uppercase text-gray-500 mb-1">1. Confirm your spot</h4>
                        <p class="text-[11px] text-gray-400 font-bold uppercase">Your application is
                            approved.<br />You're in!</p>
                    </div>
                    <!-- Step 2 -->
                    <div class="flex flex-col items-center">
                        <div class="w-20 h-20 rounded-full bg-orange-50 flex items-center justify-center mb-6">
                            <svg class="text-brand-orange" fill="none" height="32" stroke="currentColor"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewbox="0 0 24 24"
                                width="32" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="12" cy="12" r="10"></circle>
                                <path d="M12 6v6l4 2"></path>
                            </svg>
                        </div>
                        <h4 class="font-bold text-xs uppercase text-gray-500 mb-1">2. Explore &amp; Learn</h4>
                        <p class="text-[11px] text-gray-400 font-bold uppercase text-center">Access your dashboard
                            and<br />discover resources and missions.</p>
                    </div>
                    <!-- Step 3 -->
                    <div class="flex flex-col items-center">
                        <div class="w-20 h-20 rounded-full bg-emerald-50 flex items-center justify-center mb-6">
                            <svg class="text-emerald-500" fill="none" height="32" stroke="currentColor"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewbox="0 0 24 24"
                                width="32" xmlns="http://www.w3.org/2000/svg">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                <circle cx="9" cy="7" r="4"></circle>
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                            </svg>
                        </div>
                        <h4 class="font-bold text-xs uppercase text-gray-500 mb-1">3. Start making impact</h4>
                        <p class="text-[11px] text-gray-400 font-bold uppercase text-center">Connect with builders
                            and<br />take action.</p>
                    </div>
                </div>
            </div>
        </section>
        <!-- END: NextStepsSection -->
        <!-- BEGIN: CTAFooter -->
        <section class="pb-20 px-4" data-purpose="footer-cta">
            <div
                class="max-w-5xl mx-auto bg-[#fdf2e9] rounded-lg p-10 flex flex-col md:flex-row items-center relative overflow-hidden">
                <!-- Decoration Heart Icon -->
                <div class="flex-shrink-0 mb-6 md:mb-0 md:mr-8 text-brand-orange">
                    <div
                        class="relative w-24 h-24 flex items-center justify-center border-4 border-brand-orange/30 rounded-xl">
                        <svg class="text-brand-orange" fill="currentColor" height="48" viewbox="0 0 24 24"
                            width="48" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l8.72-8.72 1.06-1.06a5.5 5.5 0 0 0 0-7.78z">
                            </path>
                        </svg>
                        <!-- Supporting Hands implied decoration -->
                        <div class="absolute inset-0 border-t-8 border-transparent"></div>
                    </div>
                </div>
                <div class="flex-grow">
                    <h2 class="text-3xl font-black text-brand-orange uppercase mb-2">Welcome Aboard.</h2>
                    <p class="text-gray-700 font-bold max-w-md">
                        You are now part of a global community committed to building a better world. Let's rise
                        together.
                    </p>
                </div>
                <div class="mt-8 md:mt-0 flex flex-col items-center md:items-end">
                    <div class="text-center md:text-right">
                        <span class="script-font text-4xl text-brand-orange block leading-tight">Let's build</span>
                        <span class="script-font text-4xl text-brand-orange block leading-tight">the future.</span>
                        <div class="h-1 bg-brand-orange/30 w-32 mt-1"></div>
                    </div>
                </div>
            </div>
        </section>
        <!-- END: CTAFooter -->
    </main>
    <footer class="py-8 border-t border-gray-100 text-center">
        <p class="text-xs text-gray-400 font-bold uppercase tracking-widest">© 2023 THE PEOPLE MOVEMENT. ALL RIGHTS
            RESERVED.</p>
    </footer>
</body>

</html>
