<main class="flex-1 flex flex-col h-screen overflow-hidden">

    <!-- Top Navigation -->
    <header class="h-16 bg-[#0b1a21] border-b border-slate-800 flex items-center justify-between px-8">
        <div class="flex items-center gap-8">
            <div>
                <h2 class="text-yellow-500 font-bold uppercase tracking-widest text-lg">
                    Mission Management
                </h2>
                <p class="text-xs text-slate-500">
                    Manage all missions from one place
                </p>
            </div>

            <div class="relative w-96">
                <input wire:model.live.debounce.500ms="search" type="text" placeholder="Search missions..."
                    class="w-full bg-[#162a33] border border-slate-700 rounded-lg py-2 pl-4 pr-10 text-sm text-slate-200 placeholder-slate-500 focus:ring-1 focus:ring-yellow-500 focus:outline-none">

                <span class="absolute right-3 top-2.5 text-slate-500">
                    <span class="material-symbols-outlined text-base">
                        search
                    </span>
                </span>
            </div>
        </div>

        <button wire:click="$set('showModal',true)"
            class="bg-yellow-500 hover:bg-yellow-400 text-black font-semibold px-5 py-2 rounded-lg transition flex items-center gap-2">

            <span class="material-symbols-outlined text-lg">
                add
            </span>

            Create Mission

        </button>
    </header>

    <!-- Page -->
    <div class="flex-1 overflow-y-auto p-6">

        <div class="glass-card rounded-xl p-5">

            <div class="flex items-center justify-between mb-5">

                <div>

                    <h3 class="text-lg font-bold text-white">
                        Missions
                    </h3>

                    <p class="text-sm text-slate-400">
                        Total :
                        {{ $missions->total() }}
                        Missions
                    </p>

                </div>

            </div>

            <div class="overflow-x-auto rounded-xl">

                <table class="w-full">

                    <thead>

                        <tr class="border-b border-slate-700">

                            <th class="text-left py-4 px-4 text-xs uppercase tracking-widest text-slate-400">
                                #
                            </th>

                            <th class="text-left py-4 px-4 text-xs uppercase tracking-widest text-slate-400">
                                Mission
                            </th>

                            <th class="text-left py-4 px-4 text-xs uppercase tracking-widest text-slate-400">
                                Description
                            </th>

                            <th class="text-left py-4 px-4 text-xs uppercase tracking-widest text-slate-400">
                                Image
                            </th>

                            <th class="text-left py-4 px-4 text-xs uppercase tracking-widest text-slate-400">
                                Points
                            </th>

                            <th class="text-right py-4 px-4 text-xs uppercase tracking-widest text-slate-400">
                                Actions
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($missions as $mission)
                            <tr wire:key="mission-{{ $mission->id }}"
                                class="border-b border-slate-800 hover:bg-slate-800/40 transition">

                                <td class="py-4 px-4 text-sm text-slate-400">

                                    {{ $loop->iteration }}

                                </td>

                                <td class="py-4 px-4">

                                    <div class="flex items-center gap-3">



                                        <div>

                                            <div class="font-semibold text-white">

                                                {{ $mission->title }}

                                            </div>

                                        </div>

                                    </div>

                                </td>

                                <td class="py-4 px-4">

                                    <div class="text-sm text-slate-400 line-clamp-2">

                                        {{ $mission->description }}

                                    </div>

                                </td>

                                <td class="py-4 px-4">

                                    <img src="{{ $mission->image_url }}"
                                        class="w-16 rounded-lg border border-slate-700">

                                </td>

                                <td class="py-4 px-4">

                                    <span
                                        class="px-3 py-1 rounded-full bg-green-500/10 text-green-400 border border-green-500/20">

                                        {{ $mission->points }}

                                    </span>

                                </td>

                                <td class="py-4 px-4">

                                    <div class="flex justify-end gap-2">

                                        <button wire:click="editMission({{ $mission->id }})"
                                            class="w-9 h-9 rounded-lg bg-slate-800 border border-slate-700 hover:border-yellow-500 hover:text-yellow-400 transition">

                                            <span class="material-symbols-outlined text-base">
                                                edit
                                            </span>

                                        </button>

                                        <button wire:click="deleteMission({{ $mission }})"
                                            wire:confirm="Are you sure you want to delete this mission?"
                                            class="w-9 h-9 rounded-lg bg-slate-800 border border-slate-700 hover:border-red-500 hover:text-red-500 transition">

                                            <span class="material-symbols-outlined text-base">
                                                delete
                                            </span>

                                        </button>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="6">

                                    <div class="py-20 text-center text-slate-500">

                                        No missions found.

                                    </div>

                                </td>

                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="mt-6">

                {{ $missions->links() }}

            </div>

        </div>

    </div>

    {{-- Modal starts here --}}
    {{-- Mission Modal --}}
    <div @class([
        'fixed inset-0 z-50 flex items-center justify-center bg-black/70 backdrop-blur-sm',
        'hidden' => !$showModal,
    ])>

        <div class="bg-[#111827] border border-slate-700 rounded-2xl shadow-2xl w-full max-w-4xl mx-6 overflow-hidden">

            {{-- Header --}}
            <div class="flex items-center justify-between px-8 py-5 border-b border-slate-700">

                <div>

                    <h2 class="text-xl font-bold text-white">

                        {{ $intransit ? 'Edit Mission' : 'Create Mission' }}

                    </h2>

                    <p class="text-sm text-slate-400">

                        Fill in the mission information below.

                    </p>

                </div>

                <button wire:click="closeModal" class="w-10 h-10 rounded-lg hover:bg-slate-800 transition">

                    <span class="material-symbols-outlined text-slate-400">
                        close
                    </span>

                </button>

            </div>

            {{-- Body --}}
            <div class="p-8">

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

                    {{-- Left Side --}}
                    <div class="space-y-6">

                        {{-- Title --}}
                        <div>

                            <label class="block text-sm text-slate-300 mb-2">

                                Mission Title

                            </label>

                            <input wire:model="title" type="text" placeholder="Enter mission title..."
                                class="w-full rounded-xl bg-slate-900 border border-slate-700 px-4 py-3 text-white focus:border-yellow-500 focus:ring-0">

                            @error('title')
                                <p class="mt-2 text-red-400 text-sm">

                                    {{ $message }}

                                </p>
                            @enderror

                        </div>

                        {{-- Points --}}
                        <div>

                            <label class="block text-sm text-slate-300 mb-2">

                                Mission Points

                            </label>

                            <input wire:model="points" type="number" placeholder="0"
                                class="w-full rounded-xl bg-slate-900 border border-slate-700 px-4 py-3 text-white focus:border-yellow-500 focus:ring-0">

                            @error('points')
                                <p class="mt-2 text-red-400 text-sm">

                                    {{ $message }}

                                </p>
                            @enderror

                        </div>

                        {{-- Description --}}
                        <div>

                            <label class="block text-sm text-slate-300 mb-2">

                                Description

                            </label>

                            <textarea wire:model="description" rows="8" placeholder="Mission description..."
                                class="w-full rounded-xl bg-slate-900 border border-slate-700 px-4 py-3 text-white resize-none focus:border-yellow-500 focus:ring-0"></textarea>

                            @error('description')
                                <p class="mt-2 text-red-400 text-sm">

                                    {{ $message }}

                                </p>
                            @enderror

                        </div>

                    </div>

                    {{-- Right Side --}}
                    <div>

                        <label class="block text-sm text-slate-300 mb-3">

                            Mission Image

                        </label>

                        <label for="logo"
                            class="border-2 border-dashed border-slate-700 rounded-2xl h-80 flex items-center justify-center cursor-pointer hover:border-yellow-500 transition overflow-hidden">

                            @if ($image)
                                <img src="{{ $image->temporaryUrl() }}" class="w-full h-full object-cover">
                            @elseif($intransit)
                                <img src="{{ $intransit->image_url }}" class="w-full h-full object-cover">
                            @else
                                <div class="text-center">

                                    <span class="material-symbols-outlined text-6xl text-slate-500">

                                        add_photo_alternate

                                    </span>

                                    <p class="text-slate-500 mt-4">

                                        Click to upload image

                                    </p>

                                </div>
                            @endif

                        </label>

                        <input id="logo" type="file" class="hidden" wire:model="image" accept="image/*">

                        @error('image')
                            <p class="mt-3 text-red-400 text-sm">

                                {{ $message }}

                            </p>
                        @enderror

                        <div wire:loading wire:target="image" class="mt-3 text-yellow-400 text-sm">

                            Uploading image...

                        </div>

                    </div>

                </div>

            </div>

            {{-- Footer --}}
            <div class="px-8 py-5 border-t border-slate-700 flex justify-end gap-4">

                <button wire:click="closeModal"
                    class="px-6 py-3 rounded-xl border border-slate-600 text-slate-300 hover:bg-slate-800 transition">

                    Cancel

                </button>

                <button wire:click="store" wire:loading.attr="disabled"
                    class="px-8 py-3 rounded-xl bg-yellow-500 hover:bg-yellow-400 text-black font-semibold transition">

                    <span wire:loading.remove wire:target="store">

                        Save Mission

                    </span>

                    <span wire:loading wire:target="store">

                        Saving...

                    </span>

                </button>

            </div>

        </div>

    </div>

</main>
