<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} | The People Challenge</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">


    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'oswald': ['Oswald', 'sans-serif'],
                        'inter': ['Inter', 'sans-serif'],
                    },
                    colors: {
                        'brand-gold': '#D4A84B',
                        'brand-gold-light': '#E8C87A',
                        'brand-gold-dark': '#B8942F',
                        'brand-dark': '#0A0A0A',
                        'brand-dark-alt': '#111111',
                    }
                }
            }
        }
    </script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #0A0A0A;
            color: #ffffff;
            overflow-x: hidden;
        }

        /* Hero Section */
        .hero-section {
            position: relative;
            min-height: 100vh;
            background:
                url('{{ asset('herro.png') }}');
            background-size: contain;
            background-position: right;
            background-repeat: no-repeat;
        }

        /*
        .hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(0, 0, 0, 0.3) 0%, rgba(0, 0, 0, 0.1) 40%, rgba(0, 0, 0, 0.7) 100%);
        } */

        .hero-content {
            position: relative;
            z-index: 10;
        }

        /* Navigation */
        .nav-link {
            position: relative;
            transition: color 0.3s ease;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 2px;
            background-color: #D4A84B;
            transition: width 0.3s ease;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        .nav-link:hover {
            color: #D4A84B;
        }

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

        .btn-outline {
            border: 2px solid #D4A84B;
            color: #D4A84B;
            font-weight: 600;
            letter-spacing: 0.05em;
            transition: all 0.3s ease;
        }

        .btn-outline:hover {
            background: rgba(212, 168, 75, 0.1);
            transform: translateY(-2px);
        }

        /* Stats Section */
        .stat-divider {
            width: 1px;
            height: 60px;
            background: linear-gradient(180deg, transparent 0%, #D4A84B 50%, transparent 100%);
        }

        /* We Develop Section */
        .develop-card {
            position: relative;
            padding: 2rem 1.5rem;
            text-align: center;
            transition: all 0.4s ease;
        }

        .develop-card::before {
            content: '';
            position: absolute;
            right: 0;
            top: 20%;
            height: 60%;
            width: 1px;
            background: linear-gradient(180deg, transparent 0%, #D4A84B 50%, transparent 100%);
        }

        .develop-card:last-child::before {
            display: none;
        }

        .develop-card:hover {
            transform: translateY(-5px);
        }

        .develop-card:hover .develop-icon {
            transform: scale(1.1);
            filter: drop-shadow(0 0 10px rgba(212, 168, 75, 0.5));
        }

        .develop-icon {
            transition: all 0.4s ease;
        }

        /* More Than Competition Section */
        .competition-section {
            background: linear-gradient(180deg, #0A0A0A 0%, #111111 100%);
        }

        .video-container {
            position: relative;
            border: 2px solid #D4A84B;
            overflow: hidden;
        }

        .video-container::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(212, 168, 75, 0.1) 0%, transparent 50%);
            pointer-events: none;
        }

        .play-button {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 80px;
            height: 80px;
            background: rgba(212, 168, 75, 0.9);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 0 30px rgba(212, 168, 75, 0.5);
        }

        .play-button:hover {
            transform: translate(-50%, -50%) scale(1.1);
            background: #D4A84B;
            box-shadow: 0 0 40px rgba(212, 168, 75, 0.7);
        }

        .play-button::after {
            content: '';
            width: 0;
            height: 0;
            border-left: 20px solid #000;
            border-top: 12px solid transparent;
            border-bottom: 12px solid transparent;
            margin-left: 4px;
        }

        /* Foundational Operating Map */
        .map-item {
            position: relative;
            text-align: center;
            transition: all 0.3s ease;
        }

        .map-item:hover {
            transform: translateY(-3px);
        }

        .map-item:hover .map-icon {
            filter: drop-shadow(0 0 8px rgba(212, 168, 75, 0.6));
        }

        .map-icon {
            transition: all 0.3s ease;
        }

        .map-arrow {
            position: absolute;
            right: -20px;
            top: 50%;
            transform: translateY(-50%);
            color: #D4A84B;
            font-size: 1.2rem;
        }

        /* Footer Banner */
        .footer-banner {
            background: linear-gradient(135deg, #D4A84B 0%, #B8942F 100%);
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

        .animate-pulse-glow {
            animation: pulse 2s ease-in-out infinite;
        }

        /* Scroll reveal */
        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s ease;
        }

        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        /* Mobile Menu */
        .mobile-menu {
            transform: translateX(100%);
            transition: transform 0.3s ease;
        }

        .mobile-menu.open {
            transform: translateX(0);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .stat-divider {
                width: 60px;
                height: 1px;
                margin: 1rem auto;
            }

            .develop-card::before {
                display: none;
            }

            .map-arrow {
                display: none;
            }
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
    </style>
</head>

<body>
    <!-- Navigation -->
    <nav class="fixed top-0 left-0 right-0 z-50 bg-black/80 backdrop-blur-md border-b border-white/5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 lg:h-20">
                <!-- Logo -->
                <div class="flex items-center gap-3">
                    <div class="flex -space-x-2">
                        <div
                            class="w-8 h-8 rounded-full bg-brand-gold border-2 border-black flex items-center justify-center">
                            <svg class="w-4 h-4 text-black" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" />
                            </svg>
                        </div>
                        <div
                            class="w-8 h-8 rounded-full bg-brand-gold/80 border-2 border-black flex items-center justify-center">
                            <svg class="w-4 h-4 text-black" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" />
                            </svg>
                        </div>
                        <div
                            class="w-8 h-8 rounded-full bg-brand-gold/60 border-2 border-black flex items-center justify-center">
                            <svg class="w-4 h-4 text-black" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" />
                            </svg>
                        </div>
                    </div>
                    <div class="hidden sm:block">
                        <span class="font-oswald text-xs text-white/70 tracking-wider uppercase">The People</span>
                        <span
                            class="font-oswald text-xs text-brand-gold tracking-wider uppercase block">Challenge</span>
                    </div>
                </div>

                <!-- Desktop Navigation -->
                <div class="hidden lg:flex items-center gap-8">
                    <a href="{{ route('home') }}" wire:navigate
                        class="nav-link text-sm font-medium text-white uppercase tracking-wider">Home</a>
                    <a href="{{ route('about') }}" wire:navigate
                        class="nav-link text-sm font-medium text-white uppercase tracking-wider">About</a>
                    <a href="{{ route('challenge') }}" wire:navigate
                        class="nav-link text-sm font-medium text-white uppercase tracking-wider">Challenge</a>
                    <a href="#training"
                        class="nav-link text-sm font-medium text-white uppercase tracking-wider">Training</a>
                    <a href="{{ route('leaderboard') }}" wire:navigate
                        class="nav-link text-sm font-medium text-white uppercase tracking-wider">Leaderboard</a>
                    <a href="{{ route('stories') }}" wire:navigate
                        class="nav-link text-sm font-medium text-white uppercase tracking-wider">Stories</a>
                    <a href="{{ route('sponsors') }}" wire:navigate
                        class="nav-link text-sm font-medium text-white uppercase tracking-wider">Sponsors</a>
                    <a href="{{ route('contact') }}" wire:navigate
                        class="nav-link text-sm font-medium text-white uppercase tracking-wider">Contact</a>
                </div>

                <!-- CTA Button -->
                <div class="hidden lg:block">
                    <a href="{{ route('login') }}" wire:navigate
                        class="btn-primary px-6 py-2.5 rounded text-sm font-oswald uppercase tracking-wider">Start
                        Now</a>
                </div>

                <!-- Mobile Menu Button -->
                <button id="mobile-menu-btn" class="lg:hidden text-white p-2" aria-label="Toggle menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu"
            class="mobile-menu fixed top-0 right-0 h-[100vh] w-full  backdrop-blur-lg z-50  lg:hidden">
            <button id="close-menu-btn" class="absolute top-6 right-6 text-white" aria-label="Close menu">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
            <div class="flex flex-col gap-6 mt-16 bg-black/95 p-8">
                <a href="{{ route('home') }}" wire:navigate
                    class="text-lg font-oswald text-white uppercase tracking-wider hover:text-brand-gold transition-colors">Home</a>
                <a href="{{ route('about') }}" wire:navigate
                    class="text-lg font-oswald text-white uppercase tracking-wider hover:text-brand-gold transition-colors">About</a>
                <a href="{{ route('challenge') }}" wire:navigate
                    class="text-lg font-oswald text-white uppercase tracking-wider hover:text-brand-gold transition-colors">Challenge</a>
                <a href="#training"
                    class="text-lg font-oswald text-white uppercase tracking-wider hover:text-brand-gold transition-colors">Training</a>
                <a href="{{ route('leaderboard') }}" wire:navigate
                    class="text-lg font-oswald text-white uppercase tracking-wider hover:text-brand-gold transition-colors">Leaderboard</a>
                <a href="{{ route('stories') }}" wire:navigate
                    class="text-lg font-oswald text-white uppercase tracking-wider hover:text-brand-gold transition-colors">Stories</a>
                <a href="{{ route('sponsors') }}" wire:navigate
                    class="text-lg font-oswald text-white uppercase tracking-wider hover:text-brand-gold transition-colors">Sponsors</a>
                <a href="{{ route('contact') }}" wire:navigate
                    class="text-lg font-oswald text-white uppercase tracking-wider hover:text-brand-gold transition-colors">Contact</a>
                <a href="{{ route('login') }}"
                    class="btn-primary px-6 py-3 rounded text-center font-oswald uppercase tracking-wider mt-4"> Start
                    Now</a>
            </div>
        </div>
    </nav>

    {{ $slot }}
    <!-- Footer -->

    <!-- Footer -->
    <footer class="bg-black py-12 border-t border-white/5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <div class="flex -space-x-2">
                            <div
                                class="w-6 h-6 rounded-full bg-brand-gold border-2 border-black flex items-center justify-center">
                                <svg class="w-3 h-3 text-black" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" />
                                </svg>
                            </div>
                            <div
                                class="w-6 h-6 rounded-full bg-brand-gold/80 border-2 border-black flex items-center justify-center">
                                <svg class="w-3 h-3 text-black" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" />
                                </svg>
                            </div>
                            <div
                                class="w-6 h-6 rounded-full bg-brand-gold/60 border-2 border-black flex items-center justify-center">
                                <svg class="w-3 h-3 text-black" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" />
                                </svg>
                            </div>
                        </div>
                        <span class="font-oswald text-sm text-white uppercase tracking-wider">The People
                            Challenge</span>
                    </div>
                    <p class="text-white/50 text-sm leading-relaxed">
                        Building leaders, transforming communities, and creating lasting impact through discipline and
                        purpose.
                    </p>
                </div>

                <div>
                    <h4 class="font-oswald text-brand-gold uppercase tracking-wider text-sm font-bold mb-4">Quick Links
                    </h4>
                    <ul class="space-y-2">
                        <li><a href="{{ route('home') }}" wire:navigate
                                class="text-white/60 text-sm hover:text-brand-gold transition-colors">Home</a></li>
                        <li><a href="#about"
                                class="text-white/60 text-sm hover:text-brand-gold transition-colors">About</a></li>
                        <li><a href="{{ route('challenge') }}" wire:navigate
                                class="text-white/60 text-sm hover:text-brand-gold transition-colors">Challenge</a>
                        </li>
                        <li><a href="#training"
                                class="text-white/60 text-sm hover:text-brand-gold transition-colors">Training</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-oswald text-brand-gold uppercase tracking-wider text-sm font-bold mb-4">Programs
                    </h4>
                    <ul class="space-y-2">
                        <li><a href="{{ route('leaderboard') }}" wire:navigate
                                class="text-white/60 text-sm hover:text-brand-gold transition-colors">Leaderboard</a>
                        </li>
                        <li><a href="{{ route('stories') }}" wire:navigate
                                class="text-white/60 text-sm hover:text-brand-gold transition-colors">Stories</a></li>
                        <li><a href="{{ route('sponsors') }}" wire:navigate
                                class="text-white/60 text-sm hover:text-brand-gold transition-colors">Sponsors</a></li>
                        <li><a href="{{ route('contact') }}" wire:navigate
                                class="text-white/60 text-sm hover:text-brand-gold transition-colors">Contact</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-oswald text-brand-gold uppercase tracking-wider text-sm font-bold mb-4">Connect
                    </h4>
                    <div class="flex gap-4">
                        <a href="#" class="text-white/60 hover:text-brand-gold transition-colors"
                            aria-label="Facebook">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
                            </svg>
                        </a>
                        <a href="#" class="text-white/60 hover:text-brand-gold transition-colors"
                            aria-label="Twitter">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z" />
                            </svg>
                        </a>
                        <a href="#" class="text-white/60 hover:text-brand-gold transition-colors"
                            aria-label="Instagram">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z" />
                            </svg>
                        </a>
                        <a href="#" class="text-white/60 hover:text-brand-gold transition-colors"
                            aria-label="LinkedIn">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            <div class="mt-12 pt-8 border-t border-white/5 text-center">
                <p class="text-white/40 text-sm">
                    &copy; 2024 The People Challenge. All rights reserved. Build Truth. Lead With Purpose.
                </p>
            </div>
        </div>
    </footer>

    <script src="{{ asset('web.js') }}"></script>
</body>

</html>
