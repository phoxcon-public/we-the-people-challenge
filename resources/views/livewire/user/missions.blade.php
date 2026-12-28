<main class="ml-[280px] pt-16 min-h-screen relative overflow-hidden">
    <!-- Background Atmospheric Element -->
    <div class="fixed top-0 right-0 w-full h-full pointer-events-none z-0 cinematic-glow opacity-50"></div>
    <div class="flex gap-gutter p-container-padding relative z-10">
        <!-- Left Canvas (Missions) -->
        <div class="flex-1 space-y-12">
            <!-- Hero Section: Mission of the Week -->
            @if ($upcoming_mission)
                <section class="relative group cursor-pointer overflow-hidden rounded-xl h-[440px]">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/40 to-transparent z-10"></div>
                    <img alt="Mission of the Week"
                        class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                        data-alt="A cinematic, wide-angle shot of a group of diverse community leaders planting a sustainable urban garden together. The scene is bathed in the warm, golden light of a late afternoon sun, creating long, dramatic shadows and a hopeful atmosphere. The style is professional and high-contrast, with deep blacks in the soil and vibrant Sovereign Gold light-leaks at the edges of the frame, reflecting a noble and mission-driven visual language."
                        src="{{ $upcoming_mission->image_url }}" />
                    <div class="absolute bottom-0 left-0 p-10 z-20 w-full flex justify-between items-end">
                        <div class="max-w-2xl">

                            <h2 class="font-display-sm text-display-sm text-white mb-4">{{ $upcoming_mission->title }}
                            </h2>
                            <p class="font-body-lg text-white/80 max-w-lg mb-6">{{ $upcoming_mission->description }}</p>
                            <div class="flex gap-6 items-center">
                                <button wire:click="startMission({{ $upcoming_mission->id }})"
                                    class="bg-primary text-on-primary px-8 py-4 font-label-md uppercase tracking-widest font-bold transition-all active:scale-95 shadow-lg">Start
                                    Mission</button>
                                <div class="flex items-center gap-2 text-white/90">
                                    <span class="material-symbols-outlined text-primary" data-icon="token">token</span>
                                    <span class="font-title-lg font-bold">+{{ $upcoming_mission->points }} Points</span>
                                </div>
                            </div>
                        </div>

                    </div>
                </section>
            @else
                <section class="relative group cursor-pointer overflow-hidden rounded-xl h-[440px]">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/40 to-transparent z-10"></div>
                    <img alt="Mission of the Week"
                        class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                        data-alt="A cinematic, wide-angle shot of a group of diverse community leaders planting a sustainable urban garden together. The scene is bathed in the warm, golden light of a late afternoon sun, creating long, dramatic shadows and a hopeful atmosphere. The style is professional and high-contrast, with deep blacks in the soil and vibrant Sovereign Gold light-leaks at the edges of the frame, reflecting a noble and mission-driven visual language."
                        src="{{ asset('images/framework.png') }}" />
                    <div class="absolute bottom-0 left-0 p-10 z-20 w-full flex justify-between items-end">
                        <div class="max-w-2xl">

                            <h2 class="font-display-sm text-display-sm text-white mb-4">No Upcoming Mission
                            </h2>
                            <p class="font-body-lg text-white/80 max-w-lg mb-6">Check back soon for our next mission.
                            </p>

                        </div>

                    </div>
                </section>
            @endif

            <section class="mission-grid">
                @foreach ($all_missions as $mission)
                    <!-- Card 1 -->
                    <div
                        class="glass-card group hover:bg-surface-container-low transition-all duration-300 p-6 flex flex-col h-full relative overflow-hidden">
                        <div
                            class="absolute top-0 right-0 w-24 h-24 bg-primary/5 rounded-bl-full -mr-12 -mt-12 group-hover:scale-150 transition-transform duration-500">
                        </div>
                        <div class="flex justify-between items-start mb-6 relative z-10">
                            <div class="p-3 bg-primary/10 text-primary">
                                <span class="material-symbols-outlined" data-icon="shield">shield</span>
                            </div>

                        </div>
                        <h4 class="font-title-lg text-title-lg mb-2 group-hover:text-primary transition-colors">
                            {{ $mission->title }}</h4>
                        <p class="text-secondary font-body-md mb-8 flex-1">{{ $mission->description }}</p>
                        <div class="pt-6 border-t border-glass-stroke flex justify-between items-center">
                            <div class="flex items-center gap-3">

                                <div class="flex items-center text-tertiary gap-1">
                                    <span class="material-symbols-outlined text-[18px]"
                                        data-icon="monetization_on">stars</span>
                                    <span class="font-label-md">+{{ $mission->points }}</span>
                                </div>
                            </div>
                            <button wire:click="startMission({{ $upcoming_mission->id }})"
                                class="bg-primary text-on-primary px-4 py-2 rounded-lg text-sm font-medium opacity-25 group-hover:opacity-100 transition-opacity translate-x-4 group-hover:translate-x-0 duration-300">Start
                                Mission</button>
                        </div>
                    </div>
                @endforeach
            </section>
        </div>
        <!-- Right Sidebar (Active Missions) -->
        <aside class="w-[360px] space-y-gutter">
            <div class="glass-card p-glass-padding">
                <div class="flex justify-between items-center mb-8">
                    <h5 class="font-title-lg text-title-lg text-on-surface">Active Missions</h5>
                    <span
                        class="bg-tertiary/10 text-tertiary px-2 py-1 text-[10px] font-bold uppercase tracking-widest">{{ $myMissions->count() }}
                        Ongoing</span>
                </div>
                <div class="space-y-10">
                    <!-- Mission Progress 1 -->
                    @foreach ($myMissions as $my_mission)
                        <div class="space-y-4">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h6 class="font-label-md text-on-surface font-bold">
                                        {{ $my_mission->mission->title }}</h6>
                                    <p class="text-[12px] text-on-surface-variant">
                                        {{ $my_mission->mission->description }}</p>
                                </div>
                                <span
                                    class="text-{{ $my_mission->status->color() }} font-bold text-[14px]">{{ $my_mission->status->label() }}</span>
                            </div>
                            @if ($my_mission->status === \App\Enums\MissionStatus::Started)
                                <div
                                    class="flex justify-between items-center text-[11px] text-on-surface-variant uppercase tracking-widest">
                                    <button
                                        wire:click="updateMission({{ $my_mission->id }}, '{{ \App\Enums\MissionStatus::Cancelled }}')"
                                        class="text-red-500 font-bold text-[12px] border border-red-500 px-2 py-1 rounded">Leave</button>
                                    <button
                                        wire:click="updateMission({{ $my_mission->id }}, '{{ \App\Enums\MissionStatus::Completed }}')"
                                        class="text-green-500 border border-green-500 px-2 py-1 rounded font-bold text-[12px] ">
                                        Completed
                                    </button>
                                </div>
                            @endif
                        </div>
                    @endforeach

                </div>

            </div>
            <!-- Reward Status Card -->
            <div class="glass-card p-glass-padding bg-inverse-surface text-inverse-on-surface overflow-hidden relative">
                <div class="absolute -right-8 -bottom-8 w-32 h-32 bg-primary/10 blur-3xl rounded-full"></div>
                <div class="relative z-10">
                    <div class="flex items-center gap-3 mb-6">
                        <span class="material-symbols-outlined text-primary text-[32px]" data-icon="military_tech"
                            data-weight="fill" style="font-variation-settings: 'FILL' 1;">military_tech</span>
                        <h5 class="font-title-lg text-title-lg">Sovereign Standing</h5>
                    </div>
                    <div class="flex items-baseline gap-2 mb-2">
                        <span class="text-[48px] font-display-lg leading-none">{{ $this->points }}</span>
                        <span class="text-primary font-bold font-label-md">PTS</span>
                    </div>
                    <div class="flex gap-4">
                        <div class="flex-1 p-3 bg-white/5 text-center">
                            <p class="text-[10px] text-white/40 uppercase tracking-widest mb-1">Rank</p>
                            <p class="text-[18px] font-bold">#{{ $rank }}</p>
                        </div>
                        <div class="flex-1 p-3 bg-white/5 text-center">
                            <p class="text-[10px] text-white/40 uppercase tracking-widest mb-1">Badges</p>
                            <p class="text-[18px] font-bold">12</p>
                        </div>
                    </div>
                </div>
            </div>
        </aside>
    </div>
