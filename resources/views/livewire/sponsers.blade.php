
<main>
    <!-- Hero Section -->
    <section class="relative h-[716px] flex items-center justify-center overflow-hidden">
        <div class="absolute inset-0 z-0">
            <img class="w-full h-full object-cover brightness-50"
                data-alt="A high-contrast cinematic wide shot of diverse global leaders shaking hands in a bright glass-walled boardroom overlooking a modern city. The lighting is dramatic with warm light-leaks, creating a noble and professional atmosphere. Golden accents reflect off architectural surfaces, evoking a sense of sovereignty and collective purpose."
                src="https://images.unsplash.com/photo-1556761175-5973dc0f32e7?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80" />
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent"></div>
        </div>
        <div class="relative z-10 text-center max-w-4xl px-6">
            <h1
                class="font-oswald text-5xl sm:text-6xl lg:text-7xl font-bold text-white uppercase tracking-wider mb-6 opacity-0 animate-[fadeInUp_1s_ease-out_forwards]">
                Our Sponsors &amp; Partners</h1>
            <p
                class="font-inter text-base lg:text-lg text-white/80 mb-10 leading-relaxed max-w-2xl mx-auto opacity-0 animate-[fadeInUp_1s_ease-out_0.3s_forwards]">
                Together, we are creating meaningful change. Our sponsors and partners play a vital role in supporting
                transformation, stewardship, education, community initiatives, and positive impact around the world.
            </p>
            <button
                class="bg-brand-gold text-black font-oswald text-sm px-10 py-4 rounded uppercase tracking-[0.2em] shadow-xl hover:bg-brand-gold-light transition-all active:scale-95 font-semibold">
                Become A Sponsor
            </button>
        </div>
    </section>
    <!-- Our Partners Section -->
    <section class="py-24 px-6 lg:px-8 bg-[#0A0A0A] relative">
        <div class="absolute inset-0 bg-gradient-to-b from-black/20 via-transparent to-black/20 pointer-events-none">
        </div>
        <div class="max-w-7xl mx-auto">
            <div class="mb-16 text-center">
                <h2
                    class="font-oswald text-3xl sm:text-4xl lg:text-5xl font-bold text-white uppercase tracking-wider mb-4 opacity-0 animate-[fadeIn_1s_ease-out_forwards]">
                    Supporting The Mission</h2>
                <div class="w-24 h-1 bg-brand-gold mx-auto opacity-0 animate-[fadeIn_1s_ease-out_0.3s_forwards]"></div>
            </div>

            @foreach ($sponsorList as $sponsorData)
                <div class="mb-20">
                    <div class="flex items-center mb-10">
                        <svg class="w-8 h-8 text-brand-gold mr-3" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <h3
                            class="font-oswald text-xl font-bold text-brand-gold uppercase tracking-widest opacity-0 animate-[fadeIn_1s_ease-out_forwards]">
                            {{ $sponsorData['title'] }}
                        </h3>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @foreach ($sponsorData['data'] as $sponsor)
                            <div
                                class="bg-[#111111] border border-white/5 p-6 group hover:border-brand-gold/30 transition-all duration-500 hover:-translate-y-2 hover:shadow-[0_0_30px_rgba(212,168,75,0.1)]">
                                <div
                                    class="w-16 h-16 bg-[#1a1a1a] flex items-center justify-center mb-6 border border-white/10 group-hover:bg-brand-gold/10 group-hover:border-brand-gold/30 transition-colors">
                                    <img src="{{ $sponsor->logo_url }}" alt="{{ $sponsor->name }}"
                                        class="w-12 h-12 object-contain">
                                </div>
                                <h4 class="font-oswald text-lg font-bold text-white uppercase tracking-wider mb-3">
                                    {{ $sponsor->name }}</h4>
                                <p class="font-inter text-sm text-white/60 leading-relaxed">{{ $sponsor->description }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach


        </div>
    </section>
    <!-- Partner With Us Section -->
    <section class="relative py-32 px-6 lg:px-8 text-white overflow-hidden">
        <div class="absolute inset-0 z-0">
            <img class="w-full h-full object-cover brightness-[0.25]"
                data-alt="A collaborative workshop scene where a diverse group of professional community leaders are gathered around a table with architectural plans and digital tablets. The room is filled with soft natural light and the mood is inspiring, focused, and purposeful. The aesthetic is high-end and modern, featuring the brand's primary gold and white color palette with cinematic depth of field."
                src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80" />
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/50 to-transparent"></div>
        </div>
        <div class="relative z-10 max-w-4xl mx-auto text-center">
            <h2 class="font-oswald text-4xl sm:text-5xl lg:text-6xl font-bold text-white uppercase tracking-wider mb-6">
                Become Part Of The Movement</h2>
            <p class="font-inter text-base lg:text-lg text-white/70 mb-12 max-w-2xl mx-auto leading-relaxed">
                We welcome organizations, businesses, nonprofits, and community leaders who share our vision of creating
                positive change. Together, we can empower people, strengthen communities, and build a better future.
            </p>
            <div class="flex flex-col md:flex-row gap-6 justify-center items-center">
                <a href="{{ route('contact') }}" wire:navigate
                    class="w-full md:w-auto bg-brand-gold text-black font-oswald text-sm px-10 py-4 rounded uppercase tracking-widest active:scale-95 transition-all shadow-xl hover:bg-brand-gold-light font-semibold">
                    Become A Sponsor
                </a>

            </div>
        </div>
    </section>
</main>
