<main class="flex-1 bg-black overflow-y-auto p-8 relative" data-purpose="main-dashboard">
    <!-- BEGIN: Header -->
    <header class="flex items-center justify-between mb-8" data-purpose="top-header">
        <div>
            <h2 class="text-2xl font-black text-white tracking-tight uppercase">Welcome back, Jordan!</h2>
        </div>
        <div class="flex items-center space-x-6">
            <!-- Notification Icons -->
            <div class="flex items-center space-x-4">
                <button class="relative text-zinc-400 hover:text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                    </svg>
                    <span
                        class="absolute -top-1 -right-1 bg-[#F5B544] text-black text-[8px] font-bold px-1 rounded-full">3</span>
                </button>
                <button class="text-zinc-400 hover:text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                    </svg>
                </button>
            </div>
            <!-- User Profile -->
            <div class="flex items-center space-x-3 bg-zinc-900/50 p-1 pr-4 rounded-full border border-zinc-800">
                <img alt="Jordan Smith" class="w-10 h-10 rounded-full border-2 border-zinc-700"
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuAAGIIHrF76HCP6KF03P-ZRT_CgWC9q4_Q5Dg6iM9r5tINEarqC-qQ_VMXFOB7pBZdwbyYPoDjnzZJ_w3y9CkdLJoYui0XYH4yHJRmjM0uiAwQlzFaAk30JR844KLkKlWHGIt14CHIi98rtboCq-qskKDAMIsVOV9ULwNbMYd2SqVPsnN4POuOMCr-PgUq96zgkM4KfxKz_xp8cbxFzP9CwTsCRFvyy1bsD4IUPP7_SZJ8_oe9t-RlG">
                <div class="text-left">
                    <p class="text-xs font-bold text-white leading-none">Jordan Smith</p>
                    <p class="text-[10px] text-zinc-500 uppercase tracking-tighter">Level 2 Leader</p>
                </div>
                <svg class="w-4 h-4 text-zinc-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M19 9l-7 7-7-7" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                </svg>
            </div>
        </div>
    </header>
    <!-- END: Header -->
    <!-- BEGIN: Stat Cards Grid -->
    <section class="grid grid-cols-4 gap-4 mb-6" data-purpose="top-stats-row">
        <!-- Card 1 -->
        <div class="bg-[#111111] border border-zinc-800 p-4 rounded-xl flex items-center space-x-4">
            <div class="text-[#F5B544]">
                <svg class="w-10 h-10" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2L9.5 8.5 2 9.2l5.4 5.3L6.1 22 12 18.5 17.9 22l-1.3-7.5 5.4-5.3-7.5-.7L12 2z"></path>
                </svg>
            </div>
            <div>
                <p class="text-[10px] text-zinc-500 uppercase font-bold tracking-widest">Current Stage</p>
                <h3 class="text-xl font-black text-white">LEVEL 2</h3>
                <p class="text-[9px] text-zinc-500">developing leader</p>
            </div>
        </div>
        <!-- Card 2 -->
        <div class="bg-[#111111] border border-zinc-800 p-4 rounded-xl text-center">
            <p class="text-[10px] text-zinc-500 uppercase font-bold tracking-widest">Total Score</p>
            <h3 class="text-2xl font-black text-white">342</h3>
            <p class="text-[9px] text-zinc-500">POINTS</p>
        </div>
        <!-- Card 3 -->
        <div class="bg-[#111111] border border-zinc-800 p-4 rounded-xl text-center">
            <p class="text-[10px] text-zinc-500 uppercase font-bold tracking-widest">Team Rank</p>
            <h3 class="text-2xl font-black text-white text-[#F5B544]">#7</h3>
            <p class="text-[9px] text-zinc-500">out of 100 teams</p>
        </div>
        <!-- Card 4 -->
        <div class="bg-[#111111] border border-zinc-800 p-4 rounded-xl text-center">
            <p class="text-[10px] text-zinc-500 uppercase font-bold tracking-widest">Global Rank</p>
            <h3 class="text-2xl font-black text-white">#156</h3>
            <p class="text-[9px] text-zinc-500">out of 2,412 participants</p>
        </div>
    </section>
    <!-- END: Stat Cards Grid -->
    <!-- BEGIN: Mid Section - Progress & Activity -->
    <section class="grid grid-cols-3 gap-6 mb-6" data-purpose="progress-activity-row">
        <!-- Progress Bar Card -->
        <div class="col-span-2 bg-[#111111] border border-zinc-800 p-6 rounded-xl">
            <div class="flex justify-between items-end mb-6">
                <div>
                    <h4 class="text-sm font-black text-white uppercase tracking-widest mb-1">Your Progress</h4>
                    <p class="text-xs text-zinc-500 uppercase font-semibold">Next: Level 3 - Impact Builder</p>
                </div>
                <div class="text-right">
                    <span class="text-xs font-bold text-white">342 / 500 XP</span>
                </div>
            </div>
            <div class="w-full bg-zinc-800 rounded-full h-2 relative overflow-hidden">
                <div class="bg-gradient-to-r from-[#F5B544] to-[#ffda94] h-full rounded-full" style="width: 99%;"></div>
            </div>
            <div class="text-right mt-1">
                <span class="text-[10px] text-zinc-500 font-bold">99%</span>
            </div>
        </div>
        <!-- Weekly Activity Card -->
        <div
            class="bg-[#111111] border border-zinc-800 p-6 rounded-xl flex flex-col items-center justify-center relative overflow-hidden">
            <h4 class="text-sm font-black text-white uppercase tracking-widest mb-4 absolute top-6 left-6">Weekly
                Activity</h4>
            <div class="relative flex items-center justify-center w-24 h-24 mt-4">
                <!-- Circular Progress SVG -->
                <svg class="w-full h-full -rotate-90">
                    <circle class="text-zinc-800" cx="48" cy="48" fill="transparent" r="40"
                        stroke="currentColor" stroke-width="8"></circle>
                    <circle class="text-[#F5B544]" cx="48" cy="48" fill="transparent" r="40"
                        stroke="currentColor" stroke-dasharray="251.2" stroke-dashoffset="0" stroke-width="8"></circle>
                </svg>
                <div class="absolute inset-0 flex flex-col items-center justify-center">
                    <span class="text-xl font-black text-white">7/7</span>
                    <span class="text-[8px] text-zinc-500 uppercase">Completed</span>
                </div>
            </div>
            <p class="text-[10px] text-zinc-500 font-bold mt-4 italic">Great job! You're on fire!</p>
        </div>
    </section>
    <!-- END: Mid Section -->
    <!-- BEGIN: Grid Content - Missions, Team, Announcements -->
    <section class="grid grid-cols-3 gap-4 mb-6" data-purpose="missions-team-row">
        <!-- Upcoming Missions -->
        <div class="bg-[#111111] border border-zinc-800 rounded-xl overflow-hidden flex flex-col">
            <div class="p-4 flex justify-between items-center border-b border-zinc-800/50">
                <h4 class="text-[10px] font-black text-white uppercase tracking-widest">Upcoming Missions</h4>
                <a class="text-[9px] text-[#F5B544] uppercase font-bold hover:underline" href="#">View All</a>
            </div>
            <div class="p-4 flex-1 space-y-4">
                <div class="flex space-x-3">
                    <div
                        class="w-10 h-10 bg-zinc-900 border border-zinc-800 rounded flex flex-col items-center justify-center flex-shrink-0">
                        <span class="text-[8px] text-zinc-500 font-bold uppercase">MAY</span>
                        <span class="text-sm font-bold text-white">24</span>
                    </div>
                    <div class="flex-1">
                        <p class="text-[10px] font-bold text-white uppercase mb-1">Community Overview</p>
                        <p class="text-[9px] text-zinc-500 leading-tight">Identify 5 community leaders and summarize
                            their influence.</p>
                        <p class="text-[8px] text-[#F5B544] font-bold mt-1 uppercase tracking-tighter">Due in 2 days
                        </p>
                    </div>
                </div>
                <div class="flex space-x-3 opacity-60">
                    <div
                        class="w-10 h-10 bg-zinc-900 border border-zinc-800 rounded flex flex-col items-center justify-center flex-shrink-0">
                        <span class="text-[8px] text-zinc-500 font-bold uppercase">MAY</span>
                        <span class="text-sm font-bold text-white">27</span>
                    </div>
                    <div class="flex-1">
                        <p class="text-[10px] font-bold text-white uppercase mb-1">Team Collaboration</p>
                        <p class="text-[9px] text-zinc-500 leading-tight">Work with your team to develop a project
                            proposal.</p>
                        <p class="text-[8px] text-zinc-500 font-bold mt-1 uppercase tracking-tighter">Upcoming</p>
                    </div>
                </div>
            </div>
        </div>
        <!-- My Team -->
        <div class="bg-[#111111] border border-zinc-800 rounded-xl overflow-hidden flex flex-col">
            <div class="p-4 flex justify-between items-center border-b border-zinc-800/50">
                <h4 class="text-[10px] font-black text-white uppercase tracking-widest">My Team</h4>
                <a class="text-[9px] text-[#F5B544] uppercase font-bold hover:underline" href="#">View Team</a>
            </div>
            <div class="p-4 flex flex-col items-center justify-center flex-1 space-y-4">
                <div class="flex items-center space-x-3">
                    <img class="w-8 h-8 rounded-full"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuBwGbFg6sCRWvb0swMEt5Lfn9iT9Tmf9R1xQLfI4Ys93qvK7j8tZ-vP0X4rhqr4mqfnwHhBL7-xY34BXTUxyP4yIVkyvPIDEVd5npz5iC5dd0DxFfaygJ4oIthqPxcBNrW2kivIcymSp_ldh_JeAT14LJcZkQAFFo6yLVBl8hE4_Z0t6pP8h8HY9gK3F3XfSSE8JIBYTGHG9WsoRwcP5jRZFqDkFzOpF8BAOL7bLSLCu8ailktZu8TW">
                    <span class="text-sm font-black text-white uppercase tracking-widest">Builders United</span>
                </div>
                <div class="flex -space-x-2">
                    <img class="w-8 h-8 rounded-full border-2 border-zinc-900"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuDFdaqGThIsqp-uOSssu368j9IVwhSsrVvF0HWI_vtDSshb067cKIyniBM7l4otmavkyjiWcdOnsQ5TyCvnzc_XYdva7z1R5R8XF2fonTFYGWZJV6_xOC4ZthlCSjWUn_pm9J6yb_M3alT4OWlBwcI7BGMBrvkQkrIToJT08zgrUSV7yLiWVjn83Hy4TdbajLR4eQikVc-wNCnrnsScPpVlBBFNyk5RfT1DZDfhzrzUnCkhT2nlqYnP">
                    <img class="w-8 h-8 rounded-full border-2 border-zinc-900"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuBBvSa1j4jgUUX7RWCBQb2XOLbo9d_N__aSSO8wU93Feolz5p2xOkK_vakT0fHskTdOrbajT7oZl80nCuCX6WNGQIfzkQoFvlm22OZuWjN8EpMWtRp_lezU8ynBIxGtvR51KtNLWmGevPeOOT8k5zjo6KxkWCb7wooTYXBH8Vh3JxjgGMJjjkq9er1bvwZ9ZouBydSHVHphgmCT-CTBOEr3gtYpWhWmZRR0BFK6XcZ_JyaUwl7ttKPa">
                    <img class="w-8 h-8 rounded-full border-2 border-zinc-900"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuBXBrHnoiY08USZc6Ex-qczJyNSQQFbpmMDLN_PeoLlKD-5w8F8mQKd844uAiTxPHuSdLQNidccwmJYHBr8U8kxxMascPmxZWUgkGHUm5O6H_oTr5_sVZxQtc281OfTEP_lDDtLsUMDmSq8NbWAEtUBvBF7n8gLn6EezR_3zBKx7Pv0GUSrpsyC1YQM26vxK5U26qXASlHCo-9O1lt1iB3UZh0788zVSC0J-E2Es8G3zy1ZI_uq-WYe">
                    <img class="w-8 h-8 rounded-full border-2 border-zinc-900"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuB9UONok3M8oWdB4XEOPyJy14E3-shHeQw2wKzTZxtQrTBqgnTfWSvLlJgUiPFQv5j2KbPTq8XZaKpRowQ7FDJqspWMCdVTeQd-m7Q844gEmMecj65am4Blk4ziywB2Iw6y4nMuk0pF76LGGfIVcL5En1751IzOE4x5BtZW1QoR66Py5r1JBGdgIqyBraTJWDqKaRwAPkY-Ws-srgnwaYrC4pVCqRUBPxW1BNiigUFwMPwoSYb_2ynf">
                    <div
                        class="w-8 h-8 rounded-full bg-zinc-800 border-2 border-zinc-900 flex items-center justify-center text-[10px] font-bold text-zinc-400">
                        +5</div>
                </div>
                <div class="text-center w-full pt-2 border-t border-zinc-800/50">
                    <p class="text-[10px] text-zinc-500 uppercase font-bold">Team Score</p>
                    <p class="text-xl font-black text-white">1842 PTS</p>
                    <p class="text-[10px] text-[#F5B544] font-black uppercase">Team Rank #7</p>
                </div>
            </div>
        </div>
        <!-- Announcements -->
        <div class="bg-[#111111] border border-zinc-800 rounded-xl overflow-hidden flex flex-col">
            <div class="p-4 flex justify-between items-center border-b border-zinc-800/50">
                <h4 class="text-[10px] font-black text-white uppercase tracking-widest">Announcements</h4>
                <a class="text-[9px] text-[#F5B544] uppercase font-bold hover:underline" href="#">View All</a>
            </div>
            <div class="p-4 flex-1 space-y-4">
                <div class="flex items-start space-x-3">
                    <div class="p-2 bg-[#F5B544]/10 text-[#F5B544] rounded">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-white uppercase">New Training Module</p>
                        <p class="text-[9px] text-zinc-400">Leadership Principles now available</p>
                        <span class="text-[8px] text-zinc-600 uppercase font-bold">1 hour ago</span>
                    </div>
                </div>
                <div class="flex items-start space-x-3">
                    <div class="p-2 bg-blue-500/10 text-blue-400 rounded">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-white uppercase">Live Q&amp;A with Mentors</p>
                        <p class="text-[9px] text-zinc-400">This Friday at 7:00 PM EST</p>
                        <span class="text-[8px] text-zinc-600 uppercase font-bold">Today</span>
                    </div>
                </div>
                <div class="flex items-start space-x-3">
                    <div class="p-2 bg-green-500/10 text-green-400 rounded">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M13 10V3L4 14h7v7l9-11h-7z" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-white uppercase text-[#F5B544]">Impact Challenge</p>
                        <p class="text-[9px] text-zinc-400">New challenge starts June 1st!</p>
                        <span class="text-[8px] text-zinc-600 uppercase font-bold">Recently</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- END: Grid Content -->
    <!-- BEGIN: Lower Row - Progress Details & Charts -->
    <section class="grid grid-cols-3 gap-6 mb-6" data-purpose="charts-row">
        <!-- Training Progress Bar Charts -->
        <div class="bg-[#111111] border border-zinc-800 p-6 rounded-xl">
            <div class="flex justify-between items-center mb-6">
                <h4 class="text-[10px] font-black text-white uppercase tracking-widest">Training Progress</h4>
                <a class="text-[9px] text-zinc-500 uppercase hover:text-white" href="#">View All</a>
            </div>
            <div class="space-y-4">
                <div class="space-y-1">
                    <div class="flex justify-between text-[8px] text-zinc-500 uppercase font-bold">
                        <span class="">Discipline</span>
                        <span class="">100%</span>
                    </div>
                    <div class="w-full bg-zinc-900 h-1 rounded-full overflow-hidden">
                        <div class="bg-green-500 h-full w-[100%]"></div>
                    </div>
                </div>
                <div class="space-y-1">
                    <div class="flex justify-between text-[8px] text-zinc-500 uppercase font-bold">
                        <span class="">Leadership</span>
                        <span class="">85%</span>
                    </div>
                    <div class="w-full bg-zinc-900 h-1 rounded-full overflow-hidden">
                        <div class="bg-blue-500 h-full w-[85%]"></div>
                    </div>
                </div>
                <div class="space-y-1">
                    <div class="flex justify-between text-[8px] text-zinc-500 uppercase font-bold">
                        <span class="">Execution</span>
                        <span class="">60%</span>
                    </div>
                    <div class="w-full bg-zinc-900 h-1 rounded-full overflow-hidden">
                        <div class="bg-[#F5B544] h-full w-[60%]"></div>
                    </div>
                </div>
                <div class="space-y-1">
                    <div class="flex justify-between text-[8px] text-zinc-500 uppercase font-bold">
                        <span class="">Teamwork</span>
                        <span class="">45%</span>
                    </div>
                    <div class="w-full bg-zinc-900 h-1 rounded-full overflow-hidden">
                        <div class="bg-red-500 h-full w-[45%]"></div>
                    </div>
                </div>
                <div class="space-y-1">
                    <div class="flex justify-between text-[8px] text-zinc-500 uppercase font-bold">
                        <span class="">Community</span>
                        <span class="">20%</span>
                    </div>
                    <div class="w-full bg-zinc-900 h-1 rounded-full overflow-hidden">
                        <div class="bg-zinc-600 h-full w-[20%]"></div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Score Breakdown Donut -->
        <div class="bg-[#111111] border border-zinc-800 p-6 rounded-xl">
            <h4 class="text-[10px] font-black text-white uppercase tracking-widest mb-6">Score Breakdown</h4>
            <div class="flex items-center">
                <div class="relative w-28 h-28 flex-shrink-0">
                    <svg class="w-full h-full" viewBox="0 0 100 100">
                        <circle cx="50" cy="50" fill="transparent" r="40" stroke="#333"
                            stroke-width="12"></circle>
                        <!-- Visual representation segments -->
                        <circle cx="50" cy="50" fill="transparent" r="40" stroke="green"
                            stroke-dasharray="251.2" stroke-dashoffset="100" stroke-width="12"></circle>
                        <circle cx="50" cy="50" fill="transparent" r="40" stroke="blue"
                            stroke-dasharray="251.2" stroke-dashoffset="150" stroke-width="12"
                            transform="rotate(45 50 50)"></circle>
                        <circle cx="50" cy="50" fill="transparent" r="40" stroke="#F5B544"
                            stroke-dasharray="251.2" stroke-dashoffset="200" stroke-width="12"
                            transform="rotate(120 50 50)"></circle>
                    </svg>
                    <div class="absolute inset-0 flex flex-col items-center justify-center">
                        <span class="text-2xl font-black text-white">342</span>
                        <span class="text-[8px] text-zinc-500 uppercase">Total</span>
                    </div>
                </div>
                <div class="ml-6 flex-1 space-y-2">
                    <div class="flex items-center space-x-2">
                        <div class="w-2 h-2 rounded-full bg-green-500"></div>
                        <span class="text-[9px] text-zinc-300 uppercase flex-1">Discipline</span>
                        <span class="text-[9px] font-bold text-white">110 PTS</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <div class="w-2 h-2 rounded-full bg-blue-500"></div>
                        <span class="text-[9px] text-zinc-300 uppercase flex-1">Leadership</span>
                        <span class="text-[9px] font-bold text-white">80 PTS</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <div class="w-2 h-2 rounded-full bg-[#F5B544]"></div>
                        <span class="text-[9px] text-zinc-300 uppercase flex-1">Execution</span>
                        <span class="text-[9px] font-bold text-white">70 PTS</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <div class="w-2 h-2 rounded-full bg-red-500"></div>
                        <span class="text-[9px] text-zinc-300 uppercase flex-1">Teamwork</span>
                        <span class="text-[9px] font-bold text-white">40 PTS</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <div class="w-2 h-2 rounded-full bg-zinc-600"></div>
                        <span class="text-[9px] text-zinc-300 uppercase flex-1">Community</span>
                        <span class="text-[9px] font-bold text-white">32 PTS</span>
                    </div>
                </div>
            </div>
        </div>
        <!-- Recent Achievements -->
        <div class="bg-[#111111] border border-zinc-800 p-6 rounded-xl">
            <div class="flex justify-between items-center mb-6">
                <h4 class="text-[10px] font-black text-white uppercase tracking-widest">Recent Achievements</h4>
                <a class="text-[9px] text-zinc-500 uppercase hover:text-white" href="#">View All</a>
            </div>
            <div class="space-y-4">
                <div class="flex items-center space-x-3 p-2 bg-zinc-900/50 rounded-lg border border-zinc-800/30">
                    <div class="text-[#F5B544]">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2L9.5 8.5 2 9.2l5.4 5.3L6.1 22 12 18.5 17.9 22l-1.3-7.5 5.4-5.3-7.5-.7L12 2z">
                            </path>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <p class="text-[10px] font-bold text-white uppercase">Discipline Streak</p>
                        <p class="text-[8px] text-zinc-500">7 days in a row</p>
                    </div>
                    <div class="text-[10px] font-black text-[#F5B544]">+50 PTS</div>
                </div>
                <div class="flex items-center space-x-3 p-2 bg-zinc-900/50 rounded-lg border border-zinc-800/30">
                    <div class="text-[#F5B544]">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2L9.5 8.5 2 9.2l5.4 5.3L6.1 22 12 18.5 17.9 22l-1.3-7.5 5.4-5.3-7.5-.7L12 2z">
                            </path>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <p class="text-[10px] font-bold text-white uppercase">Early Bird</p>
                        <p class="text-[8px] text-zinc-500">Submitted before deadline</p>
                    </div>
                    <div class="text-[10px] font-black text-[#F5B544]">+25 PTS</div>
                </div>
                <div class="flex items-center space-x-3 p-2 bg-zinc-900/50 rounded-lg border border-zinc-800/30">
                    <div class="text-[#F5B544]">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2L9.5 8.5 2 9.2l5.4 5.3L6.1 22 12 18.5 17.9 22l-1.3-7.5 5.4-5.3-7.5-.7L12 2z">
                            </path>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <p class="text-[10px] font-bold text-white uppercase">Team Player</p>
                        <p class="text-[8px] text-zinc-500">Helped teammates complete mission</p>
                    </div>
                    <div class="text-[10px] font-black text-[#F5B544]">+40 PTS</div>
                </div>
            </div>
        </div>
    </section>
    <!-- END: Lower Row -->
    <!-- BEGIN: Hero Banner -->
    <section class="rounded-2xl overflow-hidden relative h-64 mb-10" data-purpose="hero-banner">
        <img alt="Two Roads" class="w-full h-full object-cover grayscale contrast-125 opacity-70"
            src="https://lh3.googleusercontent.com/aida-public/AB6AXuCWHLMArISB6BzH6lyUnD2n1lj2-sherhSRhCmc-KNEcCM0Emo_hIpSGOb1m_ZegxI6l7Jlf_VmkGrSoTdpEzQPwmrhGkdpz7cgxdOTp-cw8OB87VM6qWIBPXSj8_CXSugTu9DaqznP3f8NEtWu-tAcjCDSOq8yxKqmtKf5H0dIMmmeE5agEd8-ijhj8gfcAd2BimW190BYHXZ8Dav4DJxPZNrjgAIjrIlqhXzEcw1AQZAQTxo2N7FM">
        <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent"></div>
        <div class="absolute inset-0 flex flex-col items-center justify-center text-center px-4">
            <h2 class="text-4xl font-black text-white tracking-tighter mb-2 uppercase drop-shadow-lg">Two Roads. Two
                Futures.</h2>
            <p class="text-lg font-bold text-zinc-300 uppercase tracking-widest mb-6 drop-shadow-md">Which road will
                you build?</p>
            <button
                class="bg-[#F5B544] hover:bg-white text-black font-black py-3 px-8 rounded-full uppercase text-xs tracking-widest transition-all transform hover:scale-105 shadow-xl">
                Continue Experience
            </button>
        </div>
    </section>
    <!-- END: Hero Banner -->
</main>
