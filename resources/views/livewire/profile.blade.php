<main class="ml-[280px] min-h-screen relative overflow-x-hidden">
    <div class="pt-32 pb-12 px-container-padding cinematic-glow">
        <!-- Section 1: Profile Header -->
        <section
            class="relative mb-gutter overflow-hidden rounded-xl border border-glass-stroke h-64 flex items-end p-8">
            <!-- Background Image -->
            <div class="absolute inset-0 z-0">
                <img alt="Cinematic Background" class="w-full h-full object-cover brightness-50"
                    data-alt="A wide-angle cinematic shot of a sleek modern skyscraper reflecting a golden sunrise. The architecture is sharp and angular, conveying strength and sovereignty. The lighting is warm and dramatic, with rich shadows and glowing highlights that create an atmosphere of high-stakes success and ambition."
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuBIR4gcsI5k7ECD18GcvjEPs-gPH5DKkkK3Al_fC6wew9V871NbUqH_GvGjV5xI7U7xhlZzA2ZP9TGLfItPWmNZ6UVOJyLdgEdlvyzJK-Qz4jf-LB9KKWfjQDDuqpfzx1UppzJMEvvqSxGJ3F4vJhzmjs87Xgduws-pgbuz-KxPJfjYMM99qqlMck5ovs-aEBVowfdwTQSA5vmyonR_T0CpfDhgsTGwNWNwsAsb0z0YY9IyegbCWvbHoaPw-zh-3VasxWbrpFeb6s4" />
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
            </div>
            <div class="relative z-10 flex items-center gap-8">
                <input type="file" wire:model="avatar" class="hidden" id="avatar-upload">
                <!-- Avatar Upload -->
                <div
                    class="group relative h-32 w-32 rounded-full border-4 border-surface shadow-xl overflow-hidden cursor-pointer active:scale-95 transition-transform">
                    <img alt="Avatar" class="h-full w-full object-cover transition-all group-hover:scale-110"
                        data-alt="A high-fidelity studio portrait of a man looking confidently at the camera, wearing professional attire. The lighting is soft and focused, creating a premium feel. The background is a minimalist solid gray to ensure the subject stands out as the focal point of a luxury dashboard profile."
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuBYjuIt2L2ply6LrbavXYmCCLCS3KtK4za1MyCI0bY3_-vr_1x1Bp7rmUFEyLQTywOZXlKT1HzK_MKOClgJXmb0QVGoo0bZviyHdqIJP1i7fz0OSYOFle1DjmR24mM22h01lGUgyuA5iRqnobL8hWMGBDHyMX01lFxcACZmEtdCrkKeCWcfXbNx7CsOE9ybNAvJfShzOIPcNuVSHjcqb8FpyH2RD2eXT6UbSyuHDvQTGDQi_gLq2wKKnmZoYuUZsrNLJfTGifNr7Y8" />
                    <div
                        class="absolute inset-0 bg-black/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                        <label for="avatar-upload" class="text-white text-center cursor-pointer">
                            <span class="material-symbols-outlined text-3xl">photo_camera</span>
                            <p class="text-[10px] uppercase font-bold tracking-widest mt-1">Edit</p>
                        </label>
                    </div>
                </div>
                <div>
                    <h2 class="font-display-sm text-white text-display-sm">{{ $user->name }}</h2>

                </div>
            </div>
        </section>
        <!-- Profile Update Form -->
        <form class="space-y-gutter" id="profile-form" wire:submit="updateProfile">
            <!-- Section 2: Personal Details -->
            <div class="glass-card p-glass-padding rounded-xl">
                <h3 class="font-headline-lg text-headline-lg text-primary mb-6 flex items-center gap-3">
                    <span class="material-symbols-outlined text-primary"
                        style="font-variation-settings: 'FILL' 1;">badge</span>
                    Personal Details
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter">
                    <div class="space-y-2">
                        <label
                            class="font-label-md text-label-md uppercase tracking-wider text-on-surface-variant block">First
                            Name</label>
                        <input wire:model="first_name"
                            class="w-full bg-surface-container-low border border-glass-stroke px-4 py-3 text-body-md rounded-lg transition-all focus:bg-white"
                            placeholder="Enter first name" type="text" />
                        @error('first_name')
                            <span class="text-error text-body-sm">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="space-y-2">
                        <label
                            class="font-label-md text-label-md uppercase tracking-wider text-on-surface-variant block">Last
                            Name</label>
                        <input wire:model="last_name"
                            class="w-full bg-surface-container-low border border-glass-stroke px-4 py-3 text-body-md rounded-lg transition-all focus:bg-white"
                            placeholder="Enter last name" type="text" />
                        @error('last_name')
                            <span class="text-error text-body-sm">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="space-y-2">
                        <label
                            class="font-label-md text-label-md uppercase tracking-wider text-on-surface-variant block">Email
                            Address</label>
                        <input wire:model="email"
                            class="w-full bg-surface-container-low border border-glass-stroke px-4 py-3 text-body-md rounded-lg transition-all focus:bg-white"
                            placeholder="email@domain.com" type="email" />
                        @error('email')
                            <span class="text-error text-body-sm">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="space-y-2">
                        <label
                            class="font-label-md text-label-md uppercase tracking-wider text-on-surface-variant block">Jurisdiction
                            (Country)</label>
                        <select wire:model="country"
                            class="w-full bg-surface-container-low border border-glass-stroke px-4 py-3 text-body-md rounded-lg transition-all focus:bg-white appearance-none cursor-pointer">
                            @foreach ($countries as $country)
                                <option value="{{ $country['code'] }}">{{ $country['name'] }}</option>
                            @endforeach
                        </select>
                        @error('country')
                            <span class="text-error text-body-sm">{{ $message }}</span>
                        @enderror
                    </div>

                </div>
            </div>
            <!-- Section 3: Regional & Professional -->
            <div class="glass-card p-glass-padding rounded-xl">
                <h3 class="font-headline-lg text-headline-lg text-primary mb-6 flex items-center gap-3">
                    <span class="material-symbols-outlined text-primary"
                        style="font-variation-settings: 'FILL' 1;">security</span>
                    Security &amp; Password
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter">
                    <div class="space-y-2">
                        <label
                            class="font-label-md text-label-md uppercase tracking-wider text-on-surface-variant block">New
                            Password
                        </label>
                        <input wire:model="new_password"
                            class="w-full bg-surface-container-low border border-glass-stroke px-4 py-3 text-body-md rounded-lg transition-all focus:bg-white"
                            placeholder="Enter new password" type="password" />
                        @error('new_password')
                            <span class="text-error text-body-sm">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="space-y-2">
                        <label
                            class="font-label-md text-label-md uppercase tracking-wider text-on-surface-variant block">Current
                            Password
                        </label>
                        <input wire:model="current_password"
                            class="w-full bg-surface-container-low border border-glass-stroke px-4 py-3 text-body-md rounded-lg transition-all focus:bg-white"
                            placeholder="Enter current password" type="password" />
                        @error('current_password')
                            <span class="text-error text-body-sm">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>
            <!-- Section 4: Biography -->
            <div class="glass-card p-glass-padding rounded-xl">
                <h3 class="font-headline-lg text-headline-lg text-primary mb-6 flex items-center gap-3">
                    <span class="material-symbols-outlined text-primary"
                        style="font-variation-settings: 'FILL' 1;">help</span>
                    Challenge
                </h3>
                <div class="space-y-2">
                    <label
                        class="font-label-md text-label-md uppercase tracking-wider text-on-surface-variant flex justify-between">
                        <span>Why Join We The People?</span>
                    </label>
                    <textarea wire:model="why_join"
                        class="w-full bg-surface-container-low border border-glass-stroke px-4 py-4 text-body-md rounded-lg transition-all focus:bg-white resize-none custom-scrollbar"
                        id="bio-area" maxlength="500" placeholder="Describe your mission and professional trajectory..." rows="5"></textarea>
                    @error('why_join')
                        <span class="text-error text-body-sm">{{ $message }}</span>
                    @enderror
                </div>
            </div>
            <!-- Section 5: Actions -->
            <div class="flex items-center justify-end gap-6 pt-4 pb-12">
                <button
                    class="px-10 py-4 font-label-md text-label-md uppercase tracking-widest text-on-surface-variant hover:text-on-surface transition-colors active:scale-95"
                    type="button">
                    Cancel
                </button>
                <button
                    class="px-12 py-4 bg-primary text-on-primary font-label-md text-label-md uppercase tracking-[0.2em] shadow-lg hover:brightness-110 active:scale-95 transition-all"
                    type="submit">
                    Update Profile
                </button>
            </div>
        </form>
    </div>
</main>

</main>
