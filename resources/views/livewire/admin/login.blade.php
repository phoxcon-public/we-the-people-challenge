<main
    class="relative z-20 w-full max-w-max-width px-margin-mobile md:px-margin-desktop flex justify-center lg:justify-start">
    <div class="w-full max-w-[480px] py-12">
        <!-- Brand Anchor -->
        <div class="mb-16">
            <h2 class="font-headline-md text-headline-md tracking-tighter text-primary">WE THE PEOPLE</h2>
        </div>
        <!-- Header Section -->
        <header class="mb-10 space-y-2">
            <h1
                class="font-display-md-mobile md:font-display-lg text-display-lg-mobile md:text-display-lg text-on-surface uppercase tracking-tight">
                WELCOME BACK
            </h1>
            <p class="font-body-lg text-body-lg text-on-surface-variant font-light tracking-wide">
                Continue Your Journey.
            </p>
        </header>
        <!-- Login Form Card -->
        <div class="glass-card p-8 md:p-10 rounded-lg shadow-2xl">
            <form wire:submit="login" class="space-y-6">
                <!-- Email Field -->
                <div class="space-y-2 gold-glow">
                    <label class="font-label-caps text-label-caps text-outline uppercase block" for="email">Email
                        Address</label>
                    <input wire:model="email"
                        class="w-full bg-transparent border-t-0 border-x-0 border-b border-outline-variant focus:border-primary focus:ring-0 transition-all duration-300 text-on-surface px-0 py-3 text-body-md"
                        id="email" name="email" required="" type="email">
                    @error('email')
                        <p class="text-red-500 text-sm">{{ $message }}</p>
                    @enderror
                </div>
                <!-- Password Field -->
                <div class="space-y-2 gold-glow">
                    <div class="flex justify-between items-center">
                        <label class="font-label-caps text-label-caps text-outline uppercase"
                            for="password">Password</label>
                        <a class="font-label-caps text-[10px] text-primary-fixed-dim hover:text-primary transition-colors tracking-widest uppercase"
                            href="{{ route('reset-password') }}">Forgot Password</a>
                    </div>
                    <input wire:model="password"
                        class="w-full bg-transparent border-t-0 border-x-0 border-b border-outline-variant focus:border-primary focus:ring-0 transition-all duration-300 text-on-surface px-0 py-3 text-body-md"
                        id="password" name="password" required="" type="password">
                    @error('password')
                        <p class="text-red-500 text-sm">{{ $message }}</p>
                    @enderror
                </div>
                <!-- Remember Me -->
                <div class="flex items-center space-x-3 py-2">
                    <input wire:model="remember"
                        class="w-4 h-4 bg-transparent border-outline-variant rounded-sm text-primary focus:ring-offset-background focus:ring-primary"
                        id="remember" name="remember" type="checkbox">
                    <label class="text-body-md text-on-surface-variant select-none" for="remember">Remember Me</label>
                </div>
                <!-- Primary CTA -->
                <button
                    class="w-full bg-primary-container hover:bg-primary text-on-primary-container font-label-caps py-5 transition-all duration-500 tracking-[0.2em] shadow-lg hover:shadow-primary/20 active:scale-[0.98]"
                    type="submit">
                    LOGIN
                </button>
            </form>
            <!-- Divider -->
            {{-- <div class="relative my-10">
                <div class="absolute inset-0 flex items-center">
                    <span class="w-full border-t border-outline-variant/30"></span>
                </div>
                <div class="relative flex justify-center">
                    <span class="bg-[#161616] px-4 font-label-caps text-[10px] text-outline">OR CONTINUE WITH</span>
                </div>
            </div> --}}
            <!-- Secondary Actions -->
            {{-- <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <button
                    class="flex items-center justify-center space-x-3 border border-outline-variant/50 hover:border-on-surface py-4 px-6 transition-all duration-300 group">
                    <svg class="w-5 h-5 group-hover:scale-110 transition-transform" viewBox="0 0 24 24">
                        <path
                            d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"
                            fill="currentColor"></path>
                        <path
                            d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"
                            fill="currentColor"></path>
                        <path
                            d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.25.81-.59z"
                            fill="currentColor"></path>
                        <path
                            d="M12 5.38c1.62 0 3.06.56 4.21 1.66l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 12-4.53z"
                            fill="currentColor"></path>
                    </svg>
                    <span class="font-label-caps text-[11px] tracking-widest">GOOGLE</span>
                </button>
                <button
                    class="flex items-center justify-center space-x-3 border border-outline-variant/50 hover:border-on-surface py-4 px-6 transition-all duration-300 group">
                    <svg class="w-5 h-5 group-hover:scale-110 transition-transform" viewBox="0 0 24 24">
                        <path
                            d="M17.05 20.28c-.96.95-2.18 2.06-3.66 2.06-1.5 0-1.95-.91-3.71-.91-1.78 0-2.3.91-3.71.91-1.43 0-2.74-1.16-3.71-2.12C.28 18.25-1.18 14.28 1.15 10.3c1.15-1.97 3.23-3.21 5.39-3.21 1.63 0 2.65.91 3.71.91 1.05 0 2.08-.91 3.71-.91 1.83 0 3.53.86 4.6 2.38-3.76 1.56-3.14 6.84.66 8.3-.39 1.05-.9 2.04-1.63 2.92l-.54.59zM12.03 7.09c-.04-2.58 2.1-4.71 4.54-4.75.14 2.59-2.22 4.91-4.54 4.75z"
                            fill="currentColor"></path>
                    </svg>
                    <span class="font-label-caps text-[11px] tracking-widest">APPLE</span>
                </button>
            </div> --}}
        </div>

    </div>
</main>
