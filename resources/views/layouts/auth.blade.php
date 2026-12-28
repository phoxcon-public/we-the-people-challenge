<!DOCTYPE html>
<html class="dark" lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>{{ $title ?? route()->currentRouteName() }} | WE THE PEOPLE CHALLENGE</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&amp;family=Inter:wght@400;500&amp;family=Space+Grotesk:wght@600&amp;display=swap"
        rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet">
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "on-secondary-fixed": "#002204",
                        "on-primary": "#3c2f00",
                        "on-tertiary-fixed": "#410002",
                        "on-secondary-fixed-variant": "#005312",
                        "on-primary-fixed-variant": "#574500",
                        "inverse-on-surface": "#2f3131",
                        "tertiary-fixed": "#ffdad6",
                        "on-tertiary-fixed-variant": "#93000b",
                        "surface-container-low": "#1a1c1c",
                        "surface-dim": "#121414",
                        "on-secondary": "#003909",
                        "primary-fixed": "#ffe088",
                        "surface-container-lowest": "#0c0f0f",
                        "on-error-container": "#ffdad6",
                        "surface-bright": "#38393a",
                        "secondary-fixed-dim": "#88d982",
                        "on-primary-fixed": "#241a00",
                        "secondary-fixed": "#a3f69c",
                        "secondary-container": "#005b14",
                        "surface-variant": "#333535",
                        "primary-container": "#d4af37",
                        "surface": "#121414",
                        "on-tertiary": "#690005",
                        "on-error": "#690005",
                        "surface-container-highest": "#333535",
                        "secondary": "#88d982",
                        "on-surface-variant": "#d0c5af",
                        "on-surface": "#e2e2e2",
                        "background": "#121414",
                        "on-tertiary-container": "#90000a",
                        "tertiary-container": "#ff968b",
                        "outline-variant": "#4d4635",
                        "primary-fixed-dim": "#e9c349",
                        "on-secondary-container": "#81d27c",
                        "primary": "#f2ca50",
                        "error": "#ffb4ab",
                        "inverse-surface": "#e2e2e2",
                        "surface-container": "#1e2020",
                        "tertiary": "#ffbfb7",
                        "surface-tint": "#e9c349",
                        "on-background": "#e2e2e2",
                        "inverse-primary": "#735c00",
                        "surface-container-high": "#282a2b",
                        "error-container": "#93000a",
                        "tertiary-fixed-dim": "#ffb4ab",
                        "on-primary-container": "#554300",
                        "outline": "#99907c"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.125rem",
                        "lg": "0.25rem",
                        "xl": "0.5rem",
                        "full": "0.75rem"
                    },
                    "spacing": {
                        "max-width": "1280px",
                        "margin-desktop": "80px",
                        "gutter": "24px",
                        "unit": "8px",
                        "margin-mobile": "20px"
                    },
                    "fontFamily": {
                        "headline-lg": ["Playfair Display"],
                        "display-lg": ["Playfair Display"],
                        "headline-md": ["Playfair Display"],
                        "headline-lg-mobile": ["Playfair Display"],
                        "body-md": ["Inter"],
                        "label-caps": ["Space Grotesk"],
                        "display-lg-mobile": ["Playfair Display"],
                        "body-lg": ["Inter"]
                    },
                    "fontSize": {
                        "headline-lg": ["48px", {
                            "lineHeight": "1.2",
                            "fontWeight": "600"
                        }],
                        "display-lg": ["72px", {
                            "lineHeight": "1.1",
                            "letterSpacing": "-0.02em",
                            "fontWeight": "700"
                        }],
                        "headline-md": ["32px", {
                            "lineHeight": "1.3",
                            "fontWeight": "500"
                        }],
                        "headline-lg-mobile": ["32px", {
                            "lineHeight": "1.3",
                            "fontWeight": "600"
                        }],
                        "body-md": ["16px", {
                            "lineHeight": "1.6",
                            "fontWeight": "400"
                        }],
                        "label-caps": ["12px", {
                            "lineHeight": "1.0",
                            "letterSpacing": "0.15em",
                            "fontWeight": "600"
                        }],
                        "display-lg-mobile": ["40px", {
                            "lineHeight": "1.2",
                            "fontWeight": "700"
                        }],
                        "body-lg": ["18px", {
                            "lineHeight": "1.6",
                            "fontWeight": "400"
                        }]
                    }
                },
            },
        }
    </script>
    <style>
        body {
            background-color: #0A0A0A;
            color: #e2e2e2;
            overflow-x: hidden;
        }

        .cinematic-overlay {
            background: linear-gradient(to right, rgba(10, 10, 10, 1) 0%, rgba(10, 10, 10, 0.8) 40%, rgba(10, 10, 10, 0) 100%);
        }

        .glass-card {
            background: rgba(22, 22, 22, 0.7);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .gold-glow:focus-within {
            box-shadow: 0 0 15px rgba(212, 175, 55, 0.15);
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 300, 'GRAD' 0, 'opsz' 24;
        }
    </style>
    <style>
        @keyframes float {
            0% {
                transform: translate(0, 0);
            }

            33% {
                transform: translate(30px, -50px);
            }

            66% {
                transform: translate(-20px, -100px);
            }

            100% {
                transform: translate(0, -150px);
                opacity: 0;
            }
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center font-body-md">
    <!-- Background Cinematic Visual -->
    <div class="fixed inset-0 z-0">
        <div class="absolute inset-0 cinematic-overlay z-10"></div>
        <img class="w-full h-full object-cover grayscale-[30%] contrast-[1.1]"
            data-alt="A cinematic, high-contrast photograph of a solitary figure standing at a literal desert crossroads under a dramatic, dark storm cloud sky. The scene is bathed in a warm, low-sunlight glow that catches the dust in the air, creating a majestic and solemn atmosphere. The palette is dominated by deep charcoal blacks and rich earthy tones, with a single beam of golden light piercing through the clouds to illuminate the path forward. This visual represents a moment of truth and critical decision-making in a vast, epic landscape."
            src="https://lh3.googleusercontent.com/aida-public/AB6AXuAo6ELlG47hLeCS7FE9fjNaMl9jXWyoVwfuiMAYZUc9TNOelL0b-tkFmWsg0_Kd0LIePbrvybPQ7m1BxVMa3YM7dpmqnm4rBRNvnjrf8HrZWqW8Lgmwp_E8mn449WCE0edBjywdrRJlSh-JwcE5aZTPrt3UZitKrTiPMMk_WSZA37GV7ImrXXJrFDxa6MMGioWK8qLyf7UIxSTdgqoN4QzHsBRjOR41yNaGeOZfwZ8SmowHm0P4yY9yZg3-NbIrHn3GSJx3apx0bVM">
    </div>
    {{ $slot }}

    <div class="fixed inset-0 pointer-events-none z-[5] opacity-20" id="particles"></div>
    <script>
        window.addEventListener('livewire:init', function() {
            const particleContainer = document.getElementById('particles');
            const count = 30;

            for (let i = 0; i < count; i++) {
                const particle = document.createElement('div');
                particle.className = 'absolute bg-white rounded-full';
                const size = Math.random() * 2 + 1;
                particle.style.width = size + 'px';
                particle.style.height = size + 'px';
                particle.style.left = Math.random() * 100 + '%';
                particle.style.top = Math.random() * 100 + '%';
                particle.style.opacity = Math.random() * 0.5;

                // Random floating animation
                const duration = Math.random() * 20 + 20;
                const delay = Math.random() * -20;
                particle.style.animation = `float ${duration}s linear infinite`;
                particle.style.animationDelay = delay + 's';

                particleContainer.appendChild(particle);
            }

            const style = document.createElement('style');
            style.textContent = `
            @keyframes float {
                0% { transform: translate(0, 0); }
                33% { transform: translate(30px, -50px); }
                66% { transform: translate(-20px, -100px); }
                100% { transform: translate(0, -150px); opacity: 0; }
            }
        `;
            document.head.appendChild(style);
        });
    </script>
</body>

</html>
