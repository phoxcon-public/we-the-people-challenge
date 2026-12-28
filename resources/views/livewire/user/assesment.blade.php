<main class="flex-grow lg:ml-sidebar-width pt-20 pb-12 flex flex-col relative overflow-hidden">
    <!-- Cinematic Background Effect -->
    <div class="absolute inset-0 cinematic-glow pointer-events-none"></div>
    <!-- Progress Header -->
    <div class="w-full max-w-4xl mx-auto px-container-padding mt-12 mb-16 relative z-10">
        <div class="flex justify-between items-end mb-4">
            <div>
                <span class="font-label-md text-label-md text-primary tracking-widest uppercase block mb-1">Current
                    Pillar</span>
                <h2 class="font-headline-lg text-headline-lg text-on-surface">Category : {{ $category }}</h2>
            </div>
            <div class="text-right">
                <span class="font-label-md text-label-md text-secondary">{{ $question_number }} /
                    {{ $all_assessments->count() }} QUESTIONS</span>
            </div>
        </div>
        <div class="h-1 w-full bg-surface-container-highest">
            <div class="h-full bg-primary progress-fill"
                style="width: {{ ($question_number / $all_assessments->count()) * 100 }}%;"></div>
        </div>
    </div>
    <!-- Question Canvas -->
    <div class="flex-grow flex items-center justify-center px-container-padding relative z-10">
        <div class="w-full max-w-4xl glass-card p-12 md:p-20 relative overflow-hidden">
            <!-- Atmospheric light leak in card -->
            <div class="absolute -top-24 -right-24 w-64 h-64 bg-primary/5 rounded-full blur-3xl"></div>
            <div class="fade-active" id="question-container">
                <div class="flex items-center gap-6 mb-8">
                    <div class="w-16 h-16 rounded-full bg-primary/10 flex items-center justify-center text-primary">
                        <span class="material-symbols-outlined text-4xl" data-icon="fingerprint"
                            style="font-variation-settings: 'FILL' 1;">fingerprint</span>
                    </div>
                    {{-- <div class="flex-grow border-b border-glass-stroke pb-4">
                        <p class="font-label-md text-label-md text-secondary tracking-widest uppercase">The Foundation
                            of Self</p>
                    </div> --}}
                </div>
                <h1
                    class="font-display-lg text-display-lg md:text-display-lg text-on-surface mb-12 max-w-2xl leading-tight">
                    {{ $question }}
                </h1>

                <div class="grid md:grid-cols-2 gap-8">
                    <button
                        class="group relative flex items-center justify-center py-8 bg-on-surface text-surface border border-on-surface hover:bg-transparent hover:text-on-surface transition-all duration-300 active:scale-95"
                        wire:click="submitAnswer(1)">
                        <span class="font-headline-lg text-headline-lg tracking-[0.2em]">YES</span>
                        <div
                            class="absolute inset-0 border-2 border-primary scale-105 opacity-0 group-hover:opacity-100 transition-opacity">
                        </div>
                    </button>
                    <button
                        class="group relative flex items-center justify-center py-8 bg-transparent text-on-surface border border-on-surface hover:bg-on-surface hover:text-surface transition-all duration-300 active:scale-95"
                        wire:click="submitAnswer(0)">
                        <span class="font-headline-lg text-headline-lg tracking-[0.2em]">NO</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- Decorative background element -->
    <div class="hidden lg:block absolute bottom-0 right-0 p-12 opacity-5 pointer-events-none">
        <span class="font-display-lg text-[12rem] sovereign-accent leading-none">{{ $question_number }}</span>
    </div>
</main>
