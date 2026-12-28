<main class="ml-[280px] min-h-screen relative overflow-x-hidden">

    <!-- Main Content Grid -->
    <div class="pt-32 pb-12 px-container-padding cinematic-glow">
        <div class="grid grid-cols-12 gap-gutter">


            <!-- Global User Table -->
            <div class="col-span-12 glass-card overflow-hidden">
                <div class="p-8 border-b border-glass-stroke flex justify-between items-center">
                    <div>
                        <p class="font-body-md text-on-surface-variant">Comprehensive list of active events</p>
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
                                    Title </th>
                                <th
                                    class="px-8 py-4 font-label-md text-xs uppercase tracking-widest text-on-surface-variant">
                                    Description</th>
                                <th
                                    class="px-8 py-4 font-label-md text-xs uppercase tracking-widest text-on-surface-variant">
                                    Image</th>
                                <th
                                    class="px-8 py-4 font-label-md text-xs uppercase tracking-widest text-on-surface-variant">
                                    Date </th>
                                <th
                                    class="px-8 py-4 font-label-md text-xs uppercase tracking-widest text-on-surface-variant">
                                    Time</th>

                                <th
                                    class="px-8 py-4 font-label-md text-xs uppercase tracking-widest text-on-surface-variant text-right">
                                    Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-glass-stroke">
                            @foreach ($events as $event)
                                <tr class="hover:bg-primary/5 transition-colors group">
                                    <td
                                        class="px-8 py-4 font-label-md text-xs uppercase tracking-widest text-on-surface-variant">
                                        {{ $event->title }}
                                    </td>

                                    <td
                                        class="px-8 py-4 font-label-md text-xs uppercase tracking-widest text-on-surface-variant">
                                        {{ $event->description }}
                                    </td>

                                    <td
                                        class="px-8 py-4 font-label-md text-xs uppercase tracking-widest text-on-surface-variant">
                                        <div class="flex items-center gap-4">
                                            <div class="w-12 h-12 rounded-none border border-outline-variant p-0.5">
                                                <img alt="Story Image" class="w-full h-full object-cover"
                                                    src="{{ $event->image_url }}" />
                                            </div>

                                        </div>
                                    </td>

                                    <td
                                        class="px-8 py-4 font-label-md text-xs uppercase tracking-widest text-on-surface-variant">
                                        {{ $event->date->format('d M Y') }}
                                    </td>

                                    <td
                                        class="px-8 py-4 font-label-md text-xs uppercase tracking-widest text-on-surface-variant">
                                        {{ $event->time }}
                                    </td>



                                    <td class="px-8 py-6 text-right">
                                        <div class="flex justify-end gap-4">
                                            <button wire:click="editEvent({{ $event->id }})"
                                                class="material-symbols-outlined text-on-surface-variant hover:text-primary transition-all"
                                                data-icon="visibility" title="View Roadmap">edit</button>
                                            <button wire:click="deleteEvent({{ $event->id }})"
                                                wire:confirm="Are you sure you want to delete this event?"
                                                class="material-symbols-outlined text-on-surface-variant hover:text-primary transition-all"
                                                data-icon="mail" title="Direct Message">delete</button>

                                        </div>
                                    </td>
                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>

                {{ $events->links() }}
            </div>
        </div>
    </div>


    <!-- Modal -->

    <div id="modal" @class([
        'fixed inset-0 flex items-center justify-center z-50',
        'hidden backdrop-blur-sm' => !$showModal,
    ])>

        <section class="col-span-12 lg:col-span-8 space-y-6">
            <div class="glass-card p-glass-padding">
                <div class="flex justify-between items-center mb-8 border-b border-glass-stroke pb-6">
                    <h3 class="font-headline-lg text-on-surface">Event Details</h3>
                    <div class="flex gap-4">

                        <button wire:click="store()"
                            class="px-6 py-2 bg-primary text-on-primary font-label-md tracking-widest uppercase shadow-lg active:scale-95 transition-all">Save
                            Changes</button>
                        <button wire:click="closeModal"
                            class="px-6 py-2 bg-surface-container-high text-on-surface font-label-md tracking-widest uppercase shadow-lg active:scale-95 transition-all">Close
                        </button>
                    </div>
                </div>
                <form class="space-y-6">
                    <div>
                        <label
                            class="block font-label-md text-on-surface-variant uppercase tracking-widest mb-2">Title</label>
                        <input wire:model="title"
                            class="w-full bg-surface-container-lowest border-glass-stroke focus:border-primary focus:ring-0 text-[14px] font-display-sm"
                            placeholder="Enter event title..." type="text" />
                        @error('title')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <textarea wire:model="description" name="" cols="100" rows="5"
                            class="w-full bg-surface-container-lowest border-glass-stroke focus:border-primary focus:ring-0 text-[14px] font-display-sm"
                            placeholder="Enter event description..."></textarea>

                    </div>
                    @error('description')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <label
                                class="block font-label-md text-on-surface-variant uppercase tracking-widest mb-2">Location</label>
                            <input wire:model="location"
                                class="w-full bg-surface-container-lowest border-glass-stroke focus:border-primary focus:ring-0 text-[14px] font-display-sm"
                                placeholder="Enter event location..." type="text" />
                            @error('location')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        <div>
                            <label
                                class="block font-label-md text-on-surface-variant uppercase tracking-widest mb-2">Date</label>
                            <input wire:model="date"
                                class="w-full bg-surface-container-lowest border-glass-stroke focus:border-primary focus:ring-0 text-[14px] font-display-sm"
                                placeholder="Enter event date..." type="date" />
                            @error('date')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        <div>
                            <label
                                class="block font-label-md text-on-surface-variant uppercase tracking-widest mb-2">Time</label>
                            <input wire:model="time"
                                class="w-full bg-surface-container-lowest border-glass-stroke focus:border-primary focus:ring-0 text-[14px] font-display-sm"
                                placeholder="Enter event time..." type="time" />
                            @error('time')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>




                    <div class="grid grid-cols-4 gap-4 items-end">
                        @if (!$image && !$intransit)
                            <label for="logo">
                                <div
                                    class="border-2 border-dashed border-glass-stroke aspect-square flex flex-col items-center justify-center text-on-surface-variant hover:border-primary hover:text-primary cursor-pointer transition-colors group">
                                    <span
                                        class="material-symbols-outlined text-4xl mb-2 group-hover:scale-110 transition-transform">add_a_photo</span>
                                    <span class="text-label-md uppercase tracking-tighter">Event Image</span>
                                </div>
                            </label>
                        @elseif($image)
                            <label for="logo">
                                <img src="{{ $image->temporaryUrl() }}" alt="Event Image" class="w-48 h-auto">
                            </label>
                        @elseif($intransit)
                            <label for="logo">
                                <img src="{{ $intransit->image_url }}" alt="Event Image" class="w-48 h-auto">
                            </label>
                        @endif
                        <input type="file" class="hidden" id="logo" wire:model="image" accept="image/*">



                    </div>
                    @error('image')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </form>
            </div>
        </section>


    </div>




</main>
