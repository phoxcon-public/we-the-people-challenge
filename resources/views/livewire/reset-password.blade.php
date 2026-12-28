//reset password
<main class="flex-grow flex items-center justify-center relative min-h-screen">
    <style>
        .glass-panel {
            background: rgba(17, 17, 17, 0.8);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(212, 168, 75, 0.15);
        }

        .cinematic-overlay {
            background: radial-gradient(circle at center, rgba(212, 168, 75, 0.05) 0%, rgba(10, 10, 10, 0.6) 100%);
        }

        .gold-leaf-btn {
            background: linear-gradient(135deg, #D4A84B 0%, #B8942F 100%);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .gold-leaf-btn:hover {
            box-shadow: 0 10px 20px -10px rgba(212, 168, 75, 0.5);
            transform: translateY(-1px);
        }

        .gold-leaf-btn:active {
            transform: scale(0.95);
        }

        .input-underline {
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            transition: border-color 0.3s ease;
        }

        .input-underline:focus {
            border-bottom: 2px solid #D4A84B;
            outline: none;
        }

        .otp-input:focus {
            outline: none;
            border-color: #D4A84B;
            box-shadow: 0 0 0 1px #D4A84B;
            background-color: rgba(17, 17, 17, 0.5);
            color: #ffffff;
        }

        .cinematic-vignette {
            background: radial-gradient(circle, transparent 20%, rgba(0, 0, 0, 0.6) 100%);
        }
    </style>

    <!-- Background Image & Cinematic Layer -->
    <div class="absolute inset-0 z-0">
        <div class="w-full h-full bg-cover bg-center"
            data-alt="A breathtaking cinematic landscape at dawn showing a gold sunrise breaking over a rugged mountain range. The sky is a gradient of deep indigo to soft amber gold. A narrow winding path leads toward the light, symbolizing hope and personal recovery. The visual style is high-contrast and atmospheric, echoing a sense of noble sovereignty and high-stakes leadership."
            style="background-image: url('https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80')">
        </div>
        <div class="absolute inset-0 bg-black/40 backdrop-blur-[2px]"></div>
        <div class="absolute inset-0 cinematic-overlay"></div>
    </div>
    <!-- Recovery Card -->
    <section class="relative z-10 w-full max-w-[520px] px-6">
        <div class="glass-panel p-12 shadow-lg">
            <!-- Brand Anchor in Card -->
            <div class="mb-10 text-center">
                <svg class="w-12 h-12 text-brand-gold mx-auto mb-4" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                <h1 class="font-oswald text-3xl md:text-4xl font-bold text-white uppercase tracking-wider mb-4">
                    {{ $message }}</h1>

            </div>
            <!-- Recovery Form -->
            <form @class(['space-y-6', 'hidden' => $step !== 'checkEmail']) wire:submit.prevent="sendOtp">
                <div class="space-y-2">
                    <label class="font-oswald text-sm uppercase text-white/60 block ml-1 tracking-wider"
                        for="email">Email Address</label>
                    <div class="relative group">
                        <div
                            class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-white/30 group-focus-within:text-brand-gold transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <input wire:model="email"
                            class="w-full bg-[#1a1a1a] border border-white/10 focus:border-brand-gold focus:ring-0 text-white py-4 pl-12 pr-4 transition-all duration-300 placeholder:text-white/30 font-inter"
                            id="email" name="email" placeholder="name@sovereign.com" required=""
                            type="email" />
                    </div>
                    @error('email')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <button
                    class="w-full bg-brand-gold text-black font-oswald text-sm py-5 tracking-widest uppercase hover:bg-brand-gold-light transition-all duration-300 shadow-md active:scale-95 font-semibold"
                    type="submit">
                    Send OTP
                </button>
            </form>

            <form @class(['space-y-10', 'hidden' => $step !== 'verifyOTP']) wire:submit="verifyOTP">
                <div class="flex justify-between gap-3 md:gap-4 max-w-md mx-auto" id="otp-inputs">
                    <input wire:model="otp.1"
                        class="otp-input w-12 h-16 md:w-14 md:h-20 text-center font-oswald text-2xl bg-[#1a1a1a]/50 border border-white/10 rounded-none transition-all focus:bg-[#1a1a1a] text-white"
                        maxlength="1" required="" type="text" />
                    <input wire:model="otp.2"
                        class="otp-input w-12 h-16 md:w-14 md:h-20 text-center font-oswald text-2xl bg-[#1a1a1a]/50 border border-white/10 rounded-none transition-all focus:bg-[#1a1a1a] text-white"
                        maxlength="1" required="" type="text" />
                    <input wire:model="otp.3"
                        class="otp-input w-12 h-16 md:w-14 md:h-20 text-center font-oswald text-2xl bg-[#1a1a1a]/50 border border-white/10 rounded-none transition-all focus:bg-[#1a1a1a] text-white"
                        maxlength="1" required="" type="text" />
                    <input wire:model="otp.4"
                        class="otp-input w-12 h-16 md:w-14 md:h-20 text-center font-oswald text-2xl bg-[#1a1a1a]/50 border border-white/10 rounded-none transition-all focus:bg-[#1a1a1a] text-white"
                        maxlength="1" required="" type="text" />

                </div>
                @error('otp')
                    <p class="text-red-400 text-sm">{{ $message }}</p>
                @enderror
                <div class="flex flex-col items-center gap-6">
                    <button
                        class="w-full bg-brand-gold text-black py-5 px-8 font-oswald text-sm tracking-widest uppercase hover:bg-brand-gold-light active:scale-95 transition-all shadow-lg flex items-center justify-center gap-3 font-semibold"
                        type="submit">
                        VERIFY CODE
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </button>
                    <div class="flex flex-col items-center gap-4 mt-2">
                        <button
                            class="font-oswald text-sm text-brand-gold tracking-widest uppercase hover:underline decoration-2 underline-offset-8 transition-all"
                            type="button">
                            Resend Code
                        </button>

                    </div>
                </div>
            </form>
            <form @class(['space-y-8', 'hidden' => $step !== 'resetPassword']) wire:submit="resetPassword">
                <!-- New Password Field -->
                <div class="relative group">
                    <label class="block font-oswald text-sm text-white/60 uppercase mb-2 tracking-wider">New
                        Password</label>
                    <div class="flex items-center">
                        <div
                            class="absolute left-0 pl-4 flex items-center pointer-events-none text-white/30 group-focus-within:text-brand-gold transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <input wire:model="new_password"
                            class="w-full bg-[#1a1a1a] border border-white/10 focus:border-brand-gold focus:ring-0 text-white py-4 px-12 transition-all duration-300 placeholder:text-white/30 font-inter form-input"
                            id="new-password" placeholder="••••••••" type="password" />
                        <button
                            class="absolute right-4 text-white/30 hover:text-brand-gold transition-colors input-toggle"
                            type="button">
                            <svg class="w-5 h-5 toggle-password-icon" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg class="w-5 h-5 toggle-password-off-icon hidden" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                            </svg>
                        </button>
                    </div>
                    @error('new_password')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <!-- Confirm Password Field -->
                <div class="relative group">
                    <label class="block font-oswald text-sm text-white/60 uppercase mb-2 tracking-wider">Confirm
                        Password</label>
                    <div class="flex items-center">
                        <div
                            class="absolute left-0 pl-4 flex items-center pointer-events-none text-white/30 group-focus-within:text-brand-gold transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <input wire:model="confirm_password"
                            class="w-full bg-[#1a1a1a] border border-white/10 focus:border-brand-gold focus:ring-0 text-white py-4 px-12 transition-all duration-300 placeholder:text-white/30 font-inter form-input"
                            id="confirm-password" placeholder="••••••••" type="password" />
                        <button
                            class="absolute right-4 text-white/30 hover:text-brand-gold transition-colors input-toggle"
                            type="button">
                            <svg class="w-5 h-5 toggle-password-icon" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg class="w-5 h-5 toggle-password-off-icon hidden" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                            </svg>
                        </button>
                    </div>
                    @error('confirm_password')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <!-- Security Requirements -->

                <!-- Primary Action -->
                <button
                    class="gold-leaf-btn w-full py-5 rounded-lg text-black font-oswald text-sm tracking-widest uppercase shadow-lg font-semibold">
                    RESTORE ACCESS
                </button>
            </form>

            <!-- Navigation Links -->
            <div class="mt-10 pt-8 border-t border-white/10 flex flex-col items-center gap-4">
                <a class="font-oswald text-sm text-white/60 hover:text-brand-gold transition-colors flex items-center gap-2 group"
                    href="{{ route('login') }}" wire:navigate>
                    <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Return to Login
                </a>

            </div>
        </div>
    </section>
</main>

@script
    <script>
        const inputs = document.querySelectorAll('.otp-input');

        inputs.forEach((input, index) => {
            // Handle paste
            input.addEventListener('paste', (e) => {
                e.preventDefault();
                const data = e.clipboardData.getData('text').slice(0, 6).split('');
                data.forEach((char, i) => {
                    if (inputs[i]) inputs[i].value = char;
                });
                if (inputs[data.length - 1]) inputs[data.length - 1].focus();
            });

            // Auto-advance
            input.addEventListener('input', (e) => {
                if (e.inputType !== 'deleteContentBackward' && input.value && inputs[index + 1]) {
                    inputs[index + 1].focus();
                }
            });

            // Backspace focus
            input.addEventListener('keydown', (e) => {
                if (e.key === 'Backspace' && !input.value && inputs[index - 1]) {
                    inputs[index - 1].focus();
                }
            });
        });

        const togglePasswords = document.querySelectorAll('.input-toggle');
        const passwordInputs = document.querySelectorAll('.form-input');
        const eyeIcons = document.querySelectorAll('.toggle-password-icon');
        const eyeOffIcons = document.querySelectorAll('.toggle-password-off-icon');

        togglePasswords.forEach((toggle, index) => {
            toggle.addEventListener('click', function() {
                const type = passwordInputs[index].getAttribute('type') === 'password' ? 'text' :
                    'password';
                passwordInputs[index].setAttribute('type', type);
                eyeIcons[index].classList.toggle('hidden');
                eyeOffIcons[index].classList.toggle('hidden');
            });
        });
    </script>
@endscript