</main>
@script
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Simple parallax effect for hero
            const hero = document.querySelector('section.group');
            hero.addEventListener('mousemove', (e) => {
                const {
                    clientX,
                    clientY
                } = e;
                const {
                    left,
                    top,
                    width,
                    height
                } = hero.getBoundingClientRect();
                const x = (clientX - left) / width - 0.5;
                const y = (clientY - top) / height - 0.5;

                const img = hero.querySelector('img');
                img.style.transform = `scale(1.1) translate(${x * 20}px, ${y * 20}px)`;
            });

            hero.addEventListener('mouseleave', () => {
                const img = hero.querySelector('img');
                img.style.transform = `scale(1) translate(0px, 0px)`;
            });

            // Smooth fade-in for cards
            const observerOptions = {
                threshold: 0.1
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry, index) => {
                    if (entry.isIntersecting) {
                        setTimeout(() => {
                            entry.target.classList.add('opacity-100', 'translate-y-0');
                            entry.target.classList.remove('opacity-0', 'translate-y-8');
                        }, index * 100);
                    }
                });
            }, observerOptions);

            document.querySelectorAll('.mission-grid > div').forEach(card => {
                card.classList.add('opacity-0', 'translate-y-8', 'transition-all', 'duration-700');
                observer.observe(card);
            });
        });
    </script>
@endscript
