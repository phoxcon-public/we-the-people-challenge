<main class="ml-sidebar-width mt-20 p-container-padding min-h-screen relative overflow-hidden">
    <!-- Cinematic Background Glows -->
    <div
        class="absolute top-0 right-0 w-[800px] h-[800px] cinematic-glow -translate-y-1/2 translate-x-1/4 pointer-events-none">
    </div>
    <div
        class="absolute bottom-0 left-0 w-[600px] h-[600px] cinematic-glow translate-y-1/2 -translate-x-1/4 pointer-events-none">
    </div>
    <!-- Hero Section -->
    <section class="mb-16 relative">
        <h3 class="font-display-lg text-display-lg text-on-background mb-2">The Vanguard of Transformation</h3>
        <p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl">Recognizing the elite contributors who
            lead our collective journey toward absolute sovereignty and community resilience.</p>
    </section>
    <!-- Podium Section -->
    <section class="grid grid-cols-1 md:grid-cols-3 gap-gutter items-end mb-20">
        <!-- Rank 2 -->
        @isset($top_three[1])
            <div class="podium-2 group">
                <div
                    class="glass-card p-glass-padding rounded-xl text-center transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-full h-1 bg-secondary opacity-30"></div>
                    <div class="relative inline-block mb-6">
                        <img class="w-32 h-32 rounded-full border-4 border-white shadow-xl mx-auto object-cover"
                            data-alt="Professional woman with a confident expression, wearing high-end corporate attire. The portrait is shot in a bright, modern studio with clean lighting and a minimalist background, emphasizing leadership and competence. Cinematic photography with natural skin textures."
                            src="{{ $top_three[1]->profile_image }}" />
                        <div
                            class="absolute -bottom-2 -right-2 bg-secondary text-white w-10 h-10 rounded-full flex items-center justify-center font-bold text-xl shadow-lg border-2 border-white">
                            2</div>
                    </div>
                    <h4 class="font-headline-lg text-headline-lg text-on-background">{{ $top_three[1]->user->name }}</h4>
                    <p class="font-label-md text-label-md text-secondary uppercase tracking-widest mb-4">Steward</p>
                    <div class="bg-surface-container py-3 px-6 rounded-lg inline-block">
                        <span class="text-on-surface-variant font-medium">Builder Score:</span>
                        <span class="font-bold text-on-background ml-2">{{ $top_three[0]->total_points }}</span>
                    </div>
                </div>
            </div>
        @endisset


        @isset($top_three[0])
            <div class="podium-1 group">
                <div
                    class="glass-card p-glass-padding rounded-xl text-center border-primary/30 transition-all duration-500 hover:-translate-y-4 hover:shadow-2xl relative overflow-hidden bg-gradient-to-b from-primary/5 to-transparent">
                    <div class="absolute top-0 left-0 w-full h-2 bg-primary"></div>
                    <div class="relative inline-block mb-8 scale-110">
                        <img class="w-40 h-40 rounded-full border-4 border-primary shadow-2xl mx-auto object-cover"
                            data-alt="A distinguished man with a visionary look, dressed in a bespoke suit. The lighting is dramatic and high-contrast, casting a golden aura around the subject. The background is an elegant, high-tech workspace. Professional, high-end editorial aesthetic."
                            src="{{ $top_three[0]->profile_image }}" />
                        <div
                            class="absolute -bottom-2 -right-2 bg-primary text-white w-12 h-12 rounded-full flex items-center justify-center font-bold text-2xl shadow-lg border-4 border-white">
                            1</div>
                        <span
                            class="material-symbols-outlined absolute -top-8 left-1/2 -translate-x-1/2 text-primary text-4xl"
                            data-icon="star" style="font-variation-settings: 'FILL' 1;">star</span>
                    </div>
                    <h4 class="font-display-sm text-display-sm text-primary mb-1">{{ $top_three[0]->user->name }}</h4>
                    <p class="font-label-md text-label-md text-primary uppercase tracking-widest mb-6">Grand Champion</p>
                    <div class="bg-primary/10 py-4 px-10 rounded-lg inline-block border border-primary/20">
                        <span class="text-primary font-medium">Builder Score:</span>
                        <span class="font-bold text-on-background ml-2 text-xl">{{ $top_three[0]->total_points }}</span>
                    </div>
                </div>
            </div>
        @endisset
        @isset($top_three[2])
            <div class="podium-3 group">
                <div
                    class="glass-card p-glass-padding rounded-xl text-center transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-full h-1 bg-primary-container opacity-30"></div>
                    <div class="relative inline-block mb-6">
                        <img class="w-28 h-28 rounded-full border-4 border-white shadow-xl mx-auto object-cover"
                            data-alt="Cheerful and radiant young woman in a stylish modern outfit, laughing naturally. The environment is a bright, sun-drenched architectural space with clean lines. The photography uses soft-focus backgrounds and vibrant, warm lighting to convey positivity and community spirit."
                            src="{{ $top_three[2]->profile_image }}" />
                        <div
                            class="absolute -bottom-1 -right-1 bg-primary-container text-white w-9 h-9 rounded-full flex items-center justify-center font-bold text-lg shadow-lg border-2 border-white">
                            3</div>
                    </div>
                    <h4 class="font-headline-lg text-headline-lg text-on-background">{{ $top_three[2]->user->name }}</h4>
                    <p class="font-label-md text-label-md text-on-surface-variant uppercase tracking-widest mb-4">Pioneer
                    </p>
                    <div class="bg-surface-container py-3 px-6 rounded-lg inline-block">
                        <span class="text-on-surface-variant font-medium">Builder Score:</span>
                        <span class="font-bold text-on-background ml-2">{{ $top_three[2]->total_points }}</span>
                    </div>
                </div>
            </div>
        @endisset
    </section>
    <!-- Layout Wrapper for List and Sidebar Card -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-start">
        <!-- Global Rankings List -->
        <div class="lg:col-span-8">
            <div class="glass-card rounded-xl overflow-hidden">
                <div
                    class="px-8 py-6 border-b border-outline-variant flex justify-between items-center bg-surface-container-low/30">
                    <h5 class="font-title-lg text-title-lg text-on-background uppercase tracking-widest">Global Rankings
                    </h5>

                </div>
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-surface-container-low/50">
                            <th class="px-8 py-4 font-label-md text-label-md text-on-surface-variant uppercase">Rank
                            </th>
                            <th class="px-8 py-4 font-label-md text-label-md text-on-surface-variant uppercase">User
                            </th>
                            <th class="px-8 py-4 font-label-md text-label-md text-on-surface-variant uppercase">Builder
                                Level</th>
                            <th class="px-8 py-4 font-label-md text-label-md text-on-surface-variant uppercase">Missions
                            </th>
                            <th
                                class="px-8 py-4 font-label-md text-label-md text-on-surface-variant uppercase text-right">
                                Score</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @foreach ($all_ranks as $key => $rank)
                            <tr @class([
                                'hover:bg-surface-container-high/20 transition-colors',
                                'bg-primary' => $rank->user_id === auth()->id(),
                            ])>
                                <td class="px-8 py-6 font-bold text-on-surface-variant">{{ $key + 4 }}</td>
                                <td class="px-8 py-6">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-10 h-10 rounded-full bg-secondary-container flex items-center justify-center font-bold text-secondary">
                                            {{ substr($rank->user->name, 0, 2) }}</div>
                                        <span class="font-bold text-on-surface">{{ $rank->user->name }} @if ($rank->user_id === auth()->id())
                                                (You)
                                            @endif
                                        </span>
                                    </div>
                                </td>
                                <td class="px-8 py-6"><span
                                        class="px-3 py-1 bg-surface-container rounded-full text-xs font-bold uppercase tracking-widest text-secondary">Architect</span>
                                </td>
                                <td class="px-8 py-6 text-on-surface-variant">{{ $rank->user->missions->count() }}</td>
                                <td class="px-8 py-6 text-right font-bold text-on-background">{{ $rank->total_points }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>
        </div>
        <!-- Personal Rank Card (Sticky) -->
        <div class="lg:col-span-4 sticky top-28">
            <div class="glass-card rounded-xl p-glass-padding border-l-4 border-primary shadow-xl">
                <div class="flex justify-between items-start mb-8">
                    <div>
                        <h6 class="font-label-md text-label-md text-on-surface-variant uppercase tracking-widest mb-1">
                            Your Standing</h6>
                        <p class="font-headline-lg text-headline-lg text-on-background">Rank #{{ $user_rank->rank }}
                        </p>
                    </div>
                    <div class="w-12 h-12 bg-primary/10 rounded-full flex items-center justify-center text-primary">
                        <span class="material-symbols-outlined" data-icon="trending_up">trending_up</span>
                    </div>
                </div>
                <div class="space-y-6 mb-8">
                    <div>

                        <!-- Progress Bar Component -->
                        <div class="h-1.5 w-full bg-on-background/5 overflow-hidden">
                            <div class="h-full bg-primary" style="width: 62.4%;"></div>
                        </div>
                        <p class="text-xs text-on-surface-variant mt-2 italic">{{ $user_rank->total_points }} points.
                        </p>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-surface-container-low p-4 rounded-lg">
                            <p class="text-xs text-on-surface-variant uppercase tracking-wider mb-1">Completed</p>
                            <p class="font-bold text-on-background">{{ $completed_mission }} Missions</p>
                        </div>

                    </div>
                </div>

            </div>

        </div>
    </div>
</main>

</main>
