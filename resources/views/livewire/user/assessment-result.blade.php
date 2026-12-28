<main class="lg:ml-sidebar-width pt-32 pb-24 px-container-padding min-h-screen relative overflow-hidden">
    <section class="max-w-6xl mx-auto mb-20">
        <h2 class="font-display-sm text-display-sm mb-10 text-center lg:text-left">Core Competencies</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter">
            <!-- Category 1 -->
            <div class="glass-card p-glass-padding group hover:border-primary/40 transition-all duration-500">
                <div class="flex justify-between items-start mb-6">
                    <div class="w-12 h-12 bg-primary/5 flex items-center justify-center">
                        <span class="material-symbols-outlined text-primary" data-icon="fingerprint">fingerprint</span>
                    </div>
                    <span
                        class="font-title-lg text-title-lg text-primary">{{ $scores['Identity']['percentage'] }}%</span>
                </div>
                <h3 class="font-title-lg text-title-lg mb-2">Identity</h3>

                <div class="progress-track h-1 w-full overflow-hidden">
                    <div class="bg-primary h-full transition-all duration-1000"
                        style="width: {{ $scores['Identity']['percentage'] }}%;"></div>
                </div>
            </div>
            <!-- Category 2 -->
            <div class="glass-card p-glass-padding group hover:border-primary/40 transition-all duration-500">
                <div class="flex justify-between items-start mb-6">
                    <div class="w-12 h-12 bg-primary/5 flex items-center justify-center">
                        <span class="material-symbols-outlined text-primary"
                            data-icon="military_tech">military_tech</span>
                    </div>
                    <span
                        class="font-title-lg text-title-lg text-primary">{{ $scores['Leadership']['percentage'] }}%</span>
                </div>
                <h3 class="font-title-lg text-title-lg mb-2">Leadership</h3>
         
                <div class="progress-track h-1 w-full overflow-hidden">
                    <div class="bg-primary h-full transition-all duration-1000"
                        style="width: {{ $scores['Leadership']['percentage'] }}%;"></div>
                </div>
            </div>
            <!-- Category 3 -->
            <div class="glass-card p-glass-padding group hover:border-primary/40 transition-all duration-500">
                <div class="flex justify-between items-start mb-6">
                    <div class="w-12 h-12 bg-primary/5 flex items-center justify-center">
                        <span class="material-symbols-outlined text-primary"
                            data-icon="fitness_center">fitness_center</span>
                    </div>
                    <span
                        class="font-title-lg text-title-lg text-primary">{{ $scores['Discipline']['percentage'] }}%</span>
                </div>
                <h3 class="font-title-lg text-title-lg mb-2">Discipline</h3>

                <div class="progress-track h-1 w-full overflow-hidden">
                    <div class="bg-primary h-full transition-all duration-1000"
                        style="width: {{ $scores['Discipline']['percentage'] }}%;"></div>
                </div>
            </div>
            <!-- Category 4 -->
            <div class="glass-card p-glass-padding group hover:border-primary/40 transition-all duration-500">
                <div class="flex justify-between items-start mb-6">
                    <div class="w-12 h-12 bg-primary/5 flex items-center justify-center">
                        <span class="material-symbols-outlined text-primary"
                            data-icon="account_balance">account_balance</span>
                    </div>
                    <span
                        class="font-title-lg text-title-lg text-primary">{{ $scores['Stewardship']['percentage'] }}%</span>
                </div>
                <h3 class="font-title-lg text-title-lg mb-2">Stewardship</h3>

                <div class="progress-track h-1 w-full overflow-hidden">
                    <div class="bg-primary h-full transition-all duration-1000"
                        style="width: {{ $scores['Stewardship']['percentage'] }}%;"></div>
                </div>
            </div>
            <!-- Category 5 -->
            <div class="glass-card p-glass-padding group hover:border-primary/40 transition-all duration-500">
                <div class="flex justify-between items-start mb-6">
                    <div class="w-12 h-12 bg-primary/5 flex items-center justify-center">
                        <span class="material-symbols-outlined text-primary" data-icon="lightbulb">lightbulb</span>
                    </div>
                    <span
                        class="font-title-lg text-title-lg text-primary">{{ $scores['Innovation']['percentage'] }}%</span>
                </div>
                <h3 class="font-title-lg text-title-lg mb-2">Innovation</h3>

                <div class="progress-track h-1 w-full overflow-hidden">
                    <div class="bg-primary h-full transition-all duration-1000"
                        style="width: {{ $scores['Innovation']['percentage'] }}%;"></div>
                </div>
            </div>
            <!-- Category 6 -->
            <div class="glass-card p-glass-padding group hover:border-primary/40 transition-all duration-500">
                <div class="flex justify-between items-start mb-6">
                    <div class="w-12 h-12 bg-primary/5 flex items-center justify-center">
                        <span class="material-symbols-outlined text-primary" data-icon="group">group</span>
                    </div>
                    <span
                        class="font-title-lg text-title-lg text-primary">{{ $scores['Community']['percentage'] }}%</span>
                </div>
                <h3 class="font-title-lg text-title-lg mb-2">Community</h3>

                <div class="progress-track h-1 w-full overflow-hidden">
                    <div class="bg-primary h-full transition-all duration-1000"
                        style="width: {{ $scores['Community']['percentage'] }}%;"></div>
                </div>
            </div>
        </div>
    </section>
    <!-- Cinematic Background Effect -->
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-[600px] cinematic-glow -z-10 pointer-events-none">
    </div>
    <!-- Hero: Assessment Score & Level -->
    <section class="max-w-6xl mx-auto mb-20 grid lg:grid-cols-2 gap-12 items-center">
        <div class="flex flex-col items-center lg:items-start text-center lg:text-left">
            <span class="font-label-md text-label-md text-primary tracking-[0.2em] mb-4">BUILDER PROFILE</span>
            <h1 class="font-display-lg text-display-lg mb-6 leading-none">Architect of <br><span
                    class="italic text-primary">Sovereignty</span></h1>
            <p class="font-body-lg text-body-lg text-secondary max-w-lg mb-8">Your assessment reveals a high aptitude
                for systemic leadership and disciplined stewardship. You are currently operating at the <span
                    class="font-bold text-on-surface">Leader Level</span>.</p>
            <div class="flex gap-4">
                <button
                    class="bg-primary text-on-primary px-8 py-4 font-label-md text-label-md tracking-widest uppercase shadow-lg active:scale-95 transition-all">VIEW
                    FULL REPORT</button>
                <button
                    class="border border-outline-variant px-8 py-4 font-label-md text-label-md tracking-widest uppercase hover:bg-surface-container transition-all">SHARE
                    RESULTS</button>
            </div>
        </div>
        <div class="flex justify-center relative">
            <!-- Circular Gauge -->
            <div class="relative w-80 h-80 flex items-center justify-center">
                <svg class="w-full h-full -rotate-90">
                    <circle cx="160" cy="160" fill="transparent" r="140" stroke="rgba(0,0,0,0.05)"
                        stroke-width="12"></circle>
                    <circle cx="160" cy="160" fill="transparent" r="140" stroke="url(#gradient)"
                        stroke-dasharray="880" stroke-dashoffset="237" stroke-linecap="butt" stroke-width="12"></circle>
                    <defs>
                        <linearGradient id="gradient" x1="0%" x2="100%" y1="0%" y2="0%">
                            <stop offset="0%" stop-color="#735c00"></stop>
                            <stop offset="100%" stop-color="#d4af37"></stop>
                        </linearGradient>
                    </defs>
                </svg>
                <div class="absolute inset-0 flex flex-col items-center justify-center text-center">
                    <span class="font-label-md text-label-md text-secondary tracking-widest">BUILDER SCORE</span>
                    <span
                        class="font-display-lg text-display-lg text-primary leading-none">{{ Number::format(collect($scores)->avg('percentage'), 2) }}</span>
                    <span class="font-label-md text-label-md text-secondary mt-1">OF
                        {{ collect($scores)->count() * 100 }}</span>
                </div>
                <!-- Badge Overlay -->
                <div class="absolute -bottom-4 -right-4 glass-card p-4 rounded-full shadow-lg border-primary/20 animate-pulse"
                    style="opacity: 1; transform: translateY(0px); transition: 0.6s cubic-bezier(0.16, 1, 0.3, 1);">
                    <span class="material-symbols-outlined text-primary text-4xl"
                        style="font-variation-settings: 'FILL' 1;">military_tech</span>
                </div>
            </div>
        </div>
    </section>
    <!-- Grid: Mastery Categories -->

    <!-- Transformation Path & Mentors (Asymmetric Bento) -->
    <section class="max-w-6xl mx-auto">
        <h2 class="font-display-sm text-display-sm mb-10 text-center lg:text-left">The Path to Mastery</h2>
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter">
            <!-- Training Path -->
            <div class="lg:col-span-7 glass-card overflow-hidden"
                style="opacity: 1; transform: translateY(0px); transition: 0.6s cubic-bezier(0.16, 1, 0.3, 1);">
                <div class="p-glass-padding border-b border-glass-stroke flex justify-between items-center">
                    <div>
                        <h3 class="font-title-lg text-title-lg">Transformation Path</h3>
                        <p class="font-body-md text-secondary">Recommended modules based on your profile.</p>
                    </div>
                    <span class="material-symbols-outlined text-primary">trending_up</span>
                </div>
                <div class="divide-y divide-glass-stroke">
                    <div class="p-6 flex items-center gap-6 hover:bg-surface-container transition-colors group">
                        <div class="w-16 h-16 flex-shrink-0 relative">
                            <img alt="" class="w-full h-full object-cover"
                                data-alt="A macro photograph of an expensive fountain pen resting on a handwritten leather-bound journal. The scene is shot with a shallow depth of field, highlighting the golden nib and the elegant texture of the paper. Warm, atmospheric lighting creates an aura of intellectual pursuit and classic heritage, fitting the noble brand identity."
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuBK4QeN7ABQvciFOFStwP6Ew42KJFKbybq-mXhEIuuBHCPKq61cv8TWwY_aR7IGXHDxLTMOirrzuX__vJJmU6MgZ4vLi09S36ILK_gyknDYcuTk2Xv2L1u61-MNZ5fMgMofd0sdBohnls5DDhCjL5AMSRUV-EP9W_WtiIVIzl41MgbCIUM2jNmNnPmd7Al_ip4TsFlrDlG1FuFnhwuKW3ihNS6XHaPb53pSfx1OCDTQ62DfGCEPvqVZQ5LaiMZyJMGybgGQDq1aifY">
                        </div>
                        <div class="flex-1">
                            <span class="font-label-md text-label-md text-primary mb-1 block">FOUNDATION</span>
                            <h4 class="font-body-lg font-bold">The Sovereignty Protocol</h4>
                            <p class="text-secondary text-sm">3 week immersion into Identity &amp; Discipline</p>
                        </div>
                        <button
                            class="bg-primary-container text-on-primary-container p-3 active:scale-95 transition-all">
                            <span class="material-symbols-outlined">arrow_forward</span>
                        </button>
                    </div>
                    <div class="p-6 flex items-center gap-6 hover:bg-surface-container transition-colors group">
                        <div class="w-16 h-16 flex-shrink-0 relative">
                            <img alt="" class="w-full h-full object-cover"
                                data-alt="An expansive view of a modern glass-walled boardroom overlooking a sprawling metropolis at twilight. The interior is minimal and high-contrast, featuring deep shadows and crisp lines. Cinematic cool-blue lighting contrasts with the warm golden glows of city lights, representing sophisticated systemic leadership and professional excellence."
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuC0NidmxcRai4FHHK__bZFFnIleIXYb7Rw5YIWL8icILsHQ-sflF27GHCCoyx2aKa2O7A8u4AgkjNI7vLgf-GrIAlh4AIh1d8Vs6vIxT9FZ871FaCb4jydYj1N-FgTHQjLxfipBNuU4LW0l18-v8L51jkEnDcPwZiehRc2531NVNG3CYTTIxJtQOE78q1xHuUvkPXywolAFlqGbQo5cfjpDOYmnGCKda5oLekMpRv-Ky2XvXJlo0smrpp514O26ZVrSGUSNepKKVZM">
                        </div>
                        <div class="flex-1">
                            <span
                                class="font-label-md text-label-md text-on-tertiary-container mb-1 block">LEADERSHIP</span>
                            <h4 class="font-body-lg font-bold">Architectural Governance</h4>
                            <p class="text-secondary text-sm">Advanced systems for Stewardship &amp; Innovation</p>
                        </div>
                        <button class="bg-surface-container-highest p-3 active:scale-95 transition-all">
                            <span class="material-symbols-outlined">arrow_forward</span>
                        </button>
                    </div>
                </div>
            </div>
            <!-- Mentor Match -->
            <div class="lg:col-span-5 glass-card flex flex-col"
                style="opacity: 1; transform: translateY(0px); transition: 0.6s cubic-bezier(0.16, 1, 0.3, 1);">
                <div class="p-glass-padding border-b border-glass-stroke">
                    <h3 class="font-title-lg text-title-lg">Mentor Matches</h3>
                    <p class="font-body-md text-secondary">Leaders matched to your current score gap.</p>
                </div>
                <div class="p-6 flex-1 flex flex-col justify-center space-y-6">
                    <div
                        class="flex items-center gap-4 p-4 border border-outline-variant hover:border-primary/50 transition-all cursor-pointer">
                        <div class="w-14 h-14 rounded-full overflow-hidden bg-surface-variant">
                            <img alt="" class="w-full h-full object-cover"
                                data-alt="A portrait of a distinguished older man with a grey beard and sharp, intelligent eyes. He is wearing a tailored charcoal suit and standing against a dark, minimalist architectural background. The lighting is dramatic and directional, creating deep shadows and highlighting his authoritative yet noble character, consistent with a high-end cinematic aesthetic."
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuDpUQcdmLWErb48QjVUSUZI25m5-XR4h95hPjxT4phczQkjM4dYE6QnUxheBqaUHqEzwUv79NCeinVfKl8HN11yQbwm7URaC_TBj_wJn6lnuLlIvf5WDf7LPZmusQwhc9MDZL4jHg2LK6PSsIXFoiXYjOemvpO_KxjToGoUjYzkb-2r086mRlketZrCvM5m8EZGYtHjjkFNOsGOQ5lVC8d0bEYgXKnGtkW_MXWZyyFEN5r3TVSxeQK9vRBvhyztyfSc5aj1GQq39fk">
                        </div>
                        <div>
                            <div class="font-bold">Julian Sterling</div>
                            <div class="text-xs text-secondary tracking-widest uppercase">System Stewardship Expert
                            </div>
                            <div class="flex gap-1 mt-1">
                                <span class="material-symbols-outlined text-[16px] text-tertiary-container"
                                    style="font-variation-settings: 'FILL' 1;">star</span>
                                <span class="material-symbols-outlined text-[16px] text-tertiary-container"
                                    style="font-variation-settings: 'FILL' 1;">star</span>
                                <span class="material-symbols-outlined text-[16px] text-tertiary-container"
                                    style="font-variation-settings: 'FILL' 1;">star</span>
                                <span class="material-symbols-outlined text-[16px] text-tertiary-container"
                                    style="font-variation-settings: 'FILL' 1;">star</span>
                                <span class="material-symbols-outlined text-[16px] text-tertiary-container"
                                    style="font-variation-settings: 'FILL' 1;">star</span>
                            </div>
                        </div>
                    </div>
                    <div
                        class="flex items-center gap-4 p-4 border border-outline-variant hover:border-primary/50 transition-all cursor-pointer">
                        <div class="w-14 h-14 rounded-full overflow-hidden bg-surface-variant">
                            <img alt="" class="w-full h-full object-cover"
                                data-alt="A professional portrait of a poised woman in a dark emerald blazer, conveying a sense of calm authority and deep community leadership. She is positioned in a sun-drenched, modern library setting with soft, high-key lighting. The overall mood is sophisticated and inspiring, utilizing a palette of rich greens and warm ivory to emphasize wisdom and collective purpose."
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuB-pnvBgP5GlInizYzlRMDIaK7cZeLpjMhV2AYAMpdv4884DdBrexh6udqz275d84TD8A-TBO73RfW6MMpywqhPoYKjg7XSb8wCw9XhmkcS9DOukvOqvgo6i4wyDyuLhXj4HQNAKgEcW01nXEBrfVZASfw5suZN9QEX9arkNVC72hsT7gwriOyM-V2XljZh7DI1Zz1XazmpJ4OmmwhOY50bMJstMDhOWqqDWY1mOptcBhZMgX3JJGEZs6pQsvYjFnIm7mtJ-gfaVM0">
                        </div>
                        <div>
                            <div class="font-bold">Elena Vance</div>
                            <div class="text-xs text-secondary tracking-widest uppercase">Identity &amp; Heritage
                                Architect</div>
                            <div class="flex gap-1 mt-1">
                                <span class="material-symbols-outlined text-[16px] text-tertiary-container"
                                    style="font-variation-settings: 'FILL' 1;">star</span>
                                <span class="material-symbols-outlined text-[16px] text-tertiary-container"
                                    style="font-variation-settings: 'FILL' 1;">star</span>
                                <span class="material-symbols-outlined text-[16px] text-tertiary-container"
                                    style="font-variation-settings: 'FILL' 1;">star</span>
                                <span class="material-symbols-outlined text-[16px] text-tertiary-container"
                                    style="font-variation-settings: 'FILL' 1;">star</span>
                                <span class="material-symbols-outlined text-[16px] text-secondary">star</span>
                            </div>
                        </div>
                    </div>
                    <button
                        class="w-full py-3 border-2 border-primary text-primary font-label-md text-label-md tracking-widest uppercase hover:bg-primary hover:text-on-primary transition-all">SCHEDULE
                        MATCHING SESSION</button>
                </div>
            </div>
        </div>
    </section>
</main>
