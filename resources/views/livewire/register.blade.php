<main class=" mx-auto px-4 py-8 lg:py-16 mt-4">

    <!-- BEGIN: Hero Section -->
    <section class="grid lg:grid-cols-2 gap-12 items-center mb-24 overflow-hidden"
        style="background: url('{{ asset('images/register.jpeg') }}'); background-size: contain; background-position: right; background-repeat: no-repeat;">
        <div data-purpose="hero-content m-8 ">
            <h1 class="font-heading text-6xl md:text-8xl leading-[0.9] mb-6">
                JOIN THE MOVEMENT.<br />
                <span class="text-brand-gold">BUILD THE FUTURE.</span>
            </h1>
            <p class="text-brand-gray text-lg max-w-lg mb-10 leading-relaxed">
                Becoming a builder starts with a single step. Apply today and join a global community committed to
                truth, leadership, stewardship, and transformation.
            </p>
            <!-- Feature Grid -->
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-2 xl:grid-cols-4 gap-4">
                <div class="text-center p-4 border border-brand-border bg-brand-card/50">
                    <i class="fa-solid fa-users text-brand-gold text-2xl mb-3"></i>
                    <h4 class="font-heading text-sm uppercase leading-tight">A Community That Builds</h4>
                </div>
                <div class="text-center p-4 border border-brand-border bg-brand-card/50">
                    <i class="fa-solid fa-bullseye text-brand-gold text-2xl mb-3"></i>
                    <h4 class="font-heading text-sm uppercase leading-tight">A Mission That Matters</h4>
                </div>
                <div class="text-center p-4 border border-brand-border bg-brand-card/50">
                    <i class="fa-solid fa-arrow-trend-up text-brand-gold text-2xl mb-3"></i>
                    <h4 class="font-heading text-sm uppercase leading-tight">A Future We Build Together</h4>
                </div>
                <div class="text-center p-4 border border-brand-border bg-brand-card/50">
                    <i class="fa-solid fa-award text-brand-gold text-2xl mb-3"></i>
                    <h4 class="font-heading text-sm uppercase leading-tight">A Legacy That Impacts</h4>
                </div>
            </div>
        </div>

    </section>
    <!-- END: Hero Section -->
    <!-- BEGIN: Application Journey -->
    <section class="w-full p-4  mb-24 ">
        <div class="flex items-center gap-4 mb-12">
            <div class="flex-grow h-px bg-brand-border"></div>
            <h2 class="font-heading text-4xl text-center uppercase tracking-widest">Your Application Journey</h2>
            <div class="flex-grow h-px bg-brand-border"></div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 relative ">
            <!-- Step 1 -->
            <div
                class="flex items-center p-4 border border-brand-border bg-brand-card rounded-md relative group p-8 border border border-brand-gold">
                <div
                    class="flex-shrink-0 w-12 h-12 border-2 border-brand-gold rounded-full flex items-center justify-center font-heading text-2xl text-brand-gold mr-4">
                    1</div>
                <div>
                    <h3 class="font-heading text-xl uppercase">Apply</h3>
                    <p class="text-xs text-brand-gray uppercase">Complete your application and tell us about yourself.
                    </p>
                </div>
                <div class="ml-auto text-brand-gold/50"><i class="fa-solid fa-id-card text-2xl"></i></div>
                <div class="hidden md:block absolute -right-4 top-1/2 -translate-y-1/2 text-brand-gold z-10">
                    <i class="fa-solid fa-chevron-right"></i>
                </div>
            </div>
            <!-- Step 2 -->
            <div
                class="flex items-center p-4 border border-brand-border bg-brand-card rounded-md relative group p-8 border border border-brand-gold">
                <div
                    class="flex-shrink-0 w-12 h-12 border-2 border-brand-gold rounded-full flex items-center justify-center font-heading text-2xl text-brand-gold mr-4">
                    2</div>
                <div>
                    <h3 class="font-heading text-xl uppercase">Review</h3>
                    <p class="text-xs text-brand-gray uppercase">Our team will review your application carefully.</p>
                </div>
                <div class="ml-auto text-brand-gold/50"><i class="fa-solid fa-comments text-2xl"></i></div>
                <div class="hidden md:block absolute -right-4 top-1/2 -translate-y-1/2 text-brand-gold z-10">
                    <i class="fa-solid fa-chevron-right"></i>
                </div>
            </div>
            <!-- Step 3 -->
            <div
                class="flex items-center p-4 border border-brand-border bg-brand-card rounded-md relative group p-8 border border border-brand-gold">
                <div
                    class="flex-shrink-0 w-12 h-12 border-2 border-brand-gold rounded-full flex items-center justify-center font-heading text-2xl text-brand-gold mr-4">
                    3</div>
                <div>
                    <h3 class="font-heading text-xl uppercase">Welcome</h3>
                    <p class="text-xs text-brand-gray uppercase">Once approved you'll gain access to the movement.</p>
                </div>
                <div class="ml-auto text-brand-gold/50"><i class="fa-solid fa-medal text-2xl"></i></div>
            </div>
        </div>
    </section>
    <!-- END: Application Journey -->
    <!-- BEGIN: Application Form -->
    <section class="w-full p-4 mx-auto space-y-12 " id="form-section">
        <!-- Section 1: About You -->
        <div class="space-y-6 p-8 border border-brand-gold" data-purpose="form-step-1">
            <div class="flex items-start gap-4 mb-8">
                <div
                    class="bg-brand-gold text-black font-heading text-4xl w-14 h-14 flex items-center justify-center flex-shrink-0">
                    1</div>
                <div>
                    <h2 class="font-heading text-3xl uppercase leading-none">About You</h2>
                    <p class="text-brand-gray text-sm uppercase tracking-wider">Let's start with the basics.</p>
                </div>
            </div>
            <div class="grid md:grid-cols-3 gap-6">
                <div class="relative group">
                    <i class="fa-regular fa-user absolute left-4 top-1/2 -translate-y-1/2 text-brand-gold"></i>
                    <input
                        class="w-full h-[52px] pl-12 bg-transparent border border-brand-border focus:border-brand-gold focus:ring-0 text-sm transition-colors"
                        placeholder="Full Name *" type="text" />
                </div>
                <div class="relative group">
                    <i class="fa-regular fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-brand-gold"></i>
                    <input
                        class="w-full h-[52px] pl-12 bg-transparent border border-brand-border focus:border-brand-gold focus:ring-0 text-sm transition-colors"
                        placeholder="Email Address *" type="email" />
                </div>
                <div class="relative group">
                    <i class="fa-solid fa-phone absolute left-4 top-1/2 -translate-y-1/2 text-brand-gold"></i>
                    <input
                        class="w-full h-[52px] pl-12 bg-transparent border border-brand-border focus:border-brand-gold focus:ring-0 text-sm transition-colors"
                        placeholder="Phone Number *" type="tel" />
                </div>
                <div class="relative group">
                    <i class="fa-solid fa-earth-americas absolute left-4 top-1/2 -translate-y-1/2 text-brand-gold"></i>
                    <select
                        class="w-full h-[52px] pl-12 bg-transparent border border-brand-border focus:border-brand-gold focus:ring-0 text-sm appearance-none transition-colors">
                        <option value="">Country *</option>
                        <option value="US">United States</option>
                    </select>
                </div>
                <div class="relative group">
                    <i class="fa-solid fa-location-dot absolute left-4 top-1/2 -translate-y-1/2 text-brand-gold"></i>
                    <input
                        class="w-full h-[52px] pl-12 bg-transparent border border-brand-border focus:border-brand-gold focus:ring-0 text-sm transition-colors"
                        placeholder="City *" type="text" />
                </div>
                <div class="relative group">
                    <i class="fa-regular fa-calendar-days absolute left-4 top-1/2 -translate-y-1/2 text-brand-gold"></i>
                    <input
                        class="w-full h-[52px] pl-12 bg-transparent border border-brand-border focus:border-brand-gold focus:ring-0 text-sm transition-colors"
                        onfocus="(this.type='date')" placeholder="Date of Birth *" type="text" />
                </div>
                <div class="relative group">
                    <i class="fa-solid fa-venus-mars absolute left-4 top-1/2 -translate-y-1/2 text-brand-gold"></i>
                    <select
                        class="w-full h-[52px] pl-12 bg-transparent border border-brand-border focus:border-brand-gold focus:ring-0 text-sm appearance-none transition-colors">
                        <option value="">Gender *</option>
                        <option value="M">Male</option>
                        <option value="F">Female</option>
                    </select>
                </div>
                <div class="relative group">
                    <i class="fa-solid fa-briefcase absolute left-4 top-1/2 -translate-y-1/2 text-brand-gold"></i>
                    <input
                        class="w-full h-[52px] pl-12 bg-transparent border border-brand-border focus:border-brand-gold focus:ring-0 text-sm transition-colors"
                        placeholder="Occupation *" type="text" />
                </div>
                <div class="relative group">
                    <i class="fa-solid fa-volume-high absolute left-4 top-1/2 -translate-y-1/2 text-brand-gold"></i>
                    <select
                        class="w-full h-[52px] pl-12 bg-transparent border border-brand-border focus:border-brand-gold focus:ring-0 text-sm appearance-none transition-colors">
                        <option value="">How did you hear about us? *</option>
                        <option value="social">Social Media</option>
                    </select>
                </div>
            </div>
        </div>
        <!-- Section 2: Your Motivation -->
        <div class="space-y-6 p-8 border border-brand-gold" data-purpose="form-step-2">
            <div class="flex items-start gap-4 mb-8">
                <div
                    class="bg-brand-gold text-black font-heading text-4xl w-14 h-14 flex items-center justify-center flex-shrink-0">
                    2</div>
                <div>
                    <h2 class="font-heading text-3xl uppercase leading-none">Your Motivation</h2>
                    <p class="text-brand-gray text-sm uppercase tracking-wider">Help us understand what drives you.</p>
                </div>
            </div>
            <div class="grid md:grid-cols-2 gap-8">
                <div class="space-y-4">
                    <label class="block font-heading text-lg uppercase tracking-wide">Why do you want to join the
                        people framework?</label>
                    <textarea class="w-full bg-transparent border border-brand-border focus:border-brand-gold focus:ring-0 text-sm p-4"
                        placeholder="Share your purpose, passion... and what you hope to gain from the community." rows="4"></textarea>
                </div>
                <div class="space-y-6">
                    <div class="space-y-2">
                        <label class="block font-heading text-sm uppercase text-brand-gray tracking-widest">What areas
                            are you most interested in?</label>
                        <select
                            class="w-full h-[52px] px-4 bg-transparent border border-brand-border focus:border-brand-gold focus:ring-0 text-sm transition-colors">
                            <option>Select all that apply</option>
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="block font-heading text-sm uppercase text-brand-gray tracking-widest">What impact
                            do you hope to make?</label>
                        <select
                            class="w-full h-[52px] px-4 bg-transparent border border-brand-border focus:border-brand-gold focus:ring-0 text-sm transition-colors">
                            <option>Select an option</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
        <!-- Section 3: Your Commitment -->
        <div class="space-y-6 p-8 border border-brand-gold" data-purpose="form-step-3">
            <div class="flex items-start gap-4 mb-8">
                <div
                    class="bg-brand-gold text-black font-heading text-4xl w-14 h-14 flex items-center justify-center flex-shrink-0">
                    3</div>
                <div>
                    <h2 class="font-heading text-3xl uppercase leading-none">Your Commitment</h2>
                    <p class="text-brand-gray text-sm uppercase tracking-wider">We're building something that lasts.
                        Are you in?</p>
                </div>
            </div>
            <div class="grid md:grid-cols-2 gap-8">
                <div class="space-y-4">
                    <label class="block font-heading text-lg uppercase tracking-wide">What are you willing to
                        contribute to the community?</label>
                    <select
                        class="w-full h-[52px] px-4 bg-transparent border border-brand-border focus:border-brand-gold focus:ring-0 text-sm transition-colors">
                        <option>Select all that apply</option>
                    </select>
                </div>
                <div class="space-y-4">
                    <label class="block font-heading text-lg uppercase tracking-wide">How many hours per week can you
                        commit?</label>
                    <select
                        class="w-full h-[52px] px-4 bg-transparent border border-brand-border focus:border-brand-gold focus:ring-0 text-sm transition-colors">
                        <option>Select an option</option>
                    </select>
                </div>
            </div>
            <div class="flex flex-col md:flex-row justify-between items-center gap-6 pt-6">
                <label class="flex items-center gap-3 cursor-pointer group">
                    <input
                        class="w-5 h-5 rounded bg-transparent border-brand-border text-brand-gold focus:ring-brand-gold focus:ring-offset-0"
                        type="checkbox" />
                    <span class="text-sm text-brand-gray group-hover:text-white transition-colors uppercase">I agree to
                        uphold the principles and values of the people framework.</span>
                </label>
                <a class="text-brand-gold font-bold text-sm underline uppercase tracking-widest" href="#">Read
                    our principles.</a>
            </div>
        </div>
        <!-- Form Submission -->
        <div class="text-center pt-8 space-y-6">
            <button
                class="gold-glow inline-flex items-center gap-3 bg-brand-gold text-black font-heading text-2xl px-12 py-4 rounded-sm transition-all uppercase"
                type="submit">
                Submit Application <i class="fa-solid fa-chevron-right text-lg"></i>
            </button>
            <p class="text-brand-gray text-xs flex items-center justify-center gap-2">
                <i class="fa-solid fa-lock text-brand-gold"></i> Your information is secure and will never be shared
                with third parties.
            </p>
        </div>
    </section>
    <!-- END: Application Form -->
    <!-- BEGIN: Banner -->
    <section
        class="mt-24 bg-brand-card border border-brand-border p-4 flex flex-col md:flex-row items-center justify-between gap-6 overflow-hidden p-8 border border-brand-gold">
        <div class="flex items-center gap-6">
            <div class="h-20 w-32 relative overflow-hidden hidden sm:block">
                <img alt="Banner Visual" class="absolute inset-0 w-full h-full object-cover  brightness-50"
                    src="{{ asset('images/register.jpeg') }}" />
            </div>
            <div class="text-center md:text-left">
                <h3 class="font-heading text-2xl md:text-3xl leading-tight">THIS IS MORE THAN AN
                    APPLICATION.<br /><span class="text-brand-gold">IT'S A COMMITMENT TO A BETTER FUTURE.</span></h3>
            </div>
        </div>
        <a class="border-2 border-brand-gold px-8 py-3 font-heading text-xl uppercase bg-brand-gold text-black transition-all flex items-center gap-4"
            href="#">
            Start your journey today <i class="fa-solid fa-chevron-right text-sm"></i>
        </a>
    </section>
    <!-- END: Banner -->
</main>
