<!DOCTYPE html>

<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>{{ $title }} | WE THE PEOPLE</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&amp;display=swap"
        rel="stylesheet">
    <style data-purpose="custom-typography">
        body {
            font-family: 'Inter', sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        .font-condensed {
            font-stretch: extra-condensed;
        }
    </style>
    <style data-purpose="custom-layout">
        /* Custom scrollbar for the sidebar */
        ::-webkit-scrollbar {
            width: 4px;
        }

        ::-webkit-scrollbar-track {
            background: #000;
        }

        ::-webkit-scrollbar-thumb {
            background: #333;
            border-radius: 10px;
        }

        .custom-gradient-text {
            background: linear-gradient(to bottom, #ffffff, #a3a3a3);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .glass-card {
            background: rgba(25, 25, 25, 0.8);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
    </style>

</head>

<body class="flex h-full">
    <!-- Side Navigation -->
    {{-- <aside
        class="fixed left-0 top-0 h-screen w-sidebar-width bg-white/80 backdrop-blur-xl border-r border-outline-variant/10 shadow-xl flex flex-col py-glass-padding z-50">
        <div class="px-8 mb-12">
            <h1 class="font-headline-lg text-headline-lg text-primary uppercase tracking-widest leading-none">WE THE
                PEOPLE</h1>
            <p class="font-label-md text-label-md text-on-surface-variant tracking-widest mt-1">CHALLENGE</p>
        </div>
        <nav class="flex-1 overflow-y-auto px-4 space-y-1 custom-scrollbar">
            <!-- Active Tab: Dashboard -->
            <a @class('flex items-center gap-4 px-4 py-3 text-on-surface-variant hover:text-on-surface hover:bg-black/5  transition-colors duration-300') href="#" wire:navigate>
                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">dashboard</span>
                <span class="font-label-md text-label-md uppercase tracking-wider">Dashboard</span>
            </a>
            <!-- Inactive Tabs -->
            <a @class([
                'flex items-center gap-4 px-4 py-3 text-on-surface-variant hover:text-on-surface hover:bg-black/5  transition-colors duration-300',
                'text-primary font-bold border-l-4 border-primary bg-primary/5' => request()->routeIs(
                    'journey'),
            ]) href="{{ route('journey') }}" wire:navigate>
                <span class="material-symbols-outlined">auto_graph</span>
                <span class="font-label-md text-label-md uppercase tracking-wider">My Journey</span>
            </a>
            <a @class('flex items-center gap-4 px-4 py-3 text-on-surface-variant hover:text-on-surface hover:bg-black/5  transition-colors duration-300') href="#" wire:navigate>
                <span class="material-symbols-outlined">military_tech</span>
                <span class="font-label-md text-label-md uppercase tracking-wider">Challenges</span>
            </a>
            <a @class('flex items-center gap-4 px-4 py-3 text-on-surface-variant hover:text-on-surface hover:bg-black/5  transition-colors duration-300') href="#" wire:navigate>
                <span class="material-symbols-outlined">school</span>
                <span class="font-label-md text-label-md uppercase tracking-wider">Training</span>
            </a>
            <a @class('flex items-center gap-4 px-4 py-3 text-on-surface-variant hover:text-on-surface hover:bg-black/5  transition-colors duration-300') href="#" wire:navigate>
                <span class="material-symbols-outlined">groups</span>
                <span class="font-label-md text-label-md uppercase tracking-wider">Community</span>
            </a>
            <!-- Messages -->
            <a @class([
                'flex items-center gap-4 px-4 py-3 text-on-surface-variant hover:text-on-surface hover:bg-black/5  transition-colors duration-300',
                'text-primary font-bold border-l-4 border-primary bg-primary/5' => request()->routeIs(
                    'messages'),
            ]) href="{{ route('messages') }}" wire:navigate>
                <span class="material-symbols-outlined">mail</span>
                <span class="font-label-md text-label-md uppercase tracking-wider">Messages</span>
            </a>
            <a @class([
                'flex items-center gap-4 px-4 py-3 text-on-surface-variant hover:text-on-surface hover:bg-black/5  transition-colors duration-300',
                'text-primary font-bold border-l-4 border-primary bg-primary/5' => request()->routeIs(
                    'missions'),
            ]) href="{{ route('missions') }}" wire:navigate>
                <span class="material-symbols-outlined">assignment</span>
                <span class="font-label-md text-label-md uppercase tracking-wider">Missions</span>
            </a>
            <a @class([
                'flex items-center gap-4 px-4 py-3 text-on-surface-variant hover:text-on-surface hover:bg-black/5  transition-colors duration-300',
                'text-primary font-bold border-l-4 border-primary bg-primary/5' => request()->routeIs(
                    'events'),
            ]) href="{{ route('events') }}" wire:navigate>
                <span class="material-symbols-outlined">event</span>
                <span class="font-label-md text-label-md uppercase tracking-wider">Events</span>
            </a>
            <a @class([
                'flex items-center gap-4 px-4 py-3 text-on-surface-variant hover:text-on-surface hover:bg-black/5  transition-colors duration-300',
                'text-primary font-bold border-l-4 border-primary bg-primary/5' => request()->routeIs(
                    'donations'),
            ]) href="{{ route('donations') }}" wire:navigate>
                <span class="material-symbols-outlined">payments</span>
                <span class="font-label-md text-label-md uppercase tracking-wider">Donations</span>
            </a>
            <a @class([
                'flex items-center gap-4 px-4 py-3 text-on-surface-variant hover:text-on-surface hover:bg-black/5  transition-colors duration-300',
                'text-primary font-bold border-l-4 border-primary bg-primary/5' => request()->routeIs(
                    'achievements'),
            ]) href="{{ route('achievements') }}" wire:navigate>
                <span class="material-symbols-outlined">workspace_premium</span>
                <span class="font-label-md text-label-md uppercase tracking-wider">Achievements</span>
            </a>
            <a @class([
                'flex items-center gap-4 px-4 py-3 text-on-surface-variant hover:text-on-surface hover:bg-black/5  transition-colors duration-300',
                'text-primary font-bold border-l-4 border-primary bg-primary/5' => request()->routeIs(
                    'user.leaderboard'),
            ]) href="{{ route('user.leaderboard') }}" wire:navigate>
                <span class="material-symbols-outlined">leaderboard</span>
                <span class="font-label-md text-label-md uppercase tracking-wider">Leaderboard</span>
            </a>
            <a @class([
                'flex items-center gap-4 px-4 py-3 text-on-surface-variant hover:text-on-surface hover:bg-black/5  transition-colors duration-300',
                'text-primary font-bold border-l-4 border-primary bg-primary/5' => request()->routeIs(
                    'profile'),
            ]) href="{{ route('profile') }}" wire:navigate>
                <span class="material-symbols-outlined">person</span>
                <span class="font-label-md text-label-md uppercase tracking-wider">Profile</span>
            </a>

        </nav>
        <div class="px-6 mt-6">
            <form action="{{ route('logout') }}" method="GET">
                @csrf
                <button type="submit"
                    class="w-full py-4 bg-primary text-on-primary font-bold tracking-widest text-sm uppercase rounded shadow-lg active:scale-95 transition-all">
                    Logout
                </button>
            </form>
        </div>
    </aside> --}}
    {{-- <!-- Top App Bar -->
    <header
        class="fixed top-0 left-sidebar-width right-0 h-20 bg-white/50 backdrop-blur-md flex justify-between items-center px-container-padding z-40 border-b border-outline-variant/10">
        <div class="flex items-center gap-8">
            <h2 class="font-headline-lg text-headline-lg text-on-surface uppercase">{{ $title }}</h2>
        </div>
        <div class="flex items-center gap-6">
            <div class="flex gap-4">
                <span
                    class="material-symbols-outlined text-on-surface-variant cursor-pointer hover:text-primary transition-all">search</span>
                <span
                    class="material-symbols-outlined text-on-surface-variant cursor-pointer hover:text-primary transition-all">notifications</span>
            </div>
            <div class="flex items-center gap-3 ml-4">
                <div class="text-right">
                    <p class="font-title-lg text-sm text-on-surface leading-tight">John Smith</p>
                    <p class="font-label-md text-xs text-primary">Level: Builder</p>
                </div>
                <img alt="John Smith" class="w-10 h-10 rounded-full border border-primary/30 object-cover"
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuCnxyXAWa3xskl5LUwzIa0TBVc3FFwr89rvKwI__9nGgwMYaYh9ChIbptXIRs8v3hxr2VFpHZsFMhYDJ-HkXd_rJ4z4szrTqNOBViWPTyiM9EofkuJ8gkGhw4tNMEBLv4770L9Al9_ljVIOlfU-dyiDzRBbPWXyTL13SqHZohvWGRritFschZmAhyUKprwbl3CK2m-K-1yh6_TNuVNeS4A08_J4GF8SGnY9gP4997rH8SOF4uIHAEG1lTJZUzacttxXoaDtnkDr09E" />
            </div>
        </div>
    </header> --}}
    <!-- Main Content Canvas -->

    <aside class="w-64 flex-shrink-0 bg-black flex flex-col border-r border-zinc-800 overflow-y-auto"
        data-purpose="sidebar">
        <div class="p-6 flex flex-col items-center">
            <!-- Logo -->
            <div class="mb-8 text-center" data-purpose="logo">
                <div class="text-[#F5B544] mb-1">
                    <svg class="w-12 h-12 mx-auto" fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M12 2C6.47 2 2 6.47 2 12s4.47 10 10 10 10-4.47 10-10S17.53 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm-1-13h2v6h-2zm0 8h2v2h-2z">
                        </path>
                    </svg>
                </div>
                <h1 class="text-xs font-bold tracking-widest uppercase">The People</h1>
                <p class="text-[10px] text-zinc-500 uppercase tracking-tighter">Leaderproject</p>
            </div>
            <!-- Navigation Menu -->
            <nav class="w-full space-y-1">
                <a class="flex items-center space-x-3 px-4 py-2 rounded-lg bg-[#F5B544] text-black font-semibold text-xs uppercase tracking-wider"
                    href="#">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"></path>
                    </svg>
                    <span class="">Dashboard</span>
                </a>
                <!-- Secondary Nav Items -->
                <div class="py-4 space-y-2">
                    <a class="flex items-center space-x-3 px-4 py-2 text-zinc-400 hover:text-white transition-colors text-xs uppercase tracking-wider hover:bg-zinc-900"
                        href="#">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2"></path>
                        </svg>
                        <span class="">My Journey</span>
                    </a>
                    <a class="flex items-center space-x-3 px-4 py-2 text-zinc-400 hover:text-white transition-colors text-xs uppercase tracking-wider hover:bg-zinc-900"
                        href="#">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                        </svg>
                        <span class="">Challenge Missions</span>
                    </a>
                    <a class="flex items-center space-x-3 px-4 py-2 text-zinc-400 hover:text-white transition-colors text-xs uppercase tracking-wider hover:bg-zinc-900"
                        href="#">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                        </svg>
                        <span class="">Training Center</span>
                    </a>
                    <a class="flex items-center space-x-3 px-4 py-2 text-zinc-400 hover:text-white transition-colors text-xs uppercase tracking-wider hover:bg-zinc-900"
                        href="#">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                        </svg>
                        <span class="">Daily Accountability</span>
                    </a>
                    <a class="flex items-center space-x-3 px-4 py-2 text-zinc-400 hover:text-white transition-colors text-xs uppercase tracking-wider hover:bg-zinc-900"
                        href="#">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                        </svg>
                        <span class="">My Team</span>
                    </a>
                    <a class="flex items-center space-x-3 px-4 py-2 text-zinc-400 hover:text-white transition-colors text-xs uppercase tracking-wider hover:bg-zinc-900"
                        href="#">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                        </svg>
                        <span class="">Leaderboard</span>
                    </a>
                    <a class="flex items-center space-x-3 px-4 py-2 text-zinc-400 hover:text-white transition-colors text-xs uppercase tracking-wider hover:bg-zinc-900"
                        href="#">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" stroke-linecap="round"
                                stroke-linejoin="round" stroke-width="2"></path>
                            <path d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z" stroke-linecap="round"
                                stroke-linejoin="round" stroke-width="2"></path>
                        </svg>
                        <span class="">Score Center</span>
                    </a>
                </div>
                <!-- Bottom Nav Items -->
                <div class="pt-2 border-t border-zinc-800 space-y-1">
                    <a class="flex items-center space-x-3 px-4 py-2 text-zinc-400 hover:text-white transition-colors text-xs uppercase tracking-wider hover:bg-zinc-900"
                        href="#">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                        </svg>
                        <span class="">Logout</span>
                    </a>
                </div>
            </nav>
        </div>
        <!-- Footer Quote Card -->
        <div class="mt-auto p-6" data-purpose="sidebar-quote">
            <div class="border border-[#F5B544] p-4 rounded-xl text-center relative">
                <span
                    class="absolute -top-3 left-1/2 -translate-x-1/2 bg-black px-2 text-[#F5B544] text-2xl font-serif">“</span>
                <p class="text-[10px] text-zinc-300 leading-relaxed italic">
                    The people.<br>The purpose.<br>The transformation.<br>- We the people.
                </p>
            </div>
        </div>
    </aside>
    {{ $slot }}
    <!-- Footer -->
    {{-- <footer
        class="ml-sidebar-width border-t border-outline-variant/10 px-container-padding py-10 flex flex-col md:flex-row justify-between items-center text-on-surface-variant gap-6 bg-white">
        <p class="font-label-md text-xs uppercase tracking-widest">© 2024 WE THE PEOPLE CHALLENGE. ALL RIGHTS RESERVED.
        </p>
        <div class="flex gap-8">
            <a class="font-label-md text-xs uppercase tracking-widest hover:text-primary transition-colors"
                href="#">Privacy Policy</a>
            <a class="font-label-md text-xs uppercase tracking-widest hover:text-primary transition-colors"
                href="#">Terms of Service</a>
            <a class="font-label-md text-xs uppercase tracking-widest hover:text-primary transition-colors"
                href="#">Support</a>
        </div>
    </footer> --}}
    <script>
        // Simple interaction for checkboxes
        document.querySelectorAll('li.group').forEach(item => {
            item.addEventListener('click', function() {
                const checkbox = this.querySelector('div');
                const text = this.querySelector('span');

                if (!checkbox.classList.contains('bg-tertiary')) {
                    checkbox.classList.add('bg-tertiary', 'border-tertiary');
                    checkbox.innerHTML =
                        '<span class="material-symbols-outlined text-xs text-white font-bold">check</span>';
                    text.classList.add('line-through');
                    text.classList.replace('text-on-surface', 'text-on-surface-variant');
                }
            });
        });

        // Atmospheric parallax on scroll
        window.addEventListener('scroll', () => {
            const scrolled = window.pageYOffset;
            const glow = document.querySelector('.cinematic-glow');
            if (glow) {
                glow.style.backgroundPosition = `right ${scrolled * 0.1}px top 0px`;
            }
        });
    </script>

</body>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
@include('layouts.toastr')

</html>
