<main class="pt-20">
    <!-- Story Hero Section -->
    <section class="relative h-[921px] min-h-[700px] flex items-center overflow-hidden">
        <div class="absolute inset-0 z-0">
            <img class="w-full h-full object-cover"
                data-alt="A cinematic, low-angle shot of a lone traveler standing on a sharp mountain ridge at dawn. The sky is a gradient of deep indigo and soft amber, with the first light of the sun hitting the rugged limestone peaks. The atmosphere is majestic and inspiring, utilizing a palette of sovereign gold and deep slate. The composition emphasizes the vastness of the landscape and the strength of individual sovereignty."
                src="{{ $story->image_url }}" />
            <div class="absolute inset-0 bg-gradient-to-t from-background via-background/40 to-transparent"></div>
        </div>
        <div class="relative z-10 px-container-padding w-full max-w-7xl mx-auto">
            <div class="max-w-3xl">
                {{-- <span
                    class="inline-block px-4 py-1 mb-6 bg-primary/10 border border-primary/20 text-primary font-label-md text-label-md tracking-[0.2em]">PERSONAL
                    GROWTH</span> --}}
                <h1 class="font-display-lg text-4xl mb-6 leading-tight text-on-surface">
                    {{ $story->title }}</h1>


            </div>
        </div>
    </section>
    <!-- Story Content -->
    <section class="cinematic-gradient py-24 relative overflow-hidden">
        <div class="max-w-3xl mx-auto px-6 lg:px-0">
            {!! $story->content !!}
        </div>
    </section>

</main>
