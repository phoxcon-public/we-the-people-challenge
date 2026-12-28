<!DOCTYPE html>

<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>{{ $title ?? ucfirst(str_replace('.', ' ', route()->currentRouteName())) }} | WE THE PEOPLE</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&amp;family=Hanken+Grotesk:wght@400;600;700&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.9.1/dist/summernote-lite.min.css" rel="stylesheet">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.9.1/dist/summernote-lite.min.js"></script>
    <style>
        body {
            background-color: #f8f9f9;
            color: #111414;
            overflow-x: hidden;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(153, 144, 124, 0.15);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
        }

        .cinematic-glow {
            background: radial-gradient(circle at top right, rgba(212, 175, 55, 0.05) 0%, transparent 70%);
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 300, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
        }

        /* Custom scrollbar for sidebar */
        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: rgba(153, 144, 124, 0.2);
            border-radius: 10px;
        }
    </style>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "error-container": "#93000a",
                        "on-surface": "#111414",
                        "tertiary": "#32cc70",
                        "surface-tint": "#d4af37",
                        "secondary-fixed": "#e1e3e2",
                        "on-primary-fixed": "#241a00",
                        "on-background": "#111414",
                        "outline-variant": "#99907c",
                        "surface-container-highest": "#e1e3e2",
                        "surface-container-low": "#ffffff",
                        "secondary-fixed-dim": "#c5c7c6",
                        "inverse-surface": "#111414",
                        "surface": "#ffffff",
                        "on-error": "#ffffff",
                        "surface-bright": "#ffffff",
                        "on-secondary-fixed": "#111414",
                        "tertiary-fixed": "#6dfe9c",
                        "secondary-container": "#f1f1f1",
                        "background": "#f8f9f9",
                        "surface-container": "#f1f3f2",
                        "on-tertiary-fixed-variant": "#005227",
                        "on-error-container": "#ffdad6",
                        "on-secondary": "#111414",
                        "inverse-primary": "#735c00",
                        "surface-container-high": "#ebecec",
                        "error": "#ba1a1a",
                        "primary": "#d4af37",
                        "on-tertiary-fixed": "#00210c",
                        "on-tertiary-container": "#005126",
                        "surface-container-lowest": "#ffffff",
                        "primary-container": "#f2ca50",
                        "primary-fixed": "#ffe088",
                        "on-primary-fixed-variant": "#574500",
                        "secondary": "#5d5e5e",
                        "primary-fixed-dim": "#e9c349",
                        "on-secondary-fixed-variant": "#444747",
                        "tertiary-fixed-dim": "#4de082",
                        "on-primary": "#ffffff",
                        "on-tertiary": "#ffffff",
                        "surface-variant": "#ebecec",
                        "inverse-on-surface": "#ffffff",
                        "on-secondary-container": "#111414",
                        "on-primary-container": "#241a00",
                        "surface-dim": "#f1f3f2",
                        "tertiary-container": "#32cc70",
                        "outline": "#99907c",
                        "on-surface-variant": "#4d4635"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.125rem",
                        "lg": "0.25rem",
                        "xl": "0.5rem",
                        "full": "0.75rem"
                    },
                    "spacing": {
                        "glass-padding": "32px",
                        "gutter": "24px",
                        "unit": "8px",
                        "container-padding": "40px",
                        "sidebar-width": "280px"
                    },
                    "fontFamily": {
                        "headline-lg": ["Playfair Display"],
                        "label-md": ["Hanken Grotesk"],
                        "display-sm": ["Playfair Display"],
                        "display-lg": ["Playfair Display"],
                        "body-md": ["Hanken Grotesk"],
                        "title-lg": ["Hanken Grotesk"],
                        "body-lg": ["Hanken Grotesk"],
                        "headline-lg-mobile": ["Playfair Display"]
                    },
                    "fontSize": {
                        "headline-lg": ["32px", {
                            "lineHeight": "40px",
                            "fontWeight": "600"
                        }],
                        "label-md": ["14px", {
                            "lineHeight": "20px",
                            "letterSpacing": "0.1em",
                            "fontWeight": "600"
                        }],
                        "display-sm": ["40px", {
                            "lineHeight": "48px",
                            "letterSpacing": "-0.01em",
                            "fontWeight": "700"
                        }],
                        "display-lg": ["64px", {
                            "lineHeight": "72px",
                            "letterSpacing": "-0.02em",
                            "fontWeight": "700"
                        }],
                        "body-md": ["16px", {
                            "lineHeight": "24px",
                            "fontWeight": "400"
                        }],
                        "title-lg": ["20px", {
                            "lineHeight": "28px",
                            "letterSpacing": "0.05em",
                            "fontWeight": "600"
                        }],
                        "body-lg": ["18px", {
                            "lineHeight": "28px",
                            "fontWeight": "400"
                        }],
                        "headline-lg-mobile": ["28px", {
                            "lineHeight": "36px",
                            "fontWeight": "600"
                        }]
                    }
                },
            },
        }
    </script>
