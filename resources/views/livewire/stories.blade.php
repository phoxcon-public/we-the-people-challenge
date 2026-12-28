<main class="pt-20">

    <!-- Section 1: Hero -->
    <section class="relative h-[870px] flex items-center overflow-hidden">
        <div class="absolute inset-0 z-0">
            <img class="w-full h-full object-cover"
                data-alt="A wide cinematic landscape shot at dawn featuring a diverse group of people standing on a grassy hilltop, looking towards a brilliant golden sunrise. The light is warm and ethereal, casting long shadows and a premium atmospheric haze. The aesthetic is high-contrast and noble, emphasizing individual sovereignty and collective purpose within a vast, inspiring environment."
                src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80" />
            <div class="absolute inset-0 bg-gradient-to-r from-black/90 via-black/60 to-black/40"></div>
        </div>
        <div class="relative z-10 px-6 lg:px-24 max-w-4xl ml-0 lg:ml-24">
            <h1
                class="font-oswald text-5xl sm:text-6xl lg:text-7xl font-bold text-white uppercase tracking-wider mb-6 opacity-0 animate-[fadeInUp_1s_ease-out_forwards]">
                Stories That Inspire Change
            </h1>
            <p
                class="font-inter text-base lg:text-lg text-white/70 max-w-2xl mb-10 leading-relaxed opacity-0 animate-[fadeInUp_1s_ease-out_forwards] delay-300">
                Every journey begins with a choice. Discover real stories of individuals and communities who embraced
                truth, growth, stewardship, and purpose to create meaningful transformation.
            </p>
            <div class="flex gap-4">
                <button
                    class="bg-brand-gold text-black px-10 py-4 font-oswald text-sm tracking-widest uppercase shadow-lg active:scale-95 transition-all hover:bg-brand-gold-light font-semibold">
                    Share Your Story
                </button>
            </div>
        </div>
        <div class="absolute bottom-10 left-1/2 -translate-x-1/2 animate-bounce">
            <svg class="w-8 h-8 text-brand-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
            </svg>
        </div>
    </section>

    <!-- Section 2: Featured Stories -->
    <section class="py-24 px-6 lg:px-8 bg-[#0A0A0A] relative">
        <div class="absolute inset-0 bg-gradient-to-b from-black/20 via-transparent to-black/20 pointer-events-none">
        </div>
        <div class="max-w-7xl mx-auto">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-16 gap-6">
                <div>
                    <span class="font-oswald text-sm text-brand-gold tracking-[0.3em] uppercase mb-4 block">Archive of
                        Excellence</span>
                    <h2
                        class="font-oswald text-3xl sm:text-4xl lg:text-5xl font-bold text-white uppercase tracking-wider">
                        Transformation Stories</h2>
                </div>
                <div class="h-px flex-grow mx-8 bg-white/10 hidden md:block"></div>
                <button
                    class="flex items-center gap-2 font-oswald text-sm text-brand-gold tracking-widest uppercase group">
                    VIEW ALL JOURNEYS
                    <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 8l4 4m0 0l-4 4m4-4H3" />
                    </svg>
                </button>
            </div>
            <!-- Bento Grid Layout -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach ($stories as $story)
                    <div class="group">
                        <div
                            class="bg-[#111111] border border-white/5 h-full overflow-hidden flex flex-col transition-all duration-500 hover:-translate-y-2 hover:border-brand-gold/30 hover:shadow-[0_0_30px_rgba(212,168,75,0.1)]">
                            <a class="h-64 overflow-hidden relative" href="{{ route('story', $story->slug) }}">
                                <img class="w-full h-full object-cover grayscale-[20%] group-hover:scale-110 transition-transform duration-700"
                                    data-alt="A portrait of a serene woman standing in a lush, golden-lit forest, symbolizing a journey from fear to freedom. The lighting is soft and cinematic, highlighting a calm, determined expression. The style is editorial and sophisticated, utilizing a rich palette of deep greens and amber tones to evoke personal growth and renewed purpose."
                                    src="{{ $story->image_url }}" />
                            </a>
                            <div class="p-6 flex flex-col flex-grow">
                                <h3 class="font-oswald text-xl font-bold text-white uppercase tracking-wider mb-4">
                                    {{ $story->title }}</h3>
                                <p class="font-inter text-sm text-white/60 mb-8 line-clamp-3 leading-relaxed">
                                    {{ $story->short_content }}
                                </p>
                                <a href="{{ route('story', $story->slug) }}"
                                    class="mt-auto flex items-center justify-between border border-brand-gold/30 px-6 py-3 font-oswald text-sm tracking-widest uppercase text-brand-gold group-hover:bg-brand-gold group-hover:text-black transition-all">
                                    Read More
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Section 3: Be Part of the Story -->
    <section class="relative py-32 overflow-hidden">
        <div class="absolute inset-0 z-0">
            <img class="w-full h-full object-cover"
                data-alt="A breathtaking view of a winding path leading toward massive, snow-capped mountain peaks at sunrise. The lighting is golden and dramatic, creating high contrast between the shadowed valley and sunlit summits. The mood is authoritative and noble, representing a global movement toward a better future for generations to come. The image feels architectural and grounded in stewardship."
                src="https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80" />
            <div class="absolute inset-0 bg-black/70 backdrop-blur-[2px]"></div>
        </div>
        <div class="relative z-10 px-6 lg:px-8 text-center max-w-4xl mx-auto">
            <span class="font-oswald text-sm text-brand-gold tracking-[0.4em] uppercase mb-6 block">The Collective
                Journey</span>
            <h2 class="font-oswald text-4xl sm:text-5xl lg:text-6xl font-bold text-white uppercase tracking-wider mb-8">
                Your Story Matters</h2>
            <p class="font-inter text-base lg:text-lg text-white/70 mb-12 max-w-3xl mx-auto leading-relaxed">
                Every action, every challenge, and every step forward contributes to a greater story. Join a global
                movement committed to truth, stewardship, service, and creating a better future for generations to come.
            </p>
            <div class="flex flex-col md:flex-row gap-6 justify-center">
                <button
                    class="bg-brand-gold text-black px-12 py-5 font-oswald text-sm tracking-widest uppercase shadow-2xl hover:bg-brand-gold-light active:scale-95 transition-all font-semibold">
                    Join The Challenge
                </button>
                <button
                    class="bg-transparent border-2 border-brand-gold text-brand-gold px-12 py-5 font-oswald text-sm tracking-widest uppercase hover:bg-brand-gold hover:text-black active:scale-95 transition-all">
                    Start Your Journey
                </button>
            </div>
        </div>
    </section>
</main>
