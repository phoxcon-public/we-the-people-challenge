<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The People Challenge Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&amp;display=swap"
        rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        dark: {
                            900: '#080c0f',
                            800: '#0a1115',
                            700: '#0f1923',
                            600: '#141f2a',
                            500: '#1a2835',
                            400: '#223545',
                        },
                        brand: {
                            green: '#c5b522',
                            'green-dark': '#16a34a',
                            'green-light': '#4ade80',
                            'green-glow': 'rgba(34, 197, 94, 0.15)',
                        }
                    },
                    boxShadow: {
                        'glow-green': '0 0 20px rgba(34, 197, 94, 0.15)',
                        'card': '0 2px 8px rgba(0,0,0,0.3)',
                    }
                }
            }
        }
    </script>

    <style>
        * {
            scrollbar-width: thin;
            scrollbar-color: #223545 #0a1115;
        }

        *::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        *::-webkit-scrollbar-track {
            background: #0a1115;
        }

        *::-webkit-scrollbar-thumb {
            background: #223545;
            border-radius: 3px;
        }

        *::-webkit-scrollbar-thumb:hover {
            background: #2d4658;
        }

        body {
            background: #080c0f;
            color: #e5e7eb;
            font-family: 'Inter', sans-serif;
        }

        .glass-card {
            background: linear-gradient(135deg, rgba(15, 25, 35, 0.95), rgba(20, 31, 42, 0.9));
            border: 1px solid rgba(34, 197, 94, 0.08);
            backdrop-filter: blur(10px);
        }

        .glass-card-strong {
            background: linear-gradient(135deg, rgba(15, 25, 35, 0.98), rgba(26, 40, 53, 0.95));
            border: 1px solid rgba(34, 197, 94, 0.12);
        }

        .nav-item {
            position: relative;
            transition: all 0.2s ease;
        }

        .nav-item:hover {
            background: rgba(34, 197, 94, 0.08);
            color: #c5b522;
        }

        .nav-item.active {
            background: rgba(34, 197, 94, 0.1);
            color: #c5b522;
            border-right: 3px solid #c5b522;
        }

        .nav-item.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 3px;
            height: 60%;
            background: #c5b522;
            border-radius: 0 2px 2px 0;
        }

        .tab-item {
            position: relative;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .tab-item.active {
            color: #c5b522;
        }

        .tab-item.active::after {
            content: '';
            position: absolute;
            bottom: -1px;
            left: 0;
            right: 0;
            height: 2px;
            background: #c5b522;
            border-radius: 1px 1px 0 0;
        }

        .tab-item:hover:not(.active) {
            color: #9ca3af;
        }

        .stat-card {
            background: linear-gradient(145deg, rgba(15, 25, 35, 0.9), rgba(20, 31, 42, 0.85));
            border: 1px solid rgba(34, 197, 94, 0.06);
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            border-color: rgba(34, 197, 94, 0.15);
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.3), 0 0 20px rgba(34, 197, 94, 0.05);
        }

        .btn-primary {
            background: linear-gradient(135deg, #c5b522, #16a34a);
            transition: all 0.2s ease;
        }

        .btn-primary:hover {
            box-shadow: 0 4px 16px rgba(34, 197, 94, 0.35);
            transform: translateY(-1px);
        }

        .btn-outline {
            border: 1px solid rgba(34, 197, 94, 0.3);
            color: #c5b522;
            transition: all 0.2s ease;
        }

        .btn-outline:hover {
            background: rgba(197, 181, 34, 0.1);
            border-color: rgba(197, 181, 34, 0.5);
        }

        .level-badge {
            background: linear-gradient(135deg, rgba(197, 181, 34, 0.2), rgba(197, 181, 34, 0.05));
            border: 1px solid rgba(197, 181, 34, 0.25);
        }

        .action-btn {
            transition: all 0.2s ease;
        }

        .action-btn:hover {
            background: rgba(197, 181, 34, 0.1);
            color: #c5b522;
            border-color: rgba(197, 181, 34, 0.3);
        }

        .member-row {
            transition: all 0.15s ease;
        }

        .member-row:hover {
            background: rgba(197, 181, 34, 0.04);
        }

        .activity-item {
            position: relative;
        }

        .activity-item::before {
            content: '';
            position: absolute;
            left: 15px;
            top: 40px;
            bottom: -8px;
            width: 2px;
            background: rgba(34, 197, 94, 0.1);
        }

        .activity-item:last-child::before {
            display: none;
        }

        .progress-ring {
            transform: rotate(-90deg);
        }

        .animate-fade-in {
            animation: fadeIn 0.5s ease forwards;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .pulse-dot {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.5;
            }
        }

        .search-input:focus {
            outline: none;
            border-color: rgba(34, 197, 94, 0.4);
            box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.1);
        }

        .tag {
            background: rgba(34, 197, 94, 0.1);
            border: 1px solid rgba(34, 197, 94, 0.2);
            color: #c5b522;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 500;
        }

        .status-active {
            background: rgba(34, 197, 94, 0.1);
            color: #c5b522;
            border: 1px solid rgba(34, 197, 94, 0.2);
        }

        .xp-chart-container {
            position: relative;
            height: 180px;
        }

        .sidebar-section-title {
            font-size: 0.65rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            color: #4b5563;
            padding: 0 1rem;
            margin: 1.25rem 0 0.5rem;
        }

        .quick-action-btn {
            transition: all 0.25s ease;
            border: 1px solid rgba(34, 197, 94, 0.15);
        }

        .quick-action-btn:hover {
            background: rgba(34, 197, 94, 0.08);
            border-color: rgba(34, 197, 94, 0.3);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(34, 197, 94, 0.1);
        }

        .mission-item {
            transition: all 0.2s ease;
        }

        .mission-item:hover {
            background: rgba(34, 197, 94, 0.04);
        }

        .notification-badge {
            position: absolute;
            top: -4px;
            right: -4px;
            min-width: 18px;
            height: 18px;
            padding: 0 5px;
            border-radius: 9999px;
            background: #ef4444;
            color: white;
            font-size: 0.65rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        @media (max-width: 1024px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0 !important;
            }
        }
    </style>

