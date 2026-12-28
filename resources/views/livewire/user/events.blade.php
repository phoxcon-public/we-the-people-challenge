<main class="ml-[280px] pt-20 p-container-padding flex gap-gutter">
    <style>
        .calendar-dot {
            width: 4px;
            height: 4px;
            border-radius: 50%;
            background-color: #735c00;
            margin: 2px auto 0;
        }

        .hero-gradient {
            background: linear-gradient(to right, rgba(0, 0, 0, 0.8) 0%, rgba(0, 0, 0, 0.2) 60%, transparent 100%);
        }

        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: #e1e3e2;
            border-radius: 10px;
        }
    </style>

    <!-- Left Content (Hero & Grid) -->
    <div class="flex-1 space-y-12">
        <!-- Page Title -->
        <section>
            <h2 class="font-display-lg text-display-lg text-primary tracking-tight">Gatherings of the People</h2>
            <p class="text-on-surface-variant font-body-lg mt-2 max-w-2xl">Connect with the global movement in person and
                digitally. Our gatherings are designed to forge sovereignty through collective action.</p>
        </section>
        <!-- Hero Section -->
        @if ($upcomingEvent)
            <section class="relative h-[480px] w-full rounded-full overflow-hidden shadow-2xl group">
                <div class="absolute inset-0 bg-cover bg-center transition-transform duration-700 group-hover:scale-105"
                    data-alt="A grand, cinematic view of a modern summit hall in Zurich with floor-to-ceiling glass windows overlooking the Alps. Elegant, high-end minimalist furniture is arranged for a high-stakes meeting. The lighting is a dramatic golden hour glow, casting long shadows and highlighting the premium textures of stone and wood. The atmosphere is authoritative, elite, and internationally significant."
                    style="background-image: url('{{ $upcomingEvent->image_url }}')">
                </div>
                <div class="absolute inset-0 hero-gradient"></div>
                <div class="absolute inset-0 p-16 flex flex-col justify-end text-white max-w-3xl">
                    <div class="flex items-center gap-3 mb-4">
                        <span
                            class="bg-primary text-white px-4 py-1 text-label-md rounded-full tracking-widest">FEATURED
                            SUMMIT</span>

                    </div>
                    <h3 class="font-display-sm text-[56px] leading-tight mb-4">{{ $upcomingEvent->title }}</h3>
                    <div class="flex gap-8 mb-8">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary-fixed">calendar_today</span>
                            <span class="font-body-md">{{ $upcomingEvent->date->format('d M Y') }}
                                {{ $upcomingEvent->time }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary-fixed">location_on</span>
                            <span class="font-body-md">{{ $upcomingEvent->location }}</span>
                        </div>
                    </div>
                    <div>
                        <button wire:click="register({{ $upcomingEvent->id }})"
                            class="bg-primary-container text-on-primary-container font-label-md px-10 py-4 rounded-full tracking-[0.2em] hover:shadow-2xl active:scale-95 transition-all uppercase">
                            Register Now
                        </button>
                    </div>
                </div>
            </section>
        @else
            <section class="relative h-[480px] w-full rounded-full overflow-hidden shadow-2xl group">
                <div class="absolute inset-0 bg-cover bg-center transition-transform duration-700 group-hover:scale-105"
                    data-alt="A grand, cinematic view of a modern summit hall in Zurich with floor-to-ceiling glass windows overlooking the Alps. Elegant, high-end minimalist furniture is arranged for a high-stakes meeting. The lighting is a dramatic golden hour glow, casting long shadows and highlighting the premium textures of stone and wood. The atmosphere is authoritative, elite, and internationally significant."
                    style="background-image: url('{{ asset('images/framework.png') }}')">
                </div>
                <div class="absolute inset-0 hero-gradient"></div>
                <div class="absolute inset-0 p-16 flex flex-col justify-end text-white max-w-3xl">
                    <div class="flex items-center gap-3 mb-4">
                        <span
                            class="bg-primary text-white px-4 py-1 text-label-md rounded-full tracking-widest">FEATURED
                            SUMMIT</span>

                    </div>
                    <h3 class="font-display-sm text-[56px] leading-tight mb-4">No Upcoming Event</h3>
                    <div class="flex gap-8 mb-8">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary-fixed">calendar_today</span>
                            <span class="font-body-md">Check back soon for our next gathering.</span>
                        </div>
                        {{-- <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary-fixed">location_on</span>
                            <span class="font-body-md">{{ $upcomingEvent->location }}</span>
                        </div> --}}
                    </div>
                    {{-- <div>
                        <button wire:click="register({{ $upcomingEvent->id }})"
                            class="bg-primary-container text-on-primary-container font-label-md px-10 py-4 rounded-full tracking-[0.2em] hover:shadow-2xl active:scale-95 transition-all uppercase">
                            Register Now
                        </button>
                    </div> --}}
                </div>
            </section>
        @endif
        <!-- Upcoming Events Grid -->
        <section class="space-y-6">
            <div class="flex justify-between items-end">
                <h4 class="font-headline-lg text-headline-lg text-on-surface">Upcoming Gatherings</h4>
                <button wire:click="loadMore"
                    class="text-primary font-label-md flex items-center gap-2 hover:gap-3 transition-all">
                    VIEW MORE <span class="material-symbols-outlined">arrow_forward</span>
                </button>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter">
                @foreach ($allEvents as $event)
                    <div
                        class="glass-card rounded-xl overflow-hidden group hover:shadow-xl transition-all duration-300">
                        <div class="h-48 relative overflow-hidden">
                            <img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                                data-alt="A sophisticated indoor training space with minimalist aesthetic. A master instructor is demonstrating a disciplined movement to a focused group. The lighting is dramatic and cinematic, high-contrast black and white with subtle gold accents in the decor. The atmosphere is one of intense focus, excellence, and elite physical discipline."
                                src="{{ $event->image_url }}" />

                        </div>
                        <div class="p-6 space-y-4">
                            <div>
                                <p class="text-primary font-label-md mb-1">{{ $event->date->format('d M Y') }} •
                                    {{ $event->time }}</p>
                                <h5 class="font-title-lg text-on-surface">{{ $event->title }}</h5>
                            </div>
                            <p class="text-on-surface-variant font-body-md line-clamp-2">{{ $event->description }}</p>
                            <div class="flex items-center gap-2 text-on-surface-variant text-[14px]">
                                <span class="material-symbols-outlined text-[18px]">location_on</span>
                                <span>{{ $event->location }}</span>
                            </div>
                            <button wire:click="register({{ $event->id }})"
                                class="bg-primary-container text-on-primary-container font-label-md px-10 py-4 rounded-full tracking-[0.2em] hover:shadow-2xl active:scale-95 transition-all uppercase">
                                Register Now
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    </div>
    <!-- Right Sidebar (Calendar & Schedule) -->
    <aside class="w-[360px] space-y-gutter">
        <!-- Calendar Card -->
        <section class="glass-card rounded-xl p-8 sticky top-28">

            <!-- Your Schedule -->
            <div class="mt-12 space-y-6">
                <h6 class="font-title-lg text-on-surface border-b border-outline-variant pb-2">Your Schedule</h6>
                <div class="space-y-4">
                    @foreach ($scheduled as $event)
                        <div class="flex gap-4 group cursor-pointer">
                            <div class="w-1 bg-tertiary h-12 rounded-full"></div>
                            <div>
                                <p class="text-[12px] font-bold text-tertiary">{{ $event->event->date->format('M d') }}
                                    • {{ $event->event->time }}</p>
                                <p class="font-body-md text-on-surface group-hover:text-primary transition-colors">
                                    {{ $event->event->title }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

            </div>
        </section>
    </aside>
</main>
@script
    <script>
        // Simple micro-interaction for hover effects on calendar dots
        const calendarDots = document.querySelectorAll('.calendar-dot');
        calendarDots.forEach(dot => {
            dot.addEventListener('mouseenter', () => {
                dot.style.transform = 'scale(1.2)';
            });
            dot.addEventListener('mouseleave', () => {
                dot.style.transform = 'scale(1)';
            });
        });
    </script>
@endscript
