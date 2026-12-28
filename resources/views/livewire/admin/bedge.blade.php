<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Badge &amp; Achievement Center - Admin Panel</title>
    <!-- Tailwind CSS v3 CDN -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <!-- Google Fonts: Inter for clean UI look -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&amp;display=swap"
        rel="stylesheet" />
    <style data-purpose="custom-theme">
        body {
            font-family: 'Inter', sans-serif;
            background-color: #0b111a;
            color: #e2e8f0;
        }

        .sidebar-bg {
            background-color: #0d161f;
        }

        .card-bg {
            background-color: #16242f;
        }

        .card-border {
            border-color: #243441;
        }

        .text-muted {
            color: #94a3b8;
        }

        .accent-gold {
            color: #facc15;
        }

        .brand-orange {
            color: #f97316;
        }

        /* Custom scrollbar for a clean dark look */
        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: #0b111a;
        }

        ::-webkit-scrollbar-thumb {
            background: #334155;
            border-radius: 10px;
        }
    </style>
</head>

<body class="flex min-h-screen overflow-hidden">
    <!-- BEGIN: Sidebar -->
    <aside class="sidebar-bg w-64 flex-shrink-0 border-r border-gray-800 flex flex-col h-screen overflow-y-auto">
        <div class="p-4 flex items-center gap-2 border-b border-gray-800">
            <div class="w-8 h-8 bg-orange-500 rounded flex items-center justify-center">
                <span class="font-bold text-white text-xs">TPC</span>
            </div>
            <div>
                <h1 class="text-xs font-bold uppercase tracking-widest text-white leading-none">The People</h1>
                <p class="text-[10px] text-orange-500 font-bold uppercase tracking-tighter">Challenge</p>
            </div>
        </div>
        <nav class="p-4 space-y-6">
            <!-- Main Section -->
            <section>
                <h3 class="text-[10px] font-bold text-gray-500 uppercase mb-2">Main</h3>
                <ul class="space-y-1">
                    <li
                        class="flex items-center gap-3 px-2 py-1.5 text-sm text-gray-400 hover:bg-gray-800 rounded cursor-pointer transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                            <path
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                            </path>
                        </svg>
                        Dashboard
                    </li>
                    <li
                        class="flex items-center gap-3 px-2 py-1.5 text-sm text-gray-400 hover:bg-gray-800 rounded cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                            <path
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                            </path>
                        </svg>
                        Users
                    </li>
                </ul>
            </section>
            <!-- Management Section -->
            <section>
                <h3 class="text-[10px] font-bold text-gray-500 uppercase mb-2">Management</h3>
                <ul class="space-y-1">
                    <li
                        class="flex items-center gap-3 px-2 py-1.5 text-sm bg-orange-500/10 text-orange-500 border-l-2 border-orange-500 rounded-r cursor-default">
                        <svg class="w-4 h-4" fill="currentColor" viewbox="0 0 20 20">
                            <path
                                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                            </path>
                        </svg>
                        Badge Management
                    </li>
                    <li
                        class="flex items-center gap-3 px-2 py-1.5 text-sm text-gray-400 hover:bg-gray-800 rounded cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                            <path
                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                            </path>
                        </svg>
                        Resources Library
                    </li>
                </ul>
            </section>
        </nav>
    </aside>
    <!-- END: Sidebar -->
    <!-- BEGIN: Main Content Container -->
    <main class="flex-1 flex flex-col h-screen overflow-hidden">
        <!-- BEGIN: Top Navbar -->
        <header
            class="h-16 border-b border-gray-800 flex items-center justify-between px-6 bg-slate-900/50 backdrop-blur-sm sticky top-0 z-50">
            <div class="flex items-center gap-4">
                <h2 class="text-sm font-bold uppercase tracking-widest text-orange-400">Admin Panel</h2>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                            <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" stroke-linecap="round"
                                stroke-linejoin="round" stroke-width="2"></path>
                        </svg>
                    </span>
                    <input
                        class="bg-gray-800/50 border-gray-700 text-xs rounded-full pl-10 pr-4 py-1.5 w-64 focus:ring-orange-500 focus:border-orange-500 text-gray-300"
                        placeholder="Search users, missions, badges..." type="text" />
                </div>
            </div>
            <div class="flex items-center gap-6">
                <div class="flex items-center gap-4 text-gray-400">
                    <button class="hover:text-white relative">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                            <path
                                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                        </svg>
                        <span
                            class="absolute top-0 right-0 w-2 h-2 bg-red-500 rounded-full border-2 border-slate-900"></span>
                    </button>
                    <button class="hover:text-white"><svg class="w-5 h-5" fill="none" stroke="currentColor"
                            viewbox="0 0 24 24">
                            <path
                                d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                        </svg></button>
                    <button class="hover:text-white"><svg class="w-5 h-5" fill="none" stroke="currentColor"
                            viewbox="0 0 24 24">
                            <path
                                d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                        </svg></button>
                </div>
                <div class="flex items-center gap-2 border-l border-gray-700 pl-6">
                    <div class="text-right">
                        <p class="text-xs font-bold text-white">Admin User</p>
                        <p class="text-[10px] text-gray-500">Super Administrator</p>
                    </div>
                    <img alt="Avatar" class="w-8 h-8 rounded-full border border-orange-500/50"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuDott9L7u_FKuVbcLQGgnqYguhQFSu99pnSdEN7oCFD61eJZ9UTdDv--dD47NHm2pjXERFZH8qvUtDF8p_IWTtiCpM1LlMflrzpzQvltRd13QE4-kQszFlFsIX3OWpL4zF1CwS6A27Czl8LRkIlE2yCpQ7x9w4azyGYQluTwYHvdIuI-8JcIxsK0ga8pzlgQxqqwmvpKSoIPh0sWuGW-jNkIx5KsXJ27_CGixH6BZ-g6BcmAUZmlGq6Jg" />
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                        <path d="M19 9l-7 7-7-7" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                    </svg>
                </div>
            </div>
        </header>
        <!-- END: Top Navbar -->
        <!-- BEGIN: Dashboard Content -->
        <div class="flex-1 overflow-y-auto p-6 space-y-6">
            <!-- BEGIN: Header Section -->
            <section class="flex items-center justify-between">
                <div>
                    <nav aria-label="Breadcrumb" class="flex text-[10px] text-gray-500 mb-1">
                        <ol class="inline-flex items-center space-x-1">
                            <li>Admin Panel</li>
                            <li><svg class="w-2 h-2 mx-1" fill="currentColor" viewbox="0 0 20 20">
                                    <path
                                        d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z">
                                    </path>
                                </svg></li>
                            <li class="text-gray-300">Badge Management</li>
                        </ol>
                    </nav>
                    <h1 class="text-2xl font-black text-white tracking-tight uppercase">Badge &amp; Achievement Center
                    </h1>
                    <p class="text-xs text-gray-400">Manage badges, achievements, levels, and rewards across the
                        platform.</p>
                </div>
                <button
                    class="bg-yellow-500 hover:bg-yellow-600 text-black font-bold py-2 px-6 rounded-md flex items-center gap-2 text-sm transition-all shadow-lg shadow-yellow-500/10">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                        <path d="M12 4v16m8-8H4" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                        </path>
                    </svg>
                    Create New Badge
                </button>
            </section>
            <!-- END: Header Section -->
            <!-- BEGIN: KPI Stats -->
            <div class="grid grid-cols-6 gap-4">
                <!-- Stat Card 1 -->
                <div class="card-bg p-4 rounded-lg border border-gray-800 flex items-center gap-4">
                    <div class="p-2 bg-purple-500/20 text-purple-400 rounded-lg">
                        <svg class="w-6 h-6" fill="currentColor" viewbox="0 0 20 20">
                            <path d="M5 4a2 2 0 012-2h6a2 2 0 012 2v14l-5-2.5L5 18V4z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-gray-500 uppercase">Total Badges</p>
                        <h4 class="text-lg font-bold">125</h4>
                        <p class="text-[9px] text-purple-400">+12 this month</p>
                    </div>
                </div>
                <!-- Stat Card 2 -->
                <div class="card-bg p-4 rounded-lg border border-gray-800 flex items-center gap-4">
                    <div class="p-2 bg-blue-500/20 text-blue-400 rounded-lg">
                        <svg class="w-6 h-6" fill="currentColor" viewbox="0 0 20 20">
                            <path
                                d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.382 0z">
                            </path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-gray-500 uppercase">Active Badges</p>
                        <h4 class="text-lg font-bold">98</h4>
                        <p class="text-[9px] text-green-400">78% of total</p>
                    </div>
                </div>
                <!-- ... more stats simplified -->
                <div class="card-bg p-4 rounded-lg border border-gray-800 flex items-center gap-4">
                    <div class="p-2 bg-green-500/20 text-green-400 rounded-lg"><svg class="w-6 h-6"
                            fill="currentColor" viewbox="0 0 20 20">
                            <path
                                d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z">
                            </path>
                        </svg></div>
                    <div>
                        <p class="text-[10px] font-bold text-gray-500 uppercase">Achievements</p>
                        <h4 class="text-lg font-bold">14,582</h4>
                        <p class="text-[9px] text-green-400">+254 this month</p>
                    </div>
                </div>
                <div class="card-bg p-4 rounded-lg border border-gray-800 flex items-center gap-4">
                    <div class="p-2 bg-yellow-500/20 text-yellow-400 rounded-lg"><svg class="w-6 h-6"
                            fill="currentColor" viewbox="0 0 20 20">
                            <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"></path>
                        </svg></div>
                    <div>
                        <p class="text-[10px] font-bold text-gray-500 uppercase">Certificates</p>
                        <h4 class="text-lg font-bold">3,251</h4>
                        <p class="text-[9px] text-yellow-400">+120 this month</p>
                    </div>
                </div>
                <div class="card-bg p-4 rounded-lg border border-gray-800 flex items-center gap-4">
                    <div class="p-2 bg-orange-500/20 text-orange-400 rounded-lg"><svg class="w-6 h-6"
                            fill="currentColor" viewbox="0 0 20 20">
                            <path
                                d="M11 3a1 1 0 10-2 0v1a1 1 0 102 0V3zM5.884 6.924a1 1 0 10-1.414-1.414l-.707.707a1 1 0 101.414 1.414l.707-.707z">
                            </path>
                        </svg></div>
                    <div>
                        <p class="text-[10px] font-bold text-gray-500 uppercase">XP Awarded</p>
                        <h4 class="text-lg font-bold">1.2M</h4>
                        <p class="text-[9px] text-orange-400">+25,000 this week</p>
                    </div>
                </div>
                <div class="card-bg p-4 rounded-lg border border-gray-800 flex items-center gap-4">
                    <div class="p-2 bg-yellow-500/20 text-yellow-400 rounded-lg"><svg class="w-6 h-6"
                            fill="currentColor" viewbox="0 0 20 20">
                            <path
                                d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z">
                            </path>
                        </svg></div>
                    <div>
                        <p class="text-[10px] font-bold text-gray-500 uppercase">Participants</p>
                        <h4 class="text-lg font-bold">1.2k</h4>
                        <p class="text-[9px] text-yellow-400">+12% this month</p>
                    </div>
                </div>
            </div>
            <!-- END: KPI Stats -->
            <div class="grid grid-cols-12 gap-6">
                <!-- BEGIN: Badge Library -->
                <div class="col-span-8 space-y-4">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-bold uppercase tracking-tight">Badge Library</h3>
                        <button class="text-xs text-yellow-500 flex items-center gap-1 hover:underline">View All Badges
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                                <path d="M9 5l7 7-7 7"></path>
                            </svg></button>
                    </div>
                    <div class="grid grid-cols-5 gap-3">
                        <!-- Badge Item 1 -->
                        <div class="card-bg border border-gray-800 rounded-lg p-3 text-center space-y-3">
                            <div class="relative inline-block mx-auto">
                                <div
                                    class="w-16 h-16 bg-yellow-500/10 rounded-full flex items-center justify-center text-yellow-500 border border-yellow-500/20">
                                    <svg class="w-10 h-10" fill="currentColor" viewbox="0 0 20 20">
                                        <path clip-rule="evenodd"
                                            d="M10 2a1 1 0 011 1v1.323l3.954 1.582 1.599-.8a1 1 0 01.894 1.79l-1.233.616 1.738 5.42a1 1 0 01-.285 1.05l-3.293 3.293a1 1 0 01-1.414 0l-3.293-3.293a1 1 0 01-.285-1.05l1.738-5.42-1.233-.616a1 1 0 01.894-1.79l1.599.8L9 4.323V3a1 1 0 011-1zm0 5a3 3 0 100 6 3 3 0 000-6z"
                                            fill-rule="evenodd"></path>
                                    </svg>
                                </div>
                            </div>
                            <div>
                                <h5 class="text-[10px] font-bold uppercase text-white">Identity Builder</h5>
                                <p class="text-[8px] text-gray-500 mt-1">Achieve an identity score of 80% or higher</p>
                            </div>
                            <div
                                class="bg-yellow-500/20 text-yellow-500 text-[9px] py-0.5 rounded-full inline-block px-3">
                                500 XP</div>
                            <div class="flex justify-center gap-2">
                                <button
                                    class="w-6 h-6 bg-gray-800 rounded flex items-center justify-center text-gray-400 hover:text-white"><svg
                                        class="w-3 h-3" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                                        <path
                                            d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                        </path>
                                    </svg></button>
                                <button
                                    class="w-6 h-6 bg-gray-800 rounded flex items-center justify-center text-gray-400 hover:text-white"><svg
                                        class="w-3 h-3" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                                        <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg></button>
                                <button
                                    class="w-6 h-6 bg-gray-800 rounded flex items-center justify-center text-gray-400 hover:text-white"><svg
                                        class="w-3 h-3" fill="currentColor" viewbox="0 0 20 20">
                                        <path
                                            d="M6 10a2 2 0 11-4 0 2 2 0 014 0zM12 10a2 2 0 11-4 0 2 2 0 014 0zM16 12a2 2 0 100-4 2 2 0 000 4z">
                                        </path>
                                    </svg></button>
                            </div>
                        </div>
                        <!-- Badge Item 2 -->
                        <div class="card-bg border border-gray-800 rounded-lg p-3 text-center space-y-3">
                            <div
                                class="w-16 h-16 mx-auto bg-orange-500/10 rounded-full flex items-center justify-center text-orange-500 border border-orange-500/20">
                                <svg class="w-10 h-10" fill="currentColor" viewbox="0 0 20 20">
                                    <path
                                        d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z">
                                    </path>
                                </svg>
                            </div>
                            <div>
                                <h5 class="text-[10px] font-bold uppercase text-white">Discipline Master</h5>
                                <p class="text-[8px] text-gray-500 mt-1">Maintain consistency for 30 days.</p>
                            </div>
                            <div
                                class="bg-orange-500/20 text-orange-500 text-[9px] py-0.5 rounded-full inline-block px-3">
                                750 XP</div>
                            <div class="flex justify-center gap-2">
                                <button
                                    class="w-6 h-6 bg-gray-800 rounded flex items-center justify-center text-gray-400 hover:text-white"><svg
                                        class="w-3 h-3" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                                        <path
                                            d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                        </path>
                                    </svg></button>
                                <button
                                    class="w-6 h-6 bg-gray-800 rounded flex items-center justify-center text-gray-400 hover:text-white"><svg
                                        class="w-3 h-3" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                                        <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg></button>
                                <button
                                    class="w-6 h-6 bg-gray-800 rounded flex items-center justify-center text-gray-400 hover:text-white"><svg
                                        class="w-3 h-3" fill="currentColor" viewbox="0 0 20 20">
                                        <path
                                            d="M6 10a2 2 0 11-4 0 2 2 0 014 0zM12 10a2 2 0 11-4 0 2 2 0 014 0zM16 12a2 2 0 100-4 2 2 0 000 4z">
                                        </path>
                                    </svg></button>
                            </div>
                        </div>
                        <!-- Badge Item 3 -->
                        <div class="card-bg border border-gray-800 rounded-lg p-3 text-center space-y-3">
                            <div
                                class="w-16 h-16 mx-auto bg-blue-500/10 rounded-full flex items-center justify-center text-blue-500 border border-blue-500/20">
                                <svg class="w-10 h-10" fill="currentColor" viewbox="0 0 20 20">
                                    <path
                                        d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z">
                                    </path>
                                </svg>
                            </div>
                            <div>
                                <h5 class="text-[10px] font-bold uppercase text-white">Community Builder</h5>
                                <p class="text-[8px] text-gray-500 mt-1">Complete 5 approved community projects</p>
                            </div>
                            <div class="bg-blue-500/20 text-blue-400 text-[9px] py-0.5 rounded-full inline-block px-3">
                                1000 XP</div>
                            <div class="flex justify-center gap-2">
                                <button
                                    class="w-6 h-6 bg-gray-800 rounded flex items-center justify-center text-gray-400 hover:text-white"><svg
                                        class="w-3 h-3" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                                        <path
                                            d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                        </path>
                                    </svg></button>
                                <button
                                    class="w-6 h-6 bg-gray-800 rounded flex items-center justify-center text-gray-400 hover:text-white"><svg
                                        class="w-3 h-3" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                                        <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg></button>
                                <button
                                    class="w-6 h-6 bg-gray-800 rounded flex items-center justify-center text-gray-400 hover:text-white"><svg
                                        class="w-3 h-3" fill="currentColor" viewbox="0 0 20 20">
                                        <path
                                            d="M6 10a2 2 0 11-4 0 2 2 0 014 0zM12 10a2 2 0 11-4 0 2 2 0 014 0zM16 12a2 2 0 100-4 2 2 0 000 4z">
                                        </path>
                                    </svg></button>
                            </div>
                        </div>
                        <!-- Badge Item 4 -->
                        <div class="card-bg border border-gray-800 rounded-lg p-3 text-center space-y-3">
                            <div
                                class="w-16 h-16 mx-auto bg-green-500/10 rounded-full flex items-center justify-center text-green-500 border border-green-500/20">
                                <svg class="w-10 h-10" fill="currentColor" viewbox="0 0 20 20">
                                    <path clip-rule="evenodd"
                                        d="M10 2a1 1 0 011 1v1.323l3.954 1.582 1.599-.8a1 1 0 01.894 1.79l-1.233.616 1.738 5.42a1 1 0 01-.285 1.05l-3.293 3.293a1 1 0 01-1.414 0l-3.293-3.293a1 1 0 01-.285-1.05l1.738-5.42-1.233-.616a1 1 0 01.894-1.79l1.599.8L9 4.323V3a1 1 0 011-1zm0 5a3 3 0 100 6 3 3 0 000-6z"
                                        fill-rule="evenodd"></path>
                                </svg>
                            </div>
                            <div>
                                <h5 class="text-[10px] font-bold uppercase text-white">Stewardship Champ</h5>
                                <p class="text-[8px] text-gray-500 mt-1">Complete actions in all 4 areas</p>
                            </div>
                            <div
                                class="bg-green-500/20 text-green-400 text-[9px] py-0.5 rounded-full inline-block px-3">
                                1500 XP</div>
                            <div class="flex justify-center gap-2">
                                <button
                                    class="w-6 h-6 bg-gray-800 rounded flex items-center justify-center text-gray-400 hover:text-white"><svg
                                        class="w-3 h-3" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                                        <path
                                            d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                        </path>
                                    </svg></button>
                                <button
                                    class="w-6 h-6 bg-gray-800 rounded flex items-center justify-center text-gray-400 hover:text-white"><svg
                                        class="w-3 h-3" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                                        <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg></button>
                                <button
                                    class="w-6 h-6 bg-gray-800 rounded flex items-center justify-center text-gray-400 hover:text-white"><svg
                                        class="w-3 h-3" fill="currentColor" viewbox="0 0 20 20">
                                        <path
                                            d="M6 10a2 2 0 11-4 0 2 2 0 014 0zM12 10a2 2 0 11-4 0 2 2 0 014 0zM16 12a2 2 0 100-4 2 2 0 000 4z">
                                        </path>
                                    </svg></button>
                            </div>
                        </div>
                        <!-- Badge Item 5 -->
                        <div
                            class="card-bg border border-gray-800 rounded-lg p-3 text-center space-y-3 border-dashed border-purple-500/40">
                            <div
                                class="w-16 h-16 mx-auto bg-purple-500/10 rounded-full flex items-center justify-center text-purple-500 border border-purple-500/20">
                                <svg class="w-10 h-10" fill="currentColor" viewbox="0 0 20 20">
                                    <path
                                        d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3z">
                                    </path>
                                </svg>
                            </div>
                            <div>
                                <h5 class="text-[10px] font-bold uppercase text-white">Legacy Builder</h5>
                                <p class="text-[8px] text-gray-500 mt-1">Reach the highest builder status</p>
                            </div>
                            <div
                                class="bg-purple-500/20 text-purple-400 text-[9px] py-0.5 rounded-full inline-block px-3">
                                Level Dependent</div>
                            <div class="flex justify-center gap-2">
                                <button
                                    class="w-6 h-6 bg-gray-800 rounded flex items-center justify-center text-gray-400 hover:text-white"><svg
                                        class="w-3 h-3" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                                        <path
                                            d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                        </path>
                                    </svg></button>
                                <button
                                    class="w-6 h-6 bg-gray-800 rounded flex items-center justify-center text-gray-400 hover:text-white"><svg
                                        class="w-3 h-3" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                                        <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg></button>
                                <button
                                    class="w-6 h-6 bg-gray-800 rounded flex items-center justify-center text-gray-400 hover:text-white"><svg
                                        class="w-3 h-3" fill="currentColor" viewbox="0 0 20 20">
                                        <path
                                            d="M6 10a2 2 0 11-4 0 2 2 0 014 0zM12 10a2 2 0 11-4 0 2 2 0 014 0zM16 12a2 2 0 100-4 2 2 0 000 4z">
                                        </path>
                                    </svg></button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- END: Badge Library -->
                <!-- BEGIN: Builder Level System -->
                <div class="col-span-4 space-y-4">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-bold uppercase tracking-tight">Builder Level System</h3>
                        <button class="text-xs text-yellow-500 flex items-center gap-1 hover:underline">Edit Levels
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                                <path
                                    d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                </path>
                            </svg></button>
                    </div>
                    <div class="card-bg border border-gray-800 rounded-lg p-4 space-y-3">
                        <!-- Level Row 7 -->
                        <div
                            class="flex items-center justify-between group cursor-pointer hover:bg-white/5 p-1 rounded transition-colors">
                            <div class="flex items-center gap-3">
                                <span
                                    class="w-6 h-6 bg-purple-500 text-white text-[10px] flex items-center justify-center rounded">7</span>
                                <span class="text-xs text-white">Legacy Builder</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-[10px] text-gray-400">100,000+ XP</span>
                                <svg class="w-3 h-3 text-gray-600" fill="none" stroke="currentColor"
                                    viewbox="0 0 24 24">
                                    <path d="M9 5l7 7-7 7"></path>
                                </svg>
                            </div>
                        </div>
                        <!-- Level Row 6 -->
                        <div
                            class="flex items-center justify-between group cursor-pointer hover:bg-white/5 p-1 rounded transition-colors">
                            <div class="flex items-center gap-3">
                                <span
                                    class="w-6 h-6 bg-green-500 text-white text-[10px] flex items-center justify-center rounded">6</span>
                                <span class="text-xs text-white">Steward</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-[10px] text-gray-400">50,000+ XP</span>
                                <svg class="w-3 h-3 text-gray-600" fill="none" stroke="currentColor"
                                    viewbox="0 0 24 24">
                                    <path d="M9 5l7 7-7 7"></path>
                                </svg>
                            </div>
                        </div>
                        <!-- Level Row 5 -->
                        <div
                            class="flex items-center justify-between group cursor-pointer hover:bg-white/5 p-1 rounded transition-colors">
                            <div class="flex items-center gap-3">
                                <span
                                    class="w-6 h-6 bg-blue-500 text-white text-[10px] flex items-center justify-center rounded">5</span>
                                <span class="text-xs text-white">Community Leader</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-[10px] text-gray-400">25,000+ XP</span>
                                <svg class="w-3 h-3 text-gray-600" fill="none" stroke="currentColor"
                                    viewbox="0 0 24 24">
                                    <path d="M9 5l7 7-7 7"></path>
                                </svg>
                            </div>
                        </div>
                        <!-- Level Row 4 -->
                        <div
                            class="flex items-center justify-between group cursor-pointer hover:bg-white/5 p-1 rounded transition-colors">
                            <div class="flex items-center gap-3">
                                <span
                                    class="w-6 h-6 bg-blue-400 text-white text-[10px] flex items-center justify-center rounded">4</span>
                                <span class="text-xs text-white">Impact Builder</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-[10px] text-gray-400">10,000+ XP</span>
                                <svg class="w-3 h-3 text-gray-600" fill="none" stroke="currentColor"
                                    viewbox="0 0 24 24">
                                    <path d="M9 5l7 7-7 7"></path>
                                </svg>
                            </div>
                        </div>
                        <!-- Level Row 3 -->
                        <div
                            class="flex items-center justify-between group cursor-pointer hover:bg-white/5 p-1 rounded transition-colors">
                            <div class="flex items-center gap-3">
                                <span
                                    class="w-6 h-6 bg-yellow-500 text-white text-[10px] flex items-center justify-center rounded">3</span>
                                <span class="text-xs text-white">Builder</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-[10px] text-gray-400">5,000+ XP</span>
                                <svg class="w-3 h-3 text-gray-600" fill="none" stroke="currentColor"
                                    viewbox="0 0 24 24">
                                    <path d="M9 5l7 7-7 7"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- END: Builder Level System -->
                <!-- BEGIN: Achievement Management -->
                <div class="col-span-8 space-y-4">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-bold uppercase tracking-tight">Achievement Management</h3>
                    </div>
                    <div class="card-bg border border-gray-800 rounded-lg overflow-hidden">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-slate-800/50 text-gray-400 uppercase font-bold">
                                <tr>
                                    <th class="px-4 py-3">Badge / Achievement</th>
                                    <th class="px-4 py-3">Requirements</th>
                                    <th class="px-4 py-3">XP Reward</th>
                                    <th class="px-4 py-3">Issued</th>
                                    <th class="px-4 py-3">Status</th>
                                    <th class="px-4 py-3 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-800">
                                <tr class="hover:bg-white/5">
                                    <td class="px-4 py-3 flex items-center gap-2">
                                        <div
                                            class="w-5 h-5 bg-yellow-500/20 rounded-full flex items-center justify-center text-yellow-500">
                                            <svg class="w-3 h-3" fill="currentColor" viewbox="0 0 20 20">
                                                <path
                                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                                </path>
                                            </svg></div> Identity Builders
                                    </td>
                                    <td class="px-4 py-3 text-gray-400 italic">Identity Score 80%+</td>
                                    <td class="px-4 py-3">500 XP</td>
                                    <td class="px-4 py-3">3240</td>
                                    <td class="px-4 py-3"><span class="text-green-500 flex items-center gap-1"><span
                                                class="w-1.5 h-1.5 bg-green-500 rounded-full"></span> Active</span>
                                    </td>
                                    <td class="px-4 py-3 text-right space-x-1">
                                        <button class="p-1 hover:text-white"><svg class="w-4 h-4" fill="none"
                                                stroke="currentColor" viewbox="0 0 24 24">
                                                <path
                                                    d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                                </path>
                                            </svg></button>
                                        <button class="p-1 hover:text-white"><svg class="w-4 h-4" fill="none"
                                                stroke="currentColor" viewbox="0 0 24 24">
                                                <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            </svg></button>
                                        <button class="p-1 hover:text-red-500"><svg class="w-4 h-4" fill="none"
                                                stroke="currentColor" viewbox="0 0 24 24">
                                                <path
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                </path>
                                            </svg></button>
                                    </td>
                                </tr>
                                <tr class="hover:bg-white/5">
                                    <td class="px-4 py-3 flex items-center gap-2">
                                        <div
                                            class="w-5 h-5 bg-orange-500/20 rounded-full flex items-center justify-center text-orange-500">
                                            <svg class="w-3 h-3" fill="currentColor" viewbox="0 0 20 20">
                                                <path
                                                    d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z">
                                                </path>
                                            </svg></div> Discipline Master
                                    </td>
                                    <td class="px-4 py-3 text-gray-400 italic">30 Days Consistent</td>
                                    <td class="px-4 py-3">750 XP</td>
                                    <td class="px-4 py-3">2856</td>
                                    <td class="px-4 py-3"><span class="text-green-500 flex items-center gap-1"><span
                                                class="w-1.5 h-1.5 bg-green-500 rounded-full"></span> Active</span>
                                    </td>
                                    <td class="px-4 py-3 text-right space-x-1">
                                        <button class="p-1 hover:text-white"><svg class="w-4 h-4" fill="none"
                                                stroke="currentColor" viewbox="0 0 24 24">
                                                <path
                                                    d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                                </path>
                                            </svg></button>
                                        <button class="p-1 hover:text-white"><svg class="w-4 h-4" fill="none"
                                                stroke="currentColor" viewbox="0 0 24 24">
                                                <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            </svg></button>
                                        <button class="p-1 hover:text-red-500"><svg class="w-4 h-4" fill="none"
                                                stroke="currentColor" viewbox="0 0 24 24">
                                                <path
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                </path>
                                            </svg></button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="p-3 border-t border-gray-800 text-center">
                            <button
                                class="text-xs text-yellow-500 flex items-center gap-1 mx-auto hover:underline">View
                                All Achievements <svg class="w-3 h-3" fill="none" stroke="currentColor"
                                    viewbox="0 0 24 24">
                                    <path d="M19 9l-7 7-7-7"></path>
                                </svg></button>
                        </div>
                    </div>
                </div>
                <!-- END: Achievement Management -->
                <!-- BEGIN: Certificate Management -->
                <div class="col-span-4 space-y-4">
                    <h3 class="text-sm font-bold uppercase tracking-tight">Certificate Management</h3>
                    <div class="card-bg border border-gray-800 rounded-lg p-4 space-y-4">
                        <div class="space-y-3">
                            <div class="flex justify-between items-center text-xs">
                                <span class="flex items-center gap-2"><svg class="w-4 h-4 text-blue-500"
                                        fill="currentColor" viewbox="0 0 20 20">
                                        <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"></path>
                                    </svg> Total Certificates</span>
                                <span class="font-bold">3251</span>
                            </div>
                            <div class="flex justify-between items-center text-xs">
                                <span class="flex items-center gap-2 text-yellow-500"><span
                                        class="w-2 h-2 bg-yellow-500 rounded-full"></span> Pending Approval</span>
                                <div class="flex gap-2 items-center">
                                    <span class="font-bold">124</span>
                                    <button
                                        class="bg-gray-700 text-[8px] px-2 py-0.5 rounded text-white hover:bg-gray-600">Review</button>
                                </div>
                            </div>
                            <div class="flex justify-between items-center text-xs">
                                <span class="flex items-center gap-2 text-green-500"><span
                                        class="w-2 h-2 bg-green-500 rounded-full"></span> Active Certificates</span>
                                <div class="flex gap-2 items-center">
                                    <span class="font-bold">3082</span>
                                    <button
                                        class="bg-gray-700 text-[8px] px-2 py-0.5 rounded text-white hover:bg-gray-600">Active</button>
                                </div>
                            </div>
                            <div class="flex justify-between items-center text-xs">
                                <span class="flex items-center gap-2 text-red-500"><span
                                        class="w-2 h-2 bg-red-500 rounded-full"></span> Expired Certificates</span>
                                <div class="flex gap-2 items-center">
                                    <span class="font-bold">37</span>
                                    <button
                                        class="bg-gray-700 text-[8px] px-2 py-0.5 rounded text-white hover:bg-gray-600">Archive</button>
                                </div>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <button
                                class="bg-slate-700/50 hover:bg-slate-700 text-white text-[10px] py-2 rounded">Generate</button>
                            <button
                                class="bg-slate-700/50 hover:bg-slate-700 text-white text-[10px] py-2 rounded">Approve</button>
                            <button
                                class="bg-slate-700/50 hover:bg-slate-700 text-white text-[10px] py-2 rounded">Revoke</button>
                            <button
                                class="bg-slate-700/50 hover:bg-slate-700 text-white text-[10px] py-2 rounded">Download</button>
                        </div>
                        <button
                            class="w-full bg-green-600/20 text-green-400 border border-green-600/30 text-[10px] py-2 rounded flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="currentColor" viewbox="0 0 20 20">
                                <path clip-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                    fill-rule="evenodd"></path>
                            </svg>
                            Verify Certificate
                        </button>
                    </div>
                </div>
                <!-- END: Certificate Management -->
                <!-- BEGIN: XP Reward Structure -->
                <div class="col-span-8 space-y-4">
                    <h3 class="text-sm font-bold uppercase tracking-tight">XP Reward Structure</h3>
                    <div class="card-bg border border-gray-800 rounded-lg p-4 grid grid-cols-6 gap-4 text-center">
                        <div class="space-y-2">
                            <div
                                class="w-10 h-10 bg-green-500/10 rounded flex items-center justify-center text-green-400 mx-auto border border-green-500/20">
                                <svg class="w-6 h-6" fill="currentColor" viewbox="0 0 20 20">
                                    <path
                                        d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3z">
                                    </path>
                                </svg>
                            </div>
                            <p class="text-[9px] font-bold uppercase">Lesson Complete</p>
                            <p class="text-[11px] text-green-400">+50 XP</p>
                        </div>
                        <div class="space-y-2">
                            <div
                                class="w-10 h-10 bg-yellow-500/10 rounded flex items-center justify-center text-yellow-400 mx-auto border border-yellow-500/20">
                                <svg class="w-6 h-6" fill="currentColor" viewbox="0 0 20 20">
                                    <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"></path>
                                </svg>
                            </div>
                            <p class="text-[9px] font-bold uppercase">Quiz Pass</p>
                            <p class="text-[11px] text-yellow-400">+100 XP</p>
                        </div>
                        <div class="space-y-2">
                            <div
                                class="w-10 h-10 bg-orange-500/10 rounded flex items-center justify-center text-orange-400 mx-auto border border-orange-500/20">
                                <svg class="w-6 h-6" fill="currentColor" viewbox="0 0 20 20">
                                    <path
                                        d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z">
                                    </path>
                                </svg>
                            </div>
                            <p class="text-[9px] font-bold uppercase">Assignment Submitted</p>
                            <p class="text-[11px] text-orange-400">+250 XP</p>
                        </div>
                        <div class="space-y-2">
                            <div
                                class="w-10 h-10 bg-blue-500/10 rounded flex items-center justify-center text-blue-400 mx-auto border border-blue-500/20">
                                <svg class="w-6 h-6" fill="currentColor" viewbox="0 0 20 20">
                                    <path
                                        d="M3 6a3 3 0 013-3h10a1 1 0 01.8 1.6L14.25 8l2.55 3.4a1 1 0 01-.8 1.6H6a1 1 0 01-1-1V6z">
                                    </path>
                                </svg>
                            </div>
                            <p class="text-[9px] font-bold uppercase">Mission Complete</p>
                            <p class="text-[11px] text-blue-400">+500 XP</p>
                        </div>
                        <div class="space-y-2">
                            <div
                                class="w-10 h-10 bg-purple-500/10 rounded flex items-center justify-center text-purple-400 mx-auto border border-purple-500/20">
                                <svg class="w-6 h-6" fill="currentColor" viewbox="0 0 20 20">
                                    <path
                                        d="M7 3a1 1 0 000 2h6a1 1 0 100-2H7zM4 7a1 1 0 011-1h10a1 1 0 110 2H5a1 1 0 01-1-1zM2 11a2 2 0 012-2h12a2 2 0 012 2v4a2 2 0 01-2 2H4a2 2 0 01-2-2v-4z">
                                    </path>
                                </svg>
                            </div>
                            <p class="text-[9px] font-bold uppercase">Certificate Earned</p>
                            <p class="text-[11px] text-purple-400">+1000 XP</p>
                        </div>
                    </div>
                </div>
                <!-- END: XP Reward Structure -->
                <!-- BEGIN: Quick Actions -->
                <div class="col-span-4 space-y-4">
                    <h3 class="text-sm font-bold uppercase tracking-tight">Quick Actions</h3>
                    <div class="grid grid-cols-3 gap-2">
                        <button
                            class="card-bg border border-gray-800 p-3 rounded-lg hover:border-green-500 transition-colors flex flex-col items-center gap-2">
                            <svg class="w-6 h-6 text-green-500" fill="currentColor" viewbox="0 0 20 20">
                                <path d="M5 4a2 2 0 012-2h6a2 2 0 012 2v14l-5-2.5L5 18V4z"></path>
                            </svg>
                            <span class="text-[9px] font-bold text-gray-300">Create Badge</span>
                        </button>
                        <button
                            class="card-bg border border-gray-800 p-3 rounded-lg hover:border-yellow-500 transition-colors flex flex-col items-center gap-2">
                            <svg class="w-6 h-6 text-yellow-500" fill="currentColor" viewbox="0 0 20 20">
                                <path
                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                </path>
                            </svg>
                            <span class="text-[9px] font-bold text-gray-300">Issue Achievement</span>
                        </button>
                        <button
                            class="card-bg border border-gray-800 p-3 rounded-lg hover:border-blue-500 transition-colors flex flex-col items-center gap-2">
                            <svg class="w-6 h-6 text-blue-500" fill="currentColor" viewbox="0 0 20 20">
                                <path
                                    d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z">
                                </path>
                            </svg>
                            <span class="text-[9px] font-bold text-gray-300">Award XP</span>
                        </button>
                    </div>
                </div>
                <!-- END: Quick Actions -->
            </div>
        </div>
        <!-- END: Dashboard Content -->
    </main>
    <!-- END: Main Content Container -->
    <!-- BEGIN: Achievement Feed (Sidebar/Overlay Panel - Styled floating as per screenshot vibe) -->
    <aside class="w-80 sidebar-bg border-l border-gray-800 flex flex-col h-screen flex-shrink-0">
        <div class="p-6 space-y-6">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-bold uppercase tracking-tight">Achievement Feed</h3>
                <button class="text-[10px] text-yellow-500 hover:underline">View All</button>
            </div>
            <div class="space-y-5">
                <!-- Feed Item 1 -->
                <div class="flex items-start gap-3">
                    <img alt="Sarah" class="w-10 h-10 rounded-full border-2 border-green-500/30"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuCRgFsxlPGBGmve4ePpbf0QxpQFz3w9D1cQfeqn_8Gu4ej_T66EaaTnE5BgKp_ZMYkgOT9cBbcl0P3pa-Ci2Vw23CYqOBPq9LmhyHd-8wgcbW3C2Si8LE8EmzezCl21ZJqWHIzCFqEdLzi5UHwo4yLqT6kujBLL2goycsPbxk79wso7U-iBHWEh3_s229BMTkk-OpNmgy8Z1qylDUlKJ89dZUI13DYeOotsgNgOXwSRlhmNRsh3hL5DUg" />
                    <div class="flex-1 min-w-0">
                        <p class="text-[11px] font-bold text-white truncate">Sarah Johnson</p>
                        <p class="text-[10px] text-gray-400">earned <span class="text-green-400 font-bold">Stewardship
                                Champion</span></p>
                        <p class="text-[8px] text-gray-600 mt-1">May 21, 2024 - 10:45 AM</p>
                    </div>
                    <div class="text-green-500"><svg class="w-6 h-6" fill="currentColor" viewbox="0 0 20 20">
                            <path clip-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                fill-rule="evenodd"></path>
                        </svg></div>
                </div>
                <!-- Feed Item 2 -->
                <div class="flex items-start gap-3">
                    <img alt="Jordan" class="w-10 h-10 rounded-full border-2 border-purple-500/30"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuAhnmct57Uq6jMMIkJ27CF3XNG3JiojuGfGtSoiXjA4E5JbYzqM6tFfxcJfiTnYtFzZUMafNVJeFioP1n8vZCOuYx1qWXQi2wV5NwqGpI0bX2ZaPI49DH2dPlFflAvGdR7fkX6ViKcNEv9DiBXQqm1opxxrHND0JyboIbjLu6QP1gMZQ6_Qdl9Tq1vZOJNzfGIZ4A8osOgxdkxtmo2VIhnVH8wQRWoSyaCvh2rQJC76sPIDfvh4lFkQyw" />
                    <div class="flex-1 min-w-0">
                        <p class="text-[11px] font-bold text-white truncate">Jordan Smith</p>
                        <p class="text-[10px] text-gray-400">earned <span class="text-purple-400 font-bold">Legacy
                                Builder</span></p>
                        <p class="text-[8px] text-gray-600 mt-1">May 21, 2024 - 09:12 AM</p>
                    </div>
                    <div class="text-purple-500"><svg class="w-6 h-6" fill="currentColor" viewbox="0 0 20 20">
                            <path
                                d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3z">
                            </path>
                        </svg></div>
                </div>
                <!-- Feed Item 3 -->
                <div class="flex items-start gap-3">
                    <img alt="Michael" class="w-10 h-10 rounded-full border-2 border-orange-500/30"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuBjNNpKncsENICdvBuK4vue-AR-YZPzMSVZUOj5gEBcJA4oW2eM7hW_9zE9LqQi6vHhrcEathjkjwp-zXsrYpEbSnMggzEa5cK5eidQYXHSdOrVz7T8uhjJp5SCAEIF_z6Q_uv2jYVWgjqgtauy2FkSxew5WuA4B9jI4L3zzRQ-GxsU12GZ0L1jnnMSFF4OaRqTHZQQLjs2CHcjLIZ5S9faSPcpJsTz4JvUM0eNJeFciZJq9QnyNECc9Q" />
                    <div class="flex-1 min-w-0">
                        <p class="text-[11px] font-bold text-white truncate">Michael Brown</p>
                        <p class="text-[10px] text-gray-400">earned <span class="text-orange-400 font-bold">Discipline
                                Master</span></p>
                        <p class="text-[8px] text-gray-600 mt-1">May 20, 2024 - 05:30 PM</p>
                    </div>
                    <div class="text-orange-500"><svg class="w-6 h-6" fill="currentColor" viewbox="0 0 20 20">
                            <path
                                d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z">
                            </path>
                        </svg></div>
                </div>
                <!-- Feed Item 4 -->
                <div class="flex items-start gap-3">
                    <img alt="Emily" class="w-10 h-10 rounded-full border-2 border-blue-500/30"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuCbfjDfbRO241-IxZB4b_QbIK0NXqFZyHrOX764rpysMrNf5CrTOimZRH5drWIxR16xzLiNn59wY0hWG_--3y3RBu5qO2ZHjTN9R8qRJEeK6fhWr4kve5wLGunGwr-me9EbL4fcoBloq7ZTPbF1SiLXgYhYsL8l4CGSLqAut6CipAm-NbfyDqQPKT5tU1mmPilKoXwdIpG5jHFMx4QqsUXWg_wB0S7yJ0Y0YrR0WX_KfznOHFAXdeMeMg" />
                    <div class="flex-1 min-w-0">
                        <p class="text-[11px] font-bold text-white truncate">Emily Davis</p>
                        <p class="text-[10px] text-gray-400">earned <span class="text-blue-400 font-bold">Community
                                Builder</span></p>
                        <p class="text-[8px] text-gray-600 mt-1">May 20, 2024 - 03:22 PM</p>
                    </div>
                    <div class="text-blue-500"><svg class="w-6 h-6" fill="currentColor" viewbox="0 0 20 20">
                            <path
                                d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z">
                            </path>
                        </svg></div>
                </div>
            </div>
        </div>
    </aside>
    <!-- END: Achievement Feed -->
</body>

</html>