</head>

<body class="min-h-screen bg-dark-900 text-gray-300">

    <!-- Overlay for mobile sidebar -->
    <div id="sidebarOverlay" class="fixed inset-0 bg-black/60 z-40 hidden lg:hidden backdrop-blur-sm"
        onclick="toggleSidebar()"></div>

    <div class="flex min-h-screen">

        <!-- Sidebar -->
        <aside id="sidebar"
            class="sidebar fixed lg:static inset-y-0 left-0 z-50 w-[260px] bg-dark-800 border-r border-dark-500/50 flex flex-col transition-transform duration-300">
            <!-- Logo -->
            <div class="p-5 border-b border-dark-500/50">
                <div class="flex items-center gap-3">
                    <div
                        class="w-10 h-10 rounded-xl bg-gradient-to-br from-brand-green to-brand-green-dark flex items-center justify-center shadow-glow-green">
                        <i class="fas fa-users text-white text-sm"></i>
                    </div>
                    <div>
                        <h1 class="text-white font-bold text-sm leading-tight tracking-wide">THE PEOPLE<br>CHALLENGE
                        </h1>
                    </div>
                    <span
                        class="ml-auto text-[0.65rem] font-bold text-brand-green bg-brand-green/10 px-2 py-1 rounded border border-brand-green/20">ADMIN
                        PANEL</span>
                </div>
            </div>

            <!-- Search -->
            <div class="px-4 py-3">
                <div class="relative">
                    <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-500 text-xs"></i>
                    <input type="text" placeholder="Search users, team, missions..."
                        class="search-input w-full bg-dark-700 border border-dark-500/60 rounded-lg pl-9 pr-10 py-2 text-xs text-gray-300 placeholder-gray-500 transition-all">
                    <kbd
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-[0.6rem] text-gray-600 bg-dark-600 px-1.5 py-0.5 rounded border border-dark-500">⌘K</kbd>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 overflow-y-auto py-2">
                <div class="sidebar-section-title">MAIN</div>
                <a href="#"
                    class="nav-item flex items-center gap-3 px-4 py-2 text-xs text-gray-400 rounded-lg mx-2">
                    <i class="fas fa-th-large w-4 text-center"></i> Dashboard
                </a>
                <a href="{{ route('admin.users') }}"
                    class="nav-item flex items-center gap-3 px-4 py-2 text-xs text-gray-400 rounded-lg mx-2">
                    <i class="fas fa-user w-4 text-center"></i> Users
                </a>
                <a href="{{ route('admin.teams') }}"
                    class="nav-item flex items-center gap-3 px-4 py-2 text-xs text-gray-400 rounded-lg mx-2">
                    <i class="fas fa-users w-4 text-center"></i> Teams
                </a>
                <a href="#"
                    class="nav-item flex items-center gap-3 px-4 py-2 text-xs text-gray-400 rounded-lg mx-2">
                    <i class="fas fa-flag w-4 text-center"></i> Missions
                </a>
                <a href="#"
                    class="nav-item flex items-center gap-3 px-4 py-2 text-xs text-gray-400 rounded-lg mx-2">
                    <i class="fas fa-graduation-cap w-4 text-center"></i> Training
                </a>
                <a href="#"
                    class="nav-item flex items-center gap-3 px-4 py-2 text-xs text-gray-400 rounded-lg mx-2">
                    <i class="fas fa-hand-holding-heart w-4 text-center"></i> Stewardship
                </a>
                <a href="#"
                    class="nav-item flex items-center gap-3 px-4 py-2 text-xs text-gray-400 rounded-lg mx-2">
                    <i class="fas fa-trophy w-4 text-center"></i> Competitions
                </a>

                <div class="sidebar-section-title">MANAGEMENT</div>
                <a href="{{ route('admin.mission-approval') }}"
                    class="nav-item flex items-center gap-3 px-4 py-2 text-xs text-gray-400 rounded-lg mx-2">
                    <i class="fas fa-clipboard-check w-4 text-center"></i> Mission Approvals
                </a>
                <a href="{{ route('admin.team-details') }}"
                    class="nav-item active flex items-center gap-3 px-4 py-2 text-xs rounded-lg mx-2 font-medium">
                    <i class="fas fa-users-cog w-4 text-center"></i> Team Management
                </a>
                <a href="#"
                    class="nav-item flex items-center gap-3 px-4 py-2 text-xs text-gray-400 rounded-lg mx-2">
                    <i class="fas fa-chalkboard-teacher w-4 text-center"></i> Training Management
                </a>
                <a href="#"
                    class="nav-item flex items-center gap-3 px-4 py-2 text-xs text-gray-400 rounded-lg mx-2">
                    <i class="fas fa-user-tie w-4 text-center"></i> Mentor Management
                </a>
                <a href="{{ route('admin.badge-management') }}"
                    class="nav-item flex items-center gap-3 px-4 py-2 text-xs text-gray-400 rounded-lg mx-2">
                    <i class="fas fa-medal w-4 text-center"></i> Badge Management
                </a>
                <a href="{{ route('admin.media-library') }}"
                    class="nav-item flex items-center gap-3 px-4 py-2 text-xs text-gray-400 rounded-lg mx-2">
                    <i class="fas fa-book w-4 text-center"></i> Resources Library
                </a>

                <div class="sidebar-section-title">ANALYTICS & REPORTS</div>
                <a href="#"
                    class="nav-item flex items-center gap-3 px-4 py-2 text-xs text-gray-400 rounded-lg mx-2">
                    <i class="fas fa-chart-pie w-4 text-center"></i> Team Dashboard
                </a>
                <a href="#"
                    class="nav-item flex items-center gap-3 px-4 py-2 text-xs text-gray-400 rounded-lg mx-2">
                    <i class="fas fa-chart-bar w-4 text-center"></i> Impact Reports
                </a>
                <a href="#"
                    class="nav-item flex items-center gap-3 px-4 py-2 text-xs text-gray-400 rounded-lg mx-2">
                    <i class="fas fa-star w-4 text-center"></i> XP & Rewards Reports
                </a>
                <a href="#"
                    class="nav-item flex items-center gap-3 px-4 py-2 text-xs text-gray-400 rounded-lg mx-2">
                    <i class="fas fa-chart-line w-4 text-center"></i> Participation Reports
                </a>
                <a href="#"
                    class="nav-item flex items-center gap-3 px-4 py-2 text-xs text-gray-400 rounded-lg mx-2">
                    <i class="fas fa-file-invoice-dollar w-4 text-center"></i> Financial Reports
                </a>

                <div class="sidebar-section-title">SYSTEM</div>
                <a href="#"
                    class="nav-item flex items-center gap-3 px-4 py-2 text-xs text-gray-400 rounded-lg mx-2">
                    <i class="fas fa-cog w-4 text-center"></i> Settings
                </a>
                <a href="#"
                    class="nav-item flex items-center gap-3 px-4 py-2 text-xs text-gray-400 rounded-lg mx-2">
                    <i class="fas fa-plug w-4 text-center"></i> Integrations
                </a>
                <a href="#"
                    class="nav-item flex items-center gap-3 px-4 py-2 text-xs text-gray-400 rounded-lg mx-2">
                    <i class="fas fa-history w-4 text-center"></i> Activity Logs
                </a>
                <a href="#"
                    class="nav-item flex items-center gap-3 px-4 py-2 text-xs text-gray-400 rounded-lg mx-2">
                    <i class="fas fa-shield-alt w-4 text-center"></i> Security
                </a>
            </nav>
        </aside>

        {{ $slot }}

    </div>

    <script>
        // Sidebar Toggle
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.toggle('open');
            overlay.classList.toggle('hidden');
        }

        // Tab switching
        document.querySelectorAll('.tab-item').forEach(tab => {
            tab.addEventListener('click', function() {
                document.querySelectorAll('.tab-item').forEach(t => t.classList.remove('active'));
                this.classList.add('active');
            });
        });

        // Chart.js XP Growth Chart
        const ctx = document.getElementById('xpChart').getContext('2d');

        // Gradient for chart fill
        const gradient = ctx.createLinearGradient(0, 0, 0, 180);
        gradient.addColorStop(0, 'rgba(34, 197, 94, 0.2)');
        gradient.addColorStop(1, 'rgba(34, 197, 94, 0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug'],
                datasets: [{
                    label: 'XP Growth',
                    data: [300, 450, 580, 720, 850, 950, 1100, 1250],
                    borderColor: '#c5b522',
                    backgroundColor: gradient,
                    borderWidth: 2.5,
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: '#c5b522',
                    pointBorderColor: '#0f1923',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    intersect: false,
                    mode: 'index'
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(15, 25, 35, 0.95)',
                        titleColor: '#c5b522',
                        bodyColor: '#e5e7eb',
                        borderColor: 'rgba(34, 197, 94, 0.2)',
                        borderWidth: 1,
                        cornerRadius: 8,
                        padding: 10,
                        titleFont: {
                            size: 11,
                            weight: 'bold'
                        },
                        bodyFont: {
                            size: 11
                        },
                        callbacks: {
                            label: function(context) {
                                return context.parsed.y + ' XP';
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: {
                            color: 'rgba(34, 53, 69, 0.3)',
                            drawBorder: false
                        },
                        ticks: {
                            color: '#4b5563',
                            font: {
                                size: 10
                            }
                        },
                        border: {
                            display: false
                        }
                    },
                    y: {
                        grid: {
                            color: 'rgba(34, 53, 69, 0.3)',
                            drawBorder: false
                        },
                        ticks: {
                            color: '#4b5563',
                            font: {
                                size: 10
                            },
                            stepSize: 300,
                            callback: function(value) {
                                return value;
                            }
                        },
                        border: {
                            display: false
                        },
                        min: 0,
                        max: 1500
                    }
                }
            }
        });

        // Keyboard shortcut for search
        document.addEventListener('keydown', function(e) {
            if ((e.metaKey || e.ctrlKey) && e.key === 'k') {
                e.preventDefault();
                document.querySelector('.search-input')?.focus();
            }
        });

        // Close sidebar on window resize to desktop
        window.addEventListener('resize', function() {
            if (window.innerWidth >= 1024) {
                document.getElementById('sidebarOverlay').classList.add('hidden');
                document.getElementById('sidebar').classList.remove('open');
            }
        });
    </script>
</body>

</html>
