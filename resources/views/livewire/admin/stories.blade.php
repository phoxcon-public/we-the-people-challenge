<main class="ml-[280px] min-h-screen relative overflow-x-hidden">

    <!-- Main Content Grid -->
    <div class="pt-32 pb-12 px-container-padding cinematic-glow">
        <div class="grid grid-cols-12 gap-gutter">

            <!-- Global Analytics Heatmap (Simulated) -->
            <div class="col-span-12 lg:col-span-8 glass-card p-10 relative overflow-hidden h-[400px]">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <h3 class="font-title-lg text-title-lg text-primary uppercase">Stories Distribution</h3>
                        <p class="font-body-md text-on-surface-variant">Active story density and engagement levels</p>
                    </div>
                    <div class="flex gap-4">
                        <span class="flex items-center gap-2 text-xs font-label-md tracking-widest uppercase">
                            <div class="w-2 h-2 bg-tertiary"></div> High Flow
                        </span>
                        <span class="flex items-center gap-2 text-xs font-label-md tracking-widest uppercase">
                            <div class="w-2 h-2 bg-primary"></div> Active
                        </span>
                        <span class="flex items-center gap-2 text-xs font-label-md tracking-widest uppercase">
                            <div class="w-2 h-2 bg-outline-variant"></div> Latent
                        </span>
                    </div>
                </div>
                <div class="absolute inset-0 top-24 bottom-10 left-10 right-10">
                    <!-- Simulated Map Layout -->
                    <div class="relative w-full h-full opacity-60">
                        <img class="w-full h-full object-cover grayscale opacity-20"
                            data-alt="A sophisticated minimalist global map with high-contrast grayscale continents and a textured paper aesthetic. The lighting is cinematic, highlighting the relief of mountain ranges and coastlines against a soft white background. Subtle golden glowing points of light are scattered across major metropolitan hubs to indicate active network nodes. The overall mood is architectural, premium, and authoritative."
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuADnEKoGpYWBDfHtlKFW2_0lOq8UNpsxLCxW5MMV0m31LCjetZl1UdnEHSPZUU9de7EYmFw4G6p225gEXHuvlQsU5O-U5wuqLW2IAK76rsrQkNUr9Po1HdX98PVfcMigY61PgmzZ3qdCPiBQap8AgUTNf0e2WOK6usW2YJgj4QLvY2m-2EFUPiQFTyToulQcb5jcMukMO9wbT5wHF77kJneJeLkDxWOFR-BVyl1rQ_hTBOgU8Cw2Exb3qnK3SJk_a2ehZ3yx1swQG0" />
                        <!-- Heatmap Nodes -->
                        <div
                            class="absolute top-1/4 left-1/4 w-32 h-32 bg-primary/20 rounded-full blur-3xl animate-pulse">
                        </div>
                        <div class="absolute top-1/2 left-1/2 w-48 h-48 bg-tertiary/10 rounded-full blur-3xl animate-pulse"
                            style="animation-delay: 1s;"></div>
                        <div class="absolute bottom-1/4 right-1/3 w-24 h-24 bg-primary/15 rounded-full blur-3xl animate-pulse"
                            style="animation-delay: 2s;"></div>
                    </div>
                </div>
                <div class="absolute bottom-6 left-10 right-10 flex justify-between">
                    <div class="text-center">
                        <p class="font-display-sm text-display-sm text-primary">89%</p>
                        <p class="font-label-md text-xs tracking-widest uppercase text-on-surface-variant">Avg
                            Engagement</p>
                    </div>
                    <div class="text-center">
                        <p class="font-display-sm text-display-sm text-tertiary">1.2M</p>
                        <p class="font-label-md text-xs tracking-widest uppercase text-on-surface-variant">Global Impact
                        </p>
                    </div>
                    <div class="text-center">
                        <p class="font-display-sm text-display-sm text-on-surface">114</p>
                        <p class="font-label-md text-xs tracking-widest uppercase text-on-surface-variant">Participating
                            States</p>
                    </div>
                </div>
            </div>
            <!-- Engagement Pulse -->
            <div class="col-span-12 lg:col-span-4 glass-card p-10 flex flex-col justify-between">
                <div>
                    <h3 class="font-title-lg text-title-lg text-primary uppercase mb-6">Real-time Pulse</h3>
                    <div class="space-y-6">
                        <div class="flex justify-between items-end border-b border-glass-stroke pb-4">
                            <div>
                                <p class="font-label-md text-xs text-on-surface-variant uppercase tracking-widest">
                                    Total Stories</p>
                                <p class="font-title-lg text-2xl">{{ $totalStories->count() }}</p>
                            </div>
                        </div>
                        <div class="flex justify-between items-end border-b border-glass-stroke pb-4">
                            <div>
                                <p class="font-label-md text-xs text-on-surface-variant uppercase tracking-widest">
                                    Published Stories </p>
                                <p class="font-title-lg text-2xl">
                                    {{ $totalStories->where('status', 'published')->count() }}</p>
                            </div>
                        </div>
                        <div class="flex justify-between items-end border-b border-glass-stroke pb-4">
                            <div>
                                <p class="font-label-md text-xs text-on-surface-variant uppercase tracking-widest">
                                    Draft Stories </p>
                                <p class="font-title-lg text-2xl">{{ $totalStories->where('status', 'draft')->count() }}
                                </p>
                            </div>
                        </div>

                    </div>
                </div>


            </div>
            <!-- Global User Table -->
            <div class="col-span-12 glass-card overflow-hidden">
                <div class="p-8 border-b border-glass-stroke flex justify-between items-center">
                    <div>
                        <p class="font-body-md text-on-surface-variant">Comprehensive list of active transformation
                            journeys</p>
                    </div>
                    <div class="flex gap-4">
                        <button wire:click="$set('showModal', true)"
                            class="flex items-center gap-2 px-4 py-2 bg-surface-container border border-outline-variant hover:bg-surface-container-high transition-colors">
                            <span class="material-symbols-outlined text-sm" data-icon="add">add</span>
                            <span class="font-label-md text-xs uppercase tracking-widest">Create New</span>
                        </button>

                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-surface-container-low border-b border-glass-stroke">
                                <th
                                    class="px-8 py-4 font-label-md text-xs uppercase tracking-widest text-on-surface-variant">
                                    Title</th>
                                <th
                                    class="px-8 py-4 font-label-md text-xs uppercase tracking-widest text-on-surface-variant">
                                    Status</th>
                                <th
                                    class="px-8 py-4 font-label-md text-xs uppercase tracking-widest text-on-surface-variant">
                                    Image</th>

                                <th
                                    class="px-8 py-4 font-label-md text-xs uppercase tracking-widest text-on-surface-variant text-right">
                                    Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-glass-stroke">
                            @foreach ($stories as $story)
                                <tr class="hover:bg-primary/5 transition-colors group">
                                    <td
                                        class="px-8 py-4 font-label-md text-xs uppercase tracking-widest text-on-surface-variant">
                                        {{ $story->title }}
                                    </td>

                                    <td class="px-8 py-4">
                                        <span
                                            class="inline-block px-3 py-1 border border-{{ $story->status->color() }} text-{{ $story->status->color() }} font-label-md text-[10px] uppercase tracking-widest">{{ $story->status->label() }}</span>
                                    </td>
                                    <td class="px-8 py-4">
                                        <div class="flex items-center gap-4">
                                            <div class="w-12 h-12 rounded-none border border-outline-variant p-0.5">
                                                <img alt="Story Image" class="w-full h-full object-cover"
                                                    src="{{ $story->image_url }}" />
                                            </div>

                                        </div>
                                    </td>


                                    <td class="px-8 py-6 text-right">
                                        <div class="flex justify-end gap-4">
                                            <button wire:click="editStory({{ $story->id }})"
                                                class="material-symbols-outlined text-on-surface-variant hover:text-primary transition-all"
                                                data-icon="visibility" title="View Roadmap">edit</button>
                                            <button wire:click="deleteStory({{ $story->id }})"
                                                wire:confirm="Are you sure you want to delete this story?"
                                                class="material-symbols-outlined text-on-surface-variant hover:text-primary transition-all"
                                                data-icon="mail" title="Direct Message">delete</button>

                                        </div>
                                    </td>
                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>

                {{ $stories->links() }}
            </div>
        </div>
    </div>


    <!-- Modal -->
    <div id="modal" @class([
        'fixed inset-0 flex items-center justify-center z-50',
        'hidden' => !$showModal,
    ])>

        <section class="col-span-12 lg:col-span-8 space-y-6">
            <div class="glass-card p-glass-padding">
                <div class="flex justify-between items-center mb-8 border-b border-glass-stroke pb-6">
                    <h3 class="font-headline-lg text-on-surface">Publish New Story</h3>
                    <div class="flex gap-4">
                        <button wire:click="store('draft')"
                            class="px-6 py-2 border border-outline-variant font-label-md tracking-widest uppercase hover:bg-surface-container transition-colors">Save
                            Draft</button>
                        <button wire:click="store('published')"
                            class="px-6 py-2 bg-primary text-on-primary font-label-md tracking-widest uppercase shadow-lg active:scale-95 transition-all">Publish
                            Now</button>
                        <button wire:click="closeModal"
                            class="px-6 py-2 bg-surface-container-high text-on-surface font-label-md tracking-widest uppercase shadow-lg active:scale-95 transition-all">Close
                        </button>
                    </div>
                </div>
                <form class="space-y-6">
                    <div>
                        <label class="block font-label-md text-on-surface-variant uppercase tracking-widest mb-2">Story
                            Title</label>
                        <input wire:model="title"
                            class="w-full bg-surface-container-lowest border-glass-stroke focus:border-primary focus:ring-0 text-[14px] font-display-sm"
                            placeholder="Enter a noble and captivating title..." type="text" />
                        @error('title')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                    <div wire:ignore>
                        <textarea wire:model="content" name="" id="summernote" cols="30" rows="10">{{ $content }}</textarea>

                    </div>
                    @error('content')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror


                    <div class="grid grid-cols-4 gap-4 items-end">
                        @if (!$cover_image && !$intransit)
                            <label for="cover-image">
                                <div
                                    class="border-2 border-dashed border-glass-stroke aspect-square flex flex-col items-center justify-center text-on-surface-variant hover:border-primary hover:text-primary cursor-pointer transition-colors group">
                                    <span
                                        class="material-symbols-outlined text-4xl mb-2 group-hover:scale-110 transition-transform">add_a_photo</span>
                                    <span class="text-label-md uppercase tracking-tighter">Cover Image</span>
                                </div>
                            </label>
                        @elseif($cover_image)
                            <label for="cover-image">
                                <img src="{{ $cover_image->temporaryUrl() }}" alt="Cover Image" class="w-48 h-auto">
                            </label>
                        @elseif($intransit)
                            <label for="cover-image">
                                <img src="{{ $intransit->image_url }}" alt="Cover Image" class="w-48 h-auto">
                            </label>
                        @endif
                        <input type="file" class="hidden" id="cover-image" wire:model="cover_image"
                            accept="image/*">



                    </div>
                    @error('cover_image')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </form>
            </div>
        </section>

    </div>





</main>
@script
    <script>
        $('#summernote').summernote({
            tabsize: 2,
            height: 120,
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'underline', 'clear']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                ['insert', ['link', 'picture', 'video']],
                ['view', ['fullscreen', 'codeview', 'help']]
            ],
            callbacks: {
                onChange: function(contents) {
                    $wire.set('content', contents);
                }
            }
        });
        $wire.on('content-updated', function() {
            $('#summernote').summernote('code', $wire.get('content'));
        });
    </script>
@endscript
