<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>About Us - The People Challenge</title>
    <!-- Tailwind CSS v3 CDN -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <!-- Font Import (Inter or similar for clean look) -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&amp;display=swap"
        rel="stylesheet" />
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brandGold: '#D4AF37', // Gold color from reference
                        brandDark: '#0A0A0A', // Dark background
                        brandGray: '#1A1A1A', // Secondary dark
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    <style data-purpose="custom-layout">
        body {
            background-color: #000;
            color: #fff;
        }

        .hero-gradient {
            background: linear-gradient(to bottom, rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.9));
        }

        .check-list-item::before {
            content: '✓';
            color: #D4AF37;
            margin-right: 0.5rem;
            font-weight: bold;
        }
    </style>
</head>

<body class="antialiased">
    <!-- BEGIN: Navigation -->
    <nav
        class="bg-black py-4 px-6 md:px-12 flex items-center justify-between border-b border-white/10 sticky top-0 z-50">
        <div class="flex items-center gap-2">
            <div class="flex flex-col leading-tight">
                <span class="text-white font-extrabold text-xl tracking-tight uppercase">The People</span>
                <span class="text-brandGold font-bold text-xl tracking-tight uppercase">Challenge</span>
            </div>
        </div>
        <div class="hidden md:flex items-center gap-8 text-sm font-semibold uppercase tracking-wider">
            <a class="hover:text-brandGold transition" href="#">Home</a>
            <a class="text-brandGold border-b-2 border-brandGold" href="#">About</a>
            <a class="hover:text-brandGold transition" href="#">Challenge</a>
            <a class="hover:text-brandGold transition" href="#">Training</a>
            <a class="hover:text-brandGold transition" href="#">Stories</a>
            <a class="hover:text-brandGold transition" href="#">Stewardship</a>
        </div>
        <div class="flex items-center gap-4">
            <a class="text-sm font-semibold uppercase border border-white/30 px-4 py-2 hover:bg-white/10 transition"
                href="#">Login</a>
            <a class="text-sm font-semibold uppercase bg-brandGold text-black px-4 py-2 hover:bg-yellow-500 transition"
                href="#">Join the Challenge</a>
        </div>
    </nav>
    <!-- END: Navigation -->
    <!-- BEGIN: HeroSection -->
    <section class="relative h-[80vh] min-h-[600px] flex items-center overflow-hidden">
        <!-- Hero Image Background -->
        <div class="absolute inset-0 z-0">
            <img alt="Group silhouette overlooking valley" class="w-full h-full object-cover"
                src="https://lh3.googleusercontent.com/aida-public/AB6AXuCEFO6eT4ZY5HsTx1i8qwb3fB3e_tcw8ku9sgOi8H9K-e79_CAaedPjSk3RjsFgjT88-QjT_S7dnZuLpe5yxkDNZS-uxNx8-B82cRE3tFPlsgbyMyy8MNmFofytRm57Z_WIhmJTAR1Bv-x7mJHIY1zfBSVOWtEQs26U02p1f6M6BUOUE3ZSuFXTqIeUhlW3aGahfkyYCSrh3ZRwzILuoN70WHoT0LA_mpx7Z5AL0LUFnnFgZUvP9X3ntZYibYJFZ4yapRk" />
            <div class="absolute inset-0 hero-gradient"></div>
        </div>
        <div class="container mx-auto px-6 md:px-12 relative z-10 pt-20">
            <div class="max-w-3xl">
                <span class="text-brandGold font-bold tracking-widest text-sm uppercase mb-4 block">About Us</span>
                <h1 class="text-4xl md:text-7xl font-extrabold leading-[1.1] mb-6">
                    WE ARE THE <br />
                    <span class="text-brandGold">PROTECTORS</span> <br />
                    OF THE PEOPLE
                </h1>
                <p class="text-lg md:text-xl text-gray-300 max-w-2xl leading-relaxed">
                    Every human life has value. Every child deserves protection. Every woman deserves safety, dignity,
                    and freedom. Every family deserves the opportunity to build a better future. We believe a society is
                    measured by how it protects its people, especially those who cannot protect themselves.
                </p>
            </div>
        </div>
    </section>
    <!-- END: HeroSection -->
    <!-- BEGIN: WhyWeExist -->
    <section class="bg-brandDark py-20 px-6 md:px-12 border-b border-white/10">
        <div class="container mx-auto grid grid-cols-1 lg:grid-cols-12 gap-12">
            <!-- Left Column: Intro -->
            <div class="lg:col-span-4">
                <h2 class="text-4xl font-extrabold text-brandGold mb-6 leading-tight">WHY <br />WE EXIST</h2>
                <div class="space-y-4 text-gray-300">
                    <p class="font-bold text-white">The People Challenge exists to develop builders and protectors.</p>
                    <ul class="space-y-2 list-none text-sm">
                        <li>People who see problems and create solutions.</li>
                        <li>People who mentor instead of manipulate.</li>
                        <li>People who unite instead of divide.</li>
                        <li>People who use their knowledge, creativity, labor, and character to strengthen families,
                            communities, and future generations.</li>
                    </ul>
                </div>
            </div>
            <!-- Right Column: Mission/Promise/Vision Grid -->
            <div class="lg:col-span-8 grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Our Mission -->
                <div class="flex flex-col items-center text-center">
                    <div class="mb-4 text-brandGold">
                        <svg class="w-12 h-12" fill="currentColor" viewbox="0 0 24 24">
                            <path d="M12 2L4.5 20.29l.71.71L12 18l6.79 3 .71-.71z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold uppercase mb-3">Our Mission</h3>
                    <p class="text-sm text-gray-400">To develop people who build lives of purpose and leave their
                        communities stronger than they found them.</p>
                </div>
                <!-- Our Promise -->
                <div class="flex flex-col items-center text-center">
                    <div class="mb-4 text-brandGold">
                        <svg class="w-12 h-12" fill="currentColor" viewbox="0 0 24 24">
                            <path
                                d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 10.99h7c-.53 4.12-3.28 7.79-7 8.94V12H5V6.3l7-3.11v8.8z">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold uppercase mb-3">Our Promise</h3>
                    <p class="text-sm text-gray-400">We will protect children. We will defend the vulnerable. We will
                        build stronger communities. We will leave a legacy of freedom, truth, and service.</p>
                </div>
                <!-- Our Vision -->
                <div class="flex flex-col items-center text-center">
                    <div class="mb-4 text-brandGold">
                        <svg class="w-12 h-12" fill="currentColor" viewbox="0 0 24 24">
                            <path
                                d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold uppercase mb-3">Our Vision</h3>
                    <p class="text-sm text-gray-400">A world where people come before profit, innovation serves
                        humanity, and every person is empowered to contribute their gifts for good.</p>
                </div>
            </div>
        </div>
    </section>
    <!-- END: WhyWeExist -->
    <!-- BEGIN: WhatWeBelieve -->
    <section class="bg-gray-100 py-16 px-6 md:px-12 text-black">
        <div class="container mx-auto">
            <h2 class="text-center text-3xl font-extrabold mb-12 uppercase tracking-wide">What We Believe</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-6">
                <!-- Item 1 -->
                <div class="flex flex-col items-center text-center">
                    <div class="text-brandGold mb-3">
                        <svg class="w-10 h-10" fill="currentColor" viewbox="0 0 24 24">
                            <path
                                d="M12 11.55C9.64 9.35 6.48 8 3 8v11c3.48 0 6.64 1.35 9 3.55 2.36-2.2 5.52-3.55 9-3.55V8c-3.48 0-6.64 1.35-9 3.55zM12 8c1.66 0 3-1.34 3-3s-1.34-3-3-3-3 1.34-3 3 1.34 3 3 3z">
                            </path>
                        </svg>
                    </div>
                    <h4 class="font-bold text-xs uppercase mb-1">Truth</h4>
                    <p class="text-[10px] text-gray-600 leading-tight">is the foundation of trust.</p>
                </div>
                <!-- Item 2 -->
                <div class="flex flex-col items-center text-center">
                    <div class="text-brandGold mb-3">
                        <svg class="w-10 h-10" fill="currentColor" viewbox="0 0 24 24">
                            <path
                                d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z">
                            </path>
                        </svg>
                    </div>
                    <h4 class="font-bold text-xs uppercase mb-1">Responsibility</h4>
                    <p class="text-[10px] text-gray-600 leading-tight">creates freedom.</p>
                </div>
                <!-- Item 3 -->
                <div class="flex flex-col items-center text-center">
                    <div class="text-brandGold mb-3">
                        <svg class="w-10 h-10" fill="currentColor" viewbox="0 0 24 24">
                            <path
                                d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z">
                            </path>
                        </svg>
                    </div>
                    <h4 class="font-bold text-xs uppercase mb-1">Service</h4>
                    <p class="text-[10px] text-gray-600 leading-tight">creates stronger communities.</p>
                </div>
                <!-- Item 4 -->
                <div class="flex flex-col items-center text-center">
                    <div class="text-brandGold mb-3">
                        <svg class="w-10 h-10" fill="currentColor" viewbox="0 0 24 24">
                            <path
                                d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zM7 9c0-2.76 2.24-5 5-5s5 2.24 5 5c0 2.88-2.88 7.19-5 9.88C9.92 16.21 7 11.85 7 9z">
                            </path>
                        </svg>
                    </div>
                    <h4 class="font-bold text-xs uppercase mb-1">Innovation</h4>
                    <p class="text-[10px] text-gray-600 leading-tight">should improve people's lives.</p>
                </div>
                <!-- Item 5 -->
                <div class="flex flex-col items-center text-center">
                    <div class="text-brandGold mb-3">
                        <svg class="w-10 h-10" fill="currentColor" viewbox="0 0 24 24">
                            <path d="M5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82zM12 3L1 9l11 6 9-4.91V17h2V9L12 3z">
                            </path>
                        </svg>
                    </div>
                    <h4 class="font-bold text-xs uppercase mb-1">Education</h4>
                    <p class="text-[10px] text-gray-600 leading-tight">develops wisdom, creativity, and character.</p>
                </div>
                <!-- Item 6 -->
                <div class="flex flex-col items-center text-center">
                    <div class="text-brandGold mb-3">
                        <svg class="w-10 h-10" fill="currentColor" viewbox="0 0 24 24">
                            <path
                                d="M10.5 13H8V9H5v6h14V9h-3v4h-2.5V9h-3v4zM12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2z">
                            </path>
                        </svg>
                    </div>
                    <h4 class="font-bold text-xs uppercase mb-1">Science &amp; Health</h4>
                    <p class="text-[10px] text-gray-600 leading-tight">advance well-being through discovery, clean
                        food, and water.</p>
                </div>
                <!-- Item 7 -->
                <div class="flex flex-col items-center text-center">
                    <div class="text-brandGold mb-3">
                        <svg class="w-10 h-10" fill="currentColor" viewbox="0 0 24 24">
                            <path
                                d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z">
                            </path>
                        </svg>
                    </div>
                    <h4 class="font-bold text-xs uppercase mb-1">Leadership</h4>
                    <p class="text-[10px] text-gray-600 leading-tight">is earned through service, integrity, and
                        action.</p>
                </div>
            </div>
        </div>
    </section>
    <!-- END: WhatWeBelieve -->
    <!-- BEGIN: WhoWeAreBuilding -->
    <section class="bg-brandDark py-16 px-6 md:px-12">
        <div class="container mx-auto">
            <h2 class="text-center text-3xl font-extrabold mb-12 uppercase tracking-wide">Who We Are Building</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-4">
                <!-- Person 1 -->
                <div class="flex flex-col items-center text-center">
                    <div class="w-24 h-24 rounded-full overflow-hidden mb-4 border-2 border-brandGold">
                        <img alt="Protector of Children" class="w-full h-full object-cover"
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuDd1OQb-U15n_nzzxg1EFgkv6w9W2eBFIvYvUSkMwU0BNpDg75WqO5u0fuKm9MvstzadMFyvDK1PANPW9Cxet0aBCxcEu-IDU76XCf3tegvl8gK7X5_hOgbAPPYWU9Qg5JMf79WSBDIlPNtCLFuwWBz66FbdWmC8fZtJmun-BPq1LFWDxZX_a9oRaW2y89rxULqzjS_8UUTNftJgIWNngaNVlUmCGu1hI7mk_Mo1y4TYg4hH4ooBA--bQ" />
                    </div>
                    <h4 class="font-bold text-[10px] uppercase text-brandGold mb-2">Protectors of Children</h4>
                    <p class="text-[9px] text-gray-400">We stand for their safety, their future, and their God-given
                        potential.</p>
                </div>
                <!-- Person 2 -->
                <div class="flex flex-col items-center text-center">
                    <div class="w-24 h-24 rounded-full overflow-hidden mb-4 border-2 border-brandGold">
                        <img alt="Respectors of Women" class="w-full h-full object-cover"
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuCre7fIk7yBRJga5Y_TOuEVZ35I2vUH0W7m10tbCTbzKmIfGWZxI9DF9OMRYm8bSuIbfgQsYbZBEv_lqrwsN1_bY1hgnYQLtCAFVXJYALroRroSLVR_ISzmHRrp_1OI4xooXCy8PuSkJBGr7OZ_hTjtoZ0SbjgDRJjSi-3mq8HRnVPF4ZnNWMiioMKS8tGGXsX14wQpXPxRPJuDFZWXlv6fm1f5V5XcFQaey7dNCoHeXvvzFQslBPs5bQ" />
                    </div>
                    <h4 class="font-bold text-[10px] uppercase text-brandGold mb-2">Respectors of Women</h4>
                    <p class="text-[9px] text-gray-400">We stand for dignity, freedom, and equality for every woman.
                    </p>
                </div>
                <!-- Person 3 -->
                <div class="flex flex-col items-center text-center">
                    <div class="w-24 h-24 rounded-full overflow-hidden mb-4 border-2 border-brandGold">
                        <img alt="Protectors of Families" class="w-full h-full object-cover"
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuC2967ics7-opqkSlkfYHuNDkd9NuO9s71CX17k8jXwFYP6UevtDXYZIKMwR7ho7pjYntwJeasm1pMtZlDA_eg7uCsTb5NeJmlfTmVnNHYjtilPrtcPi__JNDulEux6jgWLoIif5uUJ7D17hZkwk5IdKZxaiPiZl-QAvb_8BRrRwK3VvscgROSULBQAuUBZWrU96kGdqjsBAbsLMzoHo_02_C1psABqssIDFU5bL8XINvjPIg04Jc1vDw" />
                    </div>
                    <h4 class="font-bold text-[10px] uppercase text-brandGold mb-2">Protectors of Families</h4>
                    <p class="text-[9px] text-gray-400">We strengthen families because strong families build strong
                        nations.</p>
                </div>
                <!-- Person 4 -->
                <div class="flex flex-col items-center text-center">
                    <div class="w-24 h-24 rounded-full overflow-hidden mb-4 border-2 border-brandGold">
                        <img alt="Protectors of Communities" class="w-full h-full object-cover"
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuCl79ONbqAC5chrVjPkKWutHovvGcM5jPNzuMDyw-0tzLMxUqFoTEdKEkKtaGncF84dpSAUHvlsVOVO6CpERJGNCpt9aV2aMPVDgZy8aSCtYMeiRM9BpWRcihkvbw_NX42njB_jeAClt_HT398c4uMyaKeQgEL6UCBfzw6MTr8koaUeXOy7t6BLMqd-hAKsiBxwP64YY6d-kt1-7AX4w5uq3X-_ig7Kk-yt0OLZTOgo3MBNhiPBGNJc0Q" />
                    </div>
                    <h4 class="font-bold text-[10px] uppercase text-brandGold mb-2">Protectors of Communities</h4>
                    <p class="text-[9px] text-gray-400">We unite, serve, and uplift one another through action.</p>
                </div>
                <!-- Person 5 -->
                <div class="flex flex-col items-center text-center">
                    <div class="w-24 h-24 rounded-full overflow-hidden mb-4 border-2 border-brandGold">
                        <img alt="Protectors of Truth" class="w-full h-full object-cover"
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuDHn56xxBpv_t7L3yxsmXcRdRzPAeyQkU-1SaAnG2xi4M48KAE9mt9U1uQx8PGe2SV4BqSoOtrxOCnK5me2UEczS6zxyoZxh0YaRmClHOs2lJEtadyl8IdGaoqbiujU8tcaQQGy9vqLJep8jE1Lsi9Zy3DUTap5LNMCXgfLGH3XXD5YWmLqm1drbWJQv8rhz2p2CgZg_vOl98ZvA5qUQqb9D0WKjExqAl3xCyuogaPHidYGaMHBdlHbxA" />
                    </div>
                    <h4 class="font-bold text-[10px] uppercase text-brandGold mb-2">Protectors of Truth</h4>
                    <p class="text-[9px] text-gray-400">We stand for honesty, transparency, and what is right.</p>
                </div>
                <!-- Person 6 -->
                <div class="flex flex-col items-center text-center">
                    <div class="w-24 h-24 rounded-full overflow-hidden mb-4 border-2 border-brandGold">
                        <img alt="Protectors of Freedom" class="w-full h-full object-cover"
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuAVbSJV6fscJpnqxn_SnOKzJ6eRkifalvJMdCVFoRrN7p5mfAm9mD1ExYYaqlZe5pF3Z28ywJPdnbUJ_ibjew4t4zSdZkK5c0pjUaLZ_T_-mG-dzAd18br0Is1lzh5CosDZrmayfqNQ_FDCsf2ItFC4WQHPv8UyqQJVdWktw6U2SZlbGU2KWyuSWrTB-u8hHduWpgAOg9AycW0w6xW4Umvwajm65fml-6P2PefpBNI5iM9OzerG3AAHog" />
                    </div>
                    <h4 class="font-bold text-[10px] uppercase text-brandGold mb-2">Protectors of Freedom</h4>
                    <p class="text-[9px] text-gray-400">We defend rights, personal liberty, and the power to choose.
                    </p>
                </div>
                <!-- Person 7 -->
                <div class="flex flex-col items-center text-center">
                    <div class="w-24 h-24 rounded-full overflow-hidden mb-4 border-2 border-brandGold">
                        <img alt="Protectors of Our World" class="w-full h-full object-cover"
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuB9wT2mJ7aZCy94rStcG7I042ZuENoNP7JLwAI_vVGGEjaCS4l0YSUQBTbzfslw911oGMNgdyCAD2F2ZuJ2aecMG-Mo39wn38nKlvPTOmdwLwEEpnXLEocB7phRlxEm1cWU8BQD-3yhFzF6O9XPgBvEI7BjrOvVptPy1WCDBWsbC0iheXUienxb7OJSEfmGdA3ZIrZ1lCDE_Yv-ooV62Tqxv6tIuGE4qqt-3D7XTFiBUb9GxIiMj7V16g" />
                    </div>
                    <h4 class="font-bold text-[10px] uppercase text-brandGold mb-2">Protectors of Our World</h4>
                    <p class="text-[9px] text-gray-400">We protect the land, water, and resources entrusted to future
                        generations.</p>
                </div>
            </div>
        </div>
    </section>
    <!-- END: WhoWeAreBuilding -->
    <!-- BEGIN: HowWeBuild -->
    <section class="bg-white text-black py-0 flex flex-col md:flex-row overflow-hidden">
        <!-- Left Side: Process -->
        <div class="md:w-1/2 p-12 bg-white flex flex-col justify-center">
            <h3 class="text-3xl font-extrabold mb-10 uppercase tracking-wide">How We Build</h3>
            <div class="flex items-center gap-4 mb-8">
                <!-- Step 1 -->
                <div class="flex-1 text-center">
                    <div
                        class="bg-brandGold text-white w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                            <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" stroke-linecap="round"
                                stroke-linejoin="round" stroke-width="2"></path>
                        </svg>
                    </div>
                    <p class="font-bold text-[10px]">1. DISCOVER</p>
                    <p class="text-[8px] text-gray-500">Self-discovery, strengths, and areas for growth.</p>
                </div>
                <div class="text-gray-300">→</div>
                <!-- Step 2 -->
                <div class="flex-1 text-center">
                    <div
                        class="bg-brandGold text-white w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                            <path
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                        </svg>
                    </div>
                    <p class="font-bold text-[10px]">2. LEARN</p>
                    <p class="text-[8px] text-gray-500">Receive training and mentorship.</p>
                </div>
                <div class="text-gray-300">→</div>
                <!-- Step 3 -->
                <div class="flex-1 text-center">
                    <div
                        class="bg-brandGold text-white w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                            <path
                                d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                            <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2"></path>
                        </svg>
                    </div>
                    <p class="font-bold text-[10px]">3. ACT</p>
                    <p class="text-[8px] text-gray-500">Join teams and complete real projects.</p>
                </div>
                <div class="text-gray-300">→</div>
                <!-- Step 4 -->
                <div class="flex-1 text-center">
                    <div
                        class="bg-brandGold text-white w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                            <path
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                        </svg>
                    </div>
                    <p class="font-bold text-[10px]">4. IMPACT</p>
                    <p class="text-[8px] text-gray-500">Measure impact and transform communities.</p>
                </div>
            </div>
            <div class="border-2 border-brandGold/20 p-4 text-center rounded-lg">
                <p class="text-sm font-bold text-gray-800">Transformation is demonstrated through action.</p>
                <p class="text-brandGold font-extrabold text-lg uppercase tracking-tight">WE DON'T JUST TALK ABOUT
                    CHANGE. WE BUILD IT.</p>
            </div>
        </div>
        <!-- Right Side: Future Vision -->
        <div class="md:w-1/2 relative bg-black text-white p-12">
            <!-- Background Overlay (City Skyline implied by dark tint over image) -->
            <div class="absolute inset-0 opacity-40">
                <img alt="City Skyline" class="w-full h-full object-cover"
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuC2XPyMeZFb1JkiWIPBEZANnbWn-5B3Um019PGc0AzXaF0V1o8Zbpe7UljeuDPKxr8c7_4JyKL4hIUv5KbCUSe2vlBYnxwow4D-6bHd-R4XSHEKcbihpcGJnMhz78AvVZOlSExhvQCnTBJi-NRn2zC6T_ltauv_7rFV87Pfu_PrNnYXp2fM-pp7jW7oEnfwEeTdHBT-GiyvdiiCwEfUtcKDxYg6bGRKfox2bqX31Db0hMqlOqDV2A5nwg" />
            </div>
            <div class="relative z-10">
                <h3
                    class="text-2xl font-extrabold mb-8 uppercase tracking-widest text-white border-b-2 border-brandGold inline-block pb-1">
                    The Future We See</h3>
                <ul class="space-y-3 text-sm font-medium">
                    <li class="check-list-item">Communities where neighbors know one another.</li>
                    <li class="check-list-item">Children who grow up surrounded by mentors.</li>
                    <li class="check-list-item">Innovation that serves humanity.</li>
                    <li class="check-list-item">People using their gifts to create opportunity.</li>
                    <li class="check-list-item">Families that are strengthened.</li>
                    <li class="check-list-item">Knowledge that is shared freely.</li>
                    <li class="check-list-item">Service that is honored.</li>
                    <li class="check-list-item">Leadership that means responsibility.</li>
                    <li class="check-list-item">Generations that leave the world better than they received it.</li>
                </ul>
            </div>
        </div>
    </section>
    <!-- END: HowWeBuild -->
    <!-- BEGIN: CallToAction -->
    <section class="bg-gray-100 py-20 px-6 md:px-12 text-black">
        <div class="container mx-auto grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <!-- Left side: Movement info -->
            <div>
                <h2 class="text-3xl font-extrabold mb-4 uppercase tracking-wide">Be Part of the Movement</h2>
                <p class="text-gray-600 mb-8 max-w-lg">This is more than a challenge. This is a movement to protect
                    people, build communities, and create a better world together.</p>
                <div class="grid grid-cols-4 gap-4">
                    <div class="text-center">
                        <div class="text-brandGold mb-2 mx-auto">
                            <svg class="w-8 h-8 mx-auto" fill="currentColor" viewbox="0 0 24 24">
                                <path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3z"></path>
                            </svg>
                        </div>
                        <p class="font-bold text-[10px] uppercase">Learn</p>
                        <p class="text-[9px] text-gray-500">New Skills</p>
                    </div>
                    <div class="text-center">
                        <div class="text-brandGold mb-2 mx-auto">
                            <svg class="w-8 h-8 mx-auto" fill="currentColor" viewbox="0 0 24 24">
                                <path
                                    d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z">
                                </path>
                            </svg>
                        </div>
                        <p class="font-bold text-[10px] uppercase">Mentor</p>
                        <p class="text-[9px] text-gray-500">Others</p>
                    </div>
                    <div class="text-center">
                        <div class="text-brandGold mb-2 mx-auto">
                            <svg class="w-8 h-8 mx-auto" fill="currentColor" viewbox="0 0 24 24">
                                <path
                                    d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z">
                                </path>
                            </svg>
                        </div>
                        <p class="font-bold text-[10px] uppercase">Serve</p>
                        <p class="text-[9px] text-gray-500">Your Community</p>
                    </div>
                    <div class="text-center">
                        <div class="text-brandGold mb-2 mx-auto">
                            <svg class="w-8 h-8 mx-auto" fill="currentColor" viewbox="0 0 24 24">
                                <path d="M12 2L4.5 20.29l.71.71L12 18l6.79 3 .71-.71z"></path>
                            </svg>
                        </div>
                        <p class="font-bold text-[10px] uppercase">Build</p>
                        <p class="text-[9px] text-gray-500">The Future</p>
                    </div>
                </div>
            </div>
            <!-- Right side: CTA card -->
            <div class="bg-black text-white p-10 rounded-lg relative shadow-2xl">
                <h3 class="text-3xl font-extrabold mb-8 uppercase leading-tight">
                    The Future <br />
                    Is Built By <br />
                    <span class="text-brandGold">The People.</span>
                </h3>
                <a class="bg-brandGold text-black font-bold py-4 px-8 flex items-center justify-between uppercase hover:bg-yellow-500 transition"
                    href="#">
                    Join The Challenge Today
                    <span>→</span>
                </a>
            </div>
        </div>
    </section>
    <!-- END: CallToAction -->
    <!-- BEGIN: Footer -->
    <footer class="bg-black text-white border-t border-white/10">
        <!-- Impact Stats Bar -->
        <div class="border-b border-white/10 py-10 px-6 md:px-12">
            <div class="container mx-auto grid grid-cols-2 md:grid-cols-5 gap-8">
                <div class="flex flex-col items-center">
                    <div class="text-brandGold mb-2"><svg class="w-8 h-8" fill="currentColor" viewbox="0 0 24 24">
                            <path
                                d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z">
                            </path>
                        </svg></div>
                    <span class="text-2xl font-extrabold">50,000+</span>
                    <span class="text-[10px] uppercase text-gray-500 font-bold">Lives Impacted</span>
                </div>
                <div class="flex flex-col items-center">
                    <div class="text-brandGold mb-2"><svg class="w-8 h-8" fill="currentColor" viewbox="0 0 24 24">
                            <path
                                d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z">
                            </path>
                        </svg></div>
                    <span class="text-2xl font-extrabold">120+</span>
                    <span class="text-[10px] uppercase text-gray-500 font-bold">Countries Reached</span>
                </div>
                <div class="flex flex-col items-center">
                    <div class="text-brandGold mb-2"><svg class="w-8 h-8" fill="currentColor" viewbox="0 0 24 24">
                            <path d="M12 2L4.5 20.29l.71.71L12 18l6.79 3 .71-.71z"></path>
                        </svg></div>
                    <span class="text-2xl font-extrabold">8,500+</span>
                    <span class="text-[10px] uppercase text-gray-500 font-bold">Projects Completed</span>
                </div>
                <div class="flex flex-col items-center">
                    <div class="text-brandGold mb-2"><svg class="w-8 h-8" fill="currentColor" viewbox="0 0 24 24">
                            <path
                                d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8z">
                            </path>
                            <path d="M12.5 7H11v6l5.25 3.15.75-1.23-4.5-2.67z"></path>
                        </svg></div>
                    <span class="text-2xl font-extrabold">2M+</span>
                    <span class="text-[10px] uppercase text-gray-500 font-bold">Volunteer Hours</span>
                </div>
                <div class="flex flex-col items-center">
                    <div class="text-brandGold mb-2"><svg class="w-8 h-8" fill="currentColor" viewbox="0 0 24 24">
                            <path
                                d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z">
                            </path>
                        </svg></div>
                    <span class="text-2xl font-extrabold">200,000+</span>
                    <span class="text-[10px] uppercase text-gray-500 font-bold">Leaders Developed</span>
                </div>
            </div>
        </div>
        <!-- Main Footer Links -->
        <div class="py-16 px-6 md:px-12">
            <div class="container mx-auto grid grid-cols-1 md:grid-cols-5 gap-12">
                <!-- Logo & Tagline -->
                <div class="md:col-span-1">
                    <div class="flex flex-col mb-4">
                        <span class="text-white font-extrabold text-xl tracking-tight uppercase leading-tight">The
                            People</span>
                        <span
                            class="text-brandGold font-bold text-xl tracking-tight uppercase leading-tight">Challenge</span>
                    </div>
                    <p class="text-[10px] text-gray-500 leading-relaxed">
                        A global movement of builders, leaders, and learners committed to creating a better world
                        through truth, responsibility, service, and action.
                    </p>
                </div>
                <!-- Navigation -->
                <div>
                    <h4 class="font-bold text-[11px] uppercase mb-4 tracking-widest">Navigation</h4>
                    <ul class="text-[10px] space-y-2 text-gray-400">
                        <li><a class="hover:text-brandGold" href="#">Home</a></li>
                        <li><a class="hover:text-brandGold" href="#">About</a></li>
                        <li><a class="hover:text-brandGold" href="#">Challenge</a></li>
                        <li><a class="hover:text-brandGold" href="#">Training</a></li>
                        <li><a class="hover:text-brandGold" href="#">Stories</a></li>
                        <li><a class="hover:text-brandGold" href="#">Stewardship</a></li>
                    </ul>
                </div>
                <!-- Resources -->
                <div>
                    <h4 class="font-bold text-[11px] uppercase mb-4 tracking-widest">Resources</h4>
                    <ul class="text-[10px] space-y-2 text-gray-400">
                        <li><a class="hover:text-brandGold" href="#">Our Mission</a></li>
                        <li><a class="hover:text-brandGold" href="#">FAQ</a></li>
                        <li><a class="hover:text-brandGold" href="#">Blog</a></li>
                        <li><a class="hover:text-brandGold" href="#">Media Kit</a></li>
                        <li><a class="hover:text-brandGold" href="#">Contact Us</a></li>
                    </ul>
                </div>
                <!-- Get Involved -->
                <div>
                    <h4 class="font-bold text-[11px] uppercase mb-4 tracking-widest">Get Involved</h4>
                    <ul class="text-[10px] space-y-2 text-gray-400">
                        <li><a class="hover:text-brandGold" href="#">Join the Challenge</a></li>
                        <li><a class="hover:text-brandGold" href="#">Become a Mentor</a></li>
                        <li><a class="hover:text-brandGold" href="#">Partner With Us</a></li>
                        <li><a class="hover:text-brandGold" href="#">Donate</a></li>
                        <li><a class="hover:text-brandGold" href="#">Volunteer</a></li>
                    </ul>
                </div>
                <!-- Social & Newsletter -->
                <div>
                    <h4 class="font-bold text-[11px] uppercase mb-4 tracking-widest">Connect With Us</h4>
                    <div class="flex gap-4 mb-6">
                        <a class="text-gray-400 hover:text-white" href="#"><svg class="w-5 h-5"
                                fill="currentColor" viewbox="0 0 24 24">
                                <path
                                    d="M12 2.04c-5.5 0-9.96 4.47-9.96 9.96 0 4.42 2.86 8.17 6.82 9.5.5.09.68-.22.68-.48 0-.24-.01-.86-.01-1.69-2.77.6-3.36-1.34-3.36-1.34-.45-1.15-1.11-1.46-1.11-1.46-.91-.62.07-.61.07-.61 1 .07 1.53 1.03 1.53 1.03.89 1.52 2.34 1.08 2.91.83.09-.65.35-1.08.63-1.33-2.22-.25-4.55-1.11-4.55-4.94 0-1.09.39-1.98 1.03-2.68-.1-.25-.45-1.27.1-2.64 0 0 .84-.27 2.75 1.02.8-.22 1.65-.33 2.5-.33.85 0 1.7.11 2.5.33 1.91-1.29 2.75-1.02 2.75-1.02.55 1.37.2 2.39.1 2.64.64.7 1.03 1.59 1.03 2.68 0 3.84-2.34 4.68-4.57 4.93.36.31.68.92.68 1.85 0 1.34-.01 2.42-.01 2.75 0 .27.18.58.69.48 3.96-1.34 6.81-5.09 6.81-9.51 0-5.49-4.47-9.96-9.96-9.96z">
                                </path>
                            </svg></a>
                        <a class="text-gray-400 hover:text-white" href="#"><svg class="w-5 h-5"
                                fill="currentColor" viewbox="0 0 24 24">
                                <path
                                    d="M21.58 7.19c-.23-.86-.91-1.54-1.77-1.77C18.25 5 12 5 12 5s-6.25 0-7.81.42c-.86.23-1.54.91-1.77 1.77C2 8.75 2 12 2 12s0 3.25.42 4.81c.23.86.91 1.54 1.77 1.77C5.75 19 12 19 12 19s6.25 0 7.81-.42c.86-.23 1.54-.91 1.77-1.77.42-1.56.42-4.81.42-4.81s0-3.25-.42-4.81zM9.99 14.99V9.01L15.21 12l-5.22 2.99z">
                                </path>
                            </svg></a>
                        <a class="text-gray-400 hover:text-white" href="#"><svg class="w-5 h-5"
                                fill="currentColor" viewbox="0 0 24 24">
                                <path
                                    d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.32 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.79M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z">
                                </path>
                            </svg></a>
                        <a class="text-gray-400 hover:text-white" href="#"><svg class="w-5 h-5"
                                fill="currentColor" viewbox="0 0 24 24">
                                <path
                                    d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231 5.45-6.231zm-1.161 17.52h1.833L7.084 4.126H5.117L17.083 19.77z">
                                </path>
                            </svg></a>
                    </div>
                    <p class="text-[9px] text-gray-500 mb-2">Subscribe to our newsletter for updates on stories,
                        events, and impact.</p>
                    <div class="flex">
                        <input
                            class="bg-gray-900 border-none text-[10px] flex-1 py-2 focus:ring-1 focus:ring-brandGold"
                            placeholder="Enter your email" type="email" />
                        <button
                            class="bg-brandGold text-black font-bold text-[10px] px-4 py-2 uppercase hover:bg-yellow-500 transition">Subscribe</button>
                    </div>
                </div>
            </div>
        </div>
        <!-- Copyright Bar -->
        <div
            class="border-t border-white/10 py-6 px-6 md:px-12 flex flex-col md:flex-row items-center justify-between">
            <p class="text-[9px] text-gray-500">© 2025 The People Challenge. All Rights Reserved.</p>
            <div class="flex gap-6 text-[9px] text-gray-500 mt-4 md:mt-0">
                <a class="hover:text-white" href="#">Privacy Policy</a>
                <span>|</span>
                <a class="hover:text-white" href="#">Terms of Use</a>
            </div>
            <p class="text-[9px] font-medium tracking-tight mt-4 md:mt-0 italic">Together, we protect. Together, we
                build. Together, we leave a legacy.</p>
        </div>
    </footer>
    <!-- END: Footer -->
</body>

</html>