</head>

<body class="cinematic-glow">
    <!-- Side Navigation -->
    <aside
        class="fixed left-0 top-0 h-screen w-sidebar-width bg-white/80 backdrop-blur-xl border-r border-outline-variant/10 shadow-xl flex flex-col py-glass-padding z-50">
        <div class="px-8 mb-12">
            <h1 class="font-headline-lg text-headline-lg text-primary uppercase tracking-widest leading-none">WE THE
                PEOPLE</h1>
            <p class="font-label-md text-label-md text-on-surface-variant tracking-widest mt-1">CHALLENGE</p>
        </div>
        <nav class="flex-1 overflow-y-auto px-4 space-y-1 custom-scrollbar">
            <!-- Active Tab: Dashboard -->
            <a @class([
                'flex items-center gap-4 px-4 py-3 text-on-surface-variant hover:text-on-surface hover:bg-black/5 transition-colors duration-300',
                'text-primary font-bold border-l-4 border-primary bg-primary/5' => request()->routeIs(
                    'admin.dashboard'),
            ]) href="{{ route('admin.dashboard') }}" wire:navigate>
                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">dashboard</span>
                <span class="font-label-md text-label-md uppercase tracking-wider">Dashboard</span>
            </a>
            <!-- Inactive Tabs -->
            <a @class([
                'flex items-center gap-4 px-4 py-3 text-on-surface-variant hover:text-on-surface hover:bg-black/5 transition-colors duration-300',
                'text-primary font-bold border-l-4 border-primary bg-primary/5' => request()->routeIs(
                    'admin.stories'),
            ]) href="{{ route('admin.stories') }}" wire:navigate>
                <span class="material-symbols-outlined">description</span>
                <span class="font-label-md text-label-md uppercase tracking-wider">Stories</span>
            </a>
            <a @class([
                'flex items-center gap-4 px-4 py-3 text-on-surface-variant hover:text-on-surface hover:bg-black/5 transition-colors duration-300',
                'text-primary font-bold border-l-4 border-primary bg-primary/5' => request()->routeIs(
                    'admin.sponsors'),
            ]) href="{{ route('admin.sponsors') }}" wire:navigate>
                <span class="material-symbols-outlined">local_fire_department</span>
                <span class="font-label-md text-label-md uppercase tracking-wider">Sponsors</span>
            </a>
            <a @class([
                'flex items-center gap-4 px-4 py-3 text-on-surface-variant hover:text-on-surface hover:bg-black/5 transition-colors duration-300',
                'text-primary font-bold border-l-4 border-primary bg-primary/5' => request()->routeIs(
                    'admin.users'),
            ]) href="{{ route('admin.users') }}" wire:navigate>
                <span class="material-symbols-outlined">people</span>
                <span class="font-label-md text-label-md uppercase tracking-wider">Users</span>
            </a>

            <a @class([
                'flex items-center gap-4 px-4 py-3 text-on-surface-variant hover:text-on-surface hover:bg-black/5 transition-colors duration-300',
                'text-primary font-bold border-l-4 border-primary bg-primary/5' => request()->routeIs(
                    'admin.events'),
            ]) href="{{ route('admin.events') }}" wire:navigate>
                <span class="material-symbols-outlined">event</span>
                <span class="font-label-md text-label-md uppercase tracking-wider">Events</span>
            </a>
            <a @class([
                'flex items-center gap-4 px-4 py-3 text-on-surface-variant hover:text-on-surface hover:bg-black/5 transition-colors duration-300',
                'text-primary font-bold border-l-4 border-primary bg-primary/5' => request()->routeIs(
                    'admin.missions'),
            ]) href="{{ route('admin.missions') }}" wire:navigate>
                <span class="material-symbols-outlined">assignment</span>
                <span class="font-label-md text-label-md uppercase tracking-wider">Missions</span>
            </a>
            <a @class([
                'flex items-center gap-4 px-4 py-3 text-on-surface-variant hover:text-on-surface hover:bg-black/5 transition-colors duration-300',
                'text-primary font-bold border-l-4 border-primary bg-primary/5' => request()->routeIs(
                    'admin.badges'),
            ]) href="{{ route('admin.badges') }}" wire:navigate>
                <span class="material-symbols-outlined">badge</span>
                <span class="font-label-md text-label-md uppercase tracking-wider">Badges</span>
            </a>

            <a @class([
                'flex items-center gap-4 px-4 py-3 text-on-surface-variant hover:text-on-surface hover:bg-black/5 transition-colors duration-300',
                'text-primary font-bold border-l-4 border-primary bg-primary/5' => request()->routeIs(
                    'logout'),
            ]) href="{{ route('logout') }}">
                <span class="material-symbols-outlined">logout</span>
                <span class="font-label-md text-label-md uppercase tracking-wider">Logout</span>
            </a>

        </nav>

    </aside>
    <!-- Top App Bar -->
    <header
        class="fixed top-0 left-sidebar-width right-0 h-20 bg-white/50 backdrop-blur-md flex justify-between items-center px-container-padding z-40 border-b border-outline-variant/10">
        <div class="flex items-center gap-8">
            <h2 class="font-headline-lg text-headline-lg text-on-surface uppercase">
                {{ $title ?? ucfirst(str_replace('.', ' ', route()->currentRouteName())) }}
            </h2>
        </div>
        <div class="flex items-center gap-6">
            {{-- <div class="flex gap-4">
                <span
                    class="material-symbols-outlined text-on-surface-variant cursor-pointer hover:text-primary transition-all">search</span>
                <span
                    class="material-symbols-outlined text-on-surface-variant cursor-pointer hover:text-primary transition-all">notifications</span>
            </div> --}}
            <a class="flex items-center gap-3 ml-4" href="{{ route('profile') }}" wire:navigate>
                <div class="text-right">
                    <p class="font-title-lg text-sm text-on-surface leading-tight">{{ Auth::user()->name }}</p>
                </div>
                <img alt="John Smith" class="w-10 h-10 rounded-full border border-primary/30 object-cover"
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuCnxyXAWa3xskl5LUwzIa0TBVc3FFwr89rvKwI__9nGgwMYaYh9ChIbptXIRs8v3hxr2VFpHZsFMhYDJ-HkXd_rJ4z4szrTqNOBViWPTyiM9EofkuJ8gkGhw4tNMEBLv4770L9Al9_ljVIOlfU-dyiDzRBbPWXyTL13SqHZohvWGRritFschZmAhyUKprwbl3CK2m-K-1yh6_TNuVNeS4A08_J4GF8SGnY9gP4997rH8SOF4uIHAEG1lTJZUzacttxXoaDtnkDr09E" />
            </a>
        </div>
    </header>
    {{ $slot }}


</body>
@include('layouts.toastr')

</html>
