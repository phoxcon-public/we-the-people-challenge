   <main class="flex-1 flex flex-col bg-dark-main overflow-y-auto">
       <!-- BEGIN: TopHeader -->
       <header
           class="h-16 flex items-center justify-between px-6 bg-brand-dark/50 backdrop-blur-sm border-b border-slate-800 sticky top-0 z-10">
           <div class="text-xl font-bold text-gold uppercase tracking-widest">Admin Panel</div>
           <div class="flex-1 max-w-xl mx-8">
               <div class="relative">
                   <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-500">
                       <svg class="h-4 w-4" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                           <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" stroke-linecap="round"
                               stroke-linejoin="round" stroke-width="2"></path>
                       </svg>
                   </span>
                   <input
                       class="block w-full pl-10 pr-3 py-2 border border-slate-700 rounded-md bg-slate-900 text-sm placeholder-slate-500 focus:outline-none focus:ring-1 focus:ring-gold focus:border-gold"
                       placeholder="Search media, ideas, people, music, videos..." type="text" />
               </div>
           </div>
           <div class="flex items-center space-x-6">
               <div class="relative">
                   <svg class="w-6 h-6 text-slate-400 cursor-pointer" fill="none" stroke="currentColor"
                       viewbox="0 0 24 24">
                       <path
                           d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"
                           stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                   </svg>
                   <span
                       class="absolute -top-1 -right-1 block h-4 w-4 bg-red-500 border-2 border-brand-dark rounded-full flex items-center justify-center text-[10px] font-bold">3</span>
               </div>
               <svg class="w-6 h-6 text-slate-400 cursor-pointer" fill="none" stroke="currentColor"
                   viewbox="0 0 24 24">
                   <path
                       d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"
                       stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
               </svg>
               <svg class="w-6 h-6 text-slate-400 cursor-pointer" fill="none" stroke="currentColor"
                   viewbox="0 0 24 24">
                   <path
                       d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                       stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
               </svg>
               <div class="flex items-center space-x-3 border-l border-slate-700 pl-6">
                   <div class="text-right">
                       <p class="text-sm font-bold text-white">Admin User</p>
                       <p class="text-[10px] text-slate-500 uppercase tracking-tighter">Super Administrator</p>
                   </div>
                   <img alt="Admin Avatar" class="h-10 w-10 rounded-full border border-gold"
                       src="https://lh3.googleusercontent.com/aida-public/AB6AXuAEugkCCEBisMynTh7tdy5WWW_ES5sa4RHkFLMl_Mw0dG3NOi1wV_sg5hOkMgXFF3e5eF1NwKxOkZ_AGuR3bSGyDtoZg__Z203dUn3dmMzkYuiJEyLzYNFhthvObHsagwrZfDf2oTLziaKtJg9AwGRV-ohfC4luVY4cyo76-OUkaE_QAcpt303O31ECEpYGqdpGMEwF_hsRVLsuqGyPbAYxMrmpl5-hYwa0lKMHT1TO5MqxoCFYzGtCwA" />
                   <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                       <path d="M19 9l-7 7-7-7" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                       </path>
                   </svg>
               </div>
           </div>
       </header>
       <!-- END: TopHeader -->
       <!-- BEGIN: HeroBanner -->
       <section class="p-6">
           <div class="relative h-48 rounded-xl overflow-hidden shadow-2xl group border border-slate-800">
               <img alt="Community Media Center Banner"
                   class="w-full h-full object-cover opacity-60 group-hover:scale-105 transition-transform duration-700"
                   src="https://lh3.googleusercontent.com/aida-public/AB6AXuBWJgQ0mQ2x-SuSFS4FD_itvvkT3d_yI--Ld1bs9j1HNk6zb1fYLTLPCfaZN3yy_qgLtXeNKxTq9QdxHlKjqLvSAKtnKUcCdswQSuSsSZEu3S-x5Q2NRhaekN-e0-ib2IoakPnseUrC0WH3xouFAnpLxzJgnhtFo1_lGu85qHdSn0fo-9jrGnoR147qnoycYGanXcrGF0fBkzix-JQr0AQRV4JLscQLzKVK1_OqyLFuzOJnQaLa9LLwAVMdK3fb8s0fTIE" />
               <div
                   class="absolute inset-0 bg-gradient-to-r from-slate-950 via-slate-950/80 to-transparent flex flex-col justify-center px-12">
                   <div class="flex items-center space-x-4 mb-2">
                       <div class="bg-gold p-1 rounded-sm">
                           <svg class="w-6 h-6 text-black" fill="currentColor" viewbox="0 0 24 24">
                               <path
                                   d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5s-3 1.34-3 3 1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z">
                               </path>
                           </svg>
                       </div>
                       <h1 class="text-3xl font-bold tracking-tighter uppercase text-white">Community Media Center
                       </h1>
                   </div>
                   <p class="text-gold font-bold text-lg mb-1">Create. Collaborate. Share. Transform.</p>
                   <p class="text-sm text-slate-300 max-w-lg">Empowering creators and leaders to build content
                       that educates, inspires, and transforms communities.</p>
               </div>
           </div>
       </section>
       <!-- END: HeroBanner -->
       <!-- BEGIN: StatisticsGrid -->
       <section class="px-6 grid grid-cols-6 gap-4">
           <!-- Stat Card 1 -->
           <div class="bg-dark-card p-4 rounded-lg border border-slate-800 flex items-center space-x-4">
               <div class="p-3 rounded-lg bg-purple-500/20 text-purple-400">
                   <svg class="w-8 h-8" fill="currentColor" viewbox="0 0 24 24">
                       <path
                           d="M21 3H3c-1.11 0-2 .89-2 2v14c0 1.1.89 2 2 2h18c1.1 0 2-.9 2-2V5c0-1.11-.9-2-2-2zm-9 12V9l5 3-5 3z">
                       </path>
                   </svg>
               </div>
               <div>
                   <p class="text-[10px] font-bold text-slate-500 uppercase">Video Created</p>
                   <p class="text-2xl font-bold text-white">4582</p>
                   <p class="text-[10px] text-green-500 font-bold">+24 this month</p>
               </div>
           </div>
           <!-- Stat Card 2 -->
           <div class="bg-dark-card p-4 rounded-lg border border-slate-800 flex items-center space-x-4">
               <div class="p-3 rounded-lg bg-pink-500/20 text-pink-400">
                   <svg class="w-8 h-8" fill="currentColor" viewbox="0 0 24 24">
                       <path d="M12 3v10.55c-.59-.34-1.27-.55-2-.55-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4V7h4V3h-6z">
                       </path>
                   </svg>
               </div>
               <div>
                   <p class="text-[10px] font-bold text-slate-500 uppercase">Songs Uploaded</p>
                   <p class="text-2xl font-bold text-white">1842</p>
                   <p class="text-[10px] text-green-500 font-bold">+18 this month</p>
               </div>
           </div>
           <!-- Stat Card 3 -->
           <div class="bg-dark-card p-4 rounded-lg border border-slate-800 flex items-center space-x-4">
               <div class="p-3 rounded-lg bg-yellow-500/20 text-yellow-400">
                   <svg class="w-8 h-8" fill="currentColor" viewbox="0 0 24 24">
                       <path
                           d="M9 21c0 .55.45 1 1 1h4c.55 0 1-.45 1-1v-1H9v1zm3-19C8.14 2 5 5.14 5 9c0 2.38 1.19 4.47 3 5.74V17c0 .55.45 1 1 1h6c.55 0 1-.45 1-1v-2.26c1.81-1.27 3-3.36 3-5.74 0-3.86-3.14-7-7-7z">
                       </path>
                   </svg>
               </div>
               <div>
                   <p class="text-[10px] font-bold text-slate-500 uppercase">Ideas Submitted</p>
                   <p class="text-2xl font-bold text-white">8451</p>
                   <p class="text-[10px] text-green-500 font-bold">+36 this month</p>
               </div>
           </div>
           <!-- Stat Card 4 -->
           <div class="bg-dark-card p-4 rounded-lg border border-slate-800 flex items-center space-x-4">
               <div class="p-3 rounded-lg bg-blue-500/20 text-blue-400">
                   <svg class="w-8 h-8" fill="currentColor" viewbox="0 0 24 24">
                       <path d="M12 14c1.66 0 3-1.34 3-3V5c0-1.66-1.34-3-3-3S9 3.34 9 5v6c0 1.66 1.34 3 3 3z">
                       </path>
                       <path
                           d="M17 11c0 2.76-2.24 5-5 5s-5-2.24-5-5H5c0 3.53 2.61 6.43 6 6.92V21h2v-3.08c3.39-.49 6-3.39 6-6.92h-2z">
                       </path>
                   </svg>
               </div>
               <div>
                   <p class="text-[10px] font-bold text-slate-500 uppercase">Podcast Published</p>
                   <p class="text-2xl font-bold text-white">624</p>
                   <p class="text-[10px] text-green-500 font-bold">+9 this month</p>
               </div>
           </div>
           <!-- Stat Card 5 -->
           <div class="bg-dark-card p-4 rounded-lg border border-slate-800 flex items-center space-x-4">
               <div class="p-3 rounded-lg bg-green-500/20 text-green-400">
                   <svg class="w-8 h-8" fill="currentColor" viewbox="0 0 24 24">
                       <path
                           d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5s-3 1.34-3 3 1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5z">
                       </path>
                   </svg>
               </div>
               <div>
                   <p class="text-[10px] font-bold text-slate-500 uppercase">Community Creators</p>
                   <p class="text-2xl font-bold text-white">2105</p>
                   <p class="text-[10px] text-green-500 font-bold">+22 this month</p>
               </div>
           </div>
           <!-- Stat Card 6 -->
           <div class="bg-dark-card p-4 rounded-lg border border-slate-800 flex items-center space-x-4">
               <div class="p-3 rounded-lg bg-orange-500/20 text-orange-400">
                   <svg class="w-8 h-8" fill="currentColor" viewbox="0 0 24 24">
                       <path
                           d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 11.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z">
                       </path>
                   </svg>
               </div>
               <div>
                   <p class="text-[10px] font-bold text-slate-500 uppercase">AI Videos Created</p>
                   <p class="text-2xl font-bold text-white">3222</p>
                   <p class="text-[10px] text-green-500 font-bold">+41 this month</p>
               </div>
           </div>
       </section>
       <!-- END: StatisticsGrid -->
       <!-- BEGIN: ContentDashboardBody -->
       <section class="p-6 grid grid-cols-12 gap-6 flex-1">
           <!-- Left Column: Main Dashboard -->
           <div class="col-span-9 space-y-6">
               <!-- Create & Share Section -->
               <div class="bg-dark-card p-6 rounded-xl border border-slate-800">
                   <h3 class="text-xs font-bold text-slate-400 uppercase mb-4 tracking-widest">Create &amp; Share
                       Content</h3>
                   <div class="grid grid-cols-4 gap-4">
                       <div
                           class="bg-purple-900/40 p-4 rounded-lg border border-purple-500/30 flex flex-col items-center text-center">
                           <svg class="w-8 h-8 text-purple-400 mb-2" fill="currentColor" viewbox="0 0 24 24">
                               <path
                                   d="M21 3H3c-1.11 0-2 .89-2 2v14c0 1.1.89 2 2 2h18c1.1 0 2-.9 2-2V5c0-1.11-.9-2-2-2zm-9 12V9l5 3-5 3z">
                               </path>
                           </svg>
                           <h4 class="text-xs font-bold mb-1">AI VIDEO CREATED</h4>
                           <p class="text-[9px] text-slate-300 mb-3">Turn ideas into engaging videos</p>
                           <button
                               class="bg-purple-600 hover:bg-purple-500 text-white text-[10px] font-bold py-1 px-4 rounded-full transition-colors uppercase">Create
                               Video</button>
                       </div>
                       <div
                           class="bg-green-900/40 p-4 rounded-lg border border-green-500/30 flex flex-col items-center text-center">
                           <svg class="w-8 h-8 text-green-400 mb-2" fill="currentColor" viewbox="0 0 24 24">
                               <path
                                   d="M12 3v10.55c-.59-.34-1.27-.55-2-.55-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4V7h4V3h-6z">
                               </path>
                           </svg>
                           <h4 class="text-xs font-bold mb-1">MUSIC UPLOAD</h4>
                           <p class="text-[9px] text-slate-300 mb-3">Upload original music &amp; songs</p>
                           <button
                               class="bg-green-600 hover:bg-green-500 text-white text-[10px] font-bold py-1 px-4 rounded-full transition-colors uppercase">Upload
                               Music</button>
                       </div>
                       <div
                           class="bg-blue-900/40 p-4 rounded-lg border border-blue-500/30 flex flex-col items-center text-center">
                           <svg class="w-8 h-8 text-blue-400 mb-2" fill="currentColor" viewbox="0 0 24 24">
                               <path d="M12 14c1.66 0 3-1.34 3-3V5c0-1.66-1.34-3-3-3S9 3.34 9 5v6c0 1.66 1.34 3 3 3z">
                               </path>
                               <path
                                   d="M17 11c0 2.76-2.24 5-5 5s-5-2.24-5-5H5c0 3.53 2.61 6.43 6 6.92V21h2v-3.08c3.39-.49 6-3.39 6-6.92h-2z">
                               </path>
                           </svg>
                           <h4 class="text-xs font-bold mb-1">PODCAST UPLOAD</h4>
                           <p class="text-[9px] text-slate-300 mb-3">Publish your latest podcast episode</p>
                           <button
                               class="bg-blue-600 hover:bg-blue-500 text-white text-[10px] font-bold py-1 px-4 rounded-full transition-colors uppercase">Upload
                               Podcast</button>
                       </div>
                       <div
                           class="bg-orange-900/40 p-4 rounded-lg border border-orange-500/30 flex flex-col items-center text-center">
                           <svg class="w-8 h-8 text-orange-400 mb-2" fill="currentColor" viewbox="0 0 24 24">
                               <path
                                   d="M12 3v10.55c-.59-.34-1.27-.55-2-.55-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4V7h4V3h-6z">
                               </path>
                           </svg>
                           <h4 class="text-xs font-bold mb-1">PODCAST UPLOAD</h4>
                           <p class="text-[9px] text-slate-300 mb-3">Publish your latest podcast episode</p>
                           <button
                               class="bg-orange-600 hover:bg-orange-500 text-white text-[10px] font-bold py-1 px-4 rounded-full transition-colors uppercase">Upload
                               Podcast</button>
                       </div>
                   </div>
               </div>
               <!-- Community Idea Board Sections -->
               <div class="grid grid-cols-2 gap-6">
                   <!-- Board Left -->
                   <div class="bg-dark-card p-4 rounded-xl border border-slate-800">
                       <div class="flex justify-between items-center mb-4">
                           <h3 class="text-xs font-bold text-slate-300 uppercase tracking-widest">Community Idea
                               Board</h3>
                           <a class="text-[10px] text-gold font-bold uppercase hover:underline" href="#">View
                               All</a>
                       </div>
                       <div class="flex space-x-2 mb-4 overflow-x-auto text-[9px] font-bold uppercase text-slate-500">
                           <span class="text-gold border-b border-gold pb-1 cursor-pointer">All Ideas</span>
                           <span class="cursor-pointer hover:text-slate-300">Training/Ideas</span>
                           <span class="cursor-pointer hover:text-slate-300">Projects</span>
                           <span class="cursor-pointer hover:text-slate-300">Solutions</span>
                           <span class="cursor-pointer hover:text-slate-300">Stewardship</span>
                       </div>
                       <!-- List Items -->
                       <div class="space-y-3">
                           <div
                               class="bg-slate-900/50 p-3 rounded-lg flex space-x-3 items-start border border-slate-800">
                               <img alt="Idea Thumb" class="w-16 h-12 rounded object-cover"
                                   src="https://lh3.googleusercontent.com/aida-public/AB6AXuB-7F8s9_2CNh6jL_j7BuiG-mYh6o5ykcXpNriWjd7QEWpScixDW71hNvAoWkk21s3yJO76X3djHEy3_qvGYvmJWgErC6SJIFF26H5I2jTXsBgZv-f8tlKQS9DvTsiitXXKoWOTsoV_qbgj2Kl11AulVa0DeppFI9yvpSmWFnu9y2bSrqcexAaUY-iMSuEI300NrWcwW7fhAyMohYPr3CcRJ48fc5HRLZiFXmE_CUrGLg63VG6sekp8Ug" />
                               <div class="flex-1">
                                   <div class="flex justify-between">
                                       <h4 class="text-[11px] font-bold">Food Security Project</h4>
                                       <span
                                           class="text-[9px] font-bold text-green-500 uppercase px-1 border border-green-500/30 rounded">Open
                                           for Team</span>
                                   </div>
                                   <p class="text-[9px] text-slate-400 mb-2">Submitted by: Sarah Johnson</p>
                                   <div class="flex items-center space-x-3 text-[9px] text-slate-500">
                                       <span class="flex items-center"><svg class="w-3 h-3 mr-1" fill="currentColor"
                                               viewbox="0 0 24 24">
                                               <path
                                                   d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z">
                                               </path>
                                           </svg> 12</span>
                                       <span class="flex items-center"><svg class="w-3 h-3 mr-1" fill="currentColor"
                                               viewbox="0 0 24 24">
                                               <path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2v10z">
                                               </path>
                                           </svg> 8</span>
                                   </div>
                               </div>
                           </div>
                           <div
                               class="bg-slate-900/50 p-3 rounded-lg flex space-x-3 items-start border border-slate-800">
                               <img alt="Idea Thumb" class="w-16 h-12 rounded object-cover"
                                   src="https://lh3.googleusercontent.com/aida-public/AB6AXuBz01O5S3qS4TogG2JDTJDS4ivg-kgePCcQH2moXLsXWASmkVKgQvtS0dI3TIGaO9G2TBT23FJqSt3xhjoQquIv7GVp9ad5ca4N0I4CTR3fI0RlM1Id5lZUqPm3_90n7-WBTu7-zdM8boBk5O3OfCyuJ5zwJKzlU_PlFNyloJo5RTZW3bRnyDnvr5yK50QvNLBPzu0bD8iK3WBKBmcWB61eFWMiyrJsSXOsoiSt0VcLHSzxHGdTQVZdJA" />
                               <div class="flex-1">
                                   <div class="flex justify-between">
                                       <h4 class="text-[11px] font-bold">Community Solar Initiative</h4>
                                       <span
                                           class="text-[9px] font-bold text-orange-500 uppercase px-1 border border-orange-500/30 rounded">Needs
                                           Support</span>
                                   </div>
                                   <p class="text-[9px] text-slate-400 mb-2">Submitted by: Michael Brown</p>
                                   <div class="flex items-center space-x-3 text-[9px] text-slate-500">
                                       <span class="flex items-center"><svg class="w-3 h-3 mr-1" fill="currentColor"
                                               viewbox="0 0 24 24">
                                               <path
                                                   d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z">
                                               </path>
                                           </svg> 34</span>
                                       <span class="flex items-center"><svg class="w-3 h-3 mr-1" fill="currentColor"
                                               viewbox="0 0 24 24">
                                               <path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2v10z">
                                               </path>
                                           </svg> 15</span>
                                   </div>
                               </div>
                           </div>
                       </div>
                       <button
                           class="w-full mt-4 py-2 border border-dashed border-slate-700 text-slate-500 hover:text-gold hover:border-gold text-[10px] font-bold rounded transition-all">+
                           Submit New Idea</button>
                   </div>
                   <!-- Board Right -->
                   <div class="bg-dark-card p-4 rounded-xl border border-slate-800">
                       <div class="flex justify-between items-center mb-4">
                           <h3 class="text-xs font-bold text-slate-300 uppercase tracking-widest">Community Idea
                               Board</h3>
                           <a class="text-[10px] text-gold font-bold uppercase hover:underline" href="#">View
                               All</a>
                       </div>
                       <div class="flex space-x-2 mb-4 overflow-x-auto text-[9px] font-bold uppercase text-slate-500">
                           <span class="text-gold border-b border-gold pb-1 cursor-pointer">All</span>
                           <span class="cursor-pointer hover:text-slate-300">Leadership</span>
                           <span class="cursor-pointer hover:text-slate-300">Business</span>
                           <span class="cursor-pointer hover:text-slate-300">Innovation</span>
                           <span class="cursor-pointer hover:text-slate-300">Stewardship</span>
                       </div>
                       <!-- Content Item -->
                       <div class="space-y-3">
                           <div
                               class="bg-slate-900/50 p-3 rounded-lg flex space-x-3 items-start border border-slate-800">
                               <img alt="Idea Thumb" class="w-16 h-12 rounded object-cover"
                                   src="https://lh3.googleusercontent.com/aida-public/AB6AXuBTMS3PnzdN2IRjS5tzQOI_1SttFk594Ta-eqk6MHviemBCdXzoh1JLxOX59UMFyaqoE_b6lLuH4Ts4zrRzmIDig3OKMxgkx8w8I_novNe1XAdQPbjTnhHlKB7CwAG2h1rI_9r68zJauI_yJz_BITfLBfrk9VfKV1URhrfebu564Vy-MOMfnXOas0v2dHgRyO8uNo2UXZ_4E3yMJHgRm0kUlnPJRcltryS5W5qyyBu778n-DD0KzDZALw" />
                               <div class="flex-1">
                                   <div class="flex justify-between">
                                       <h4 class="text-[11px] font-bold">Need Mentor for local security project
                                       </h4>
                                       <span
                                           class="text-[9px] font-bold text-green-500 uppercase px-1 border border-green-500/30 rounded">Seeking
                                           Leader</span>
                                   </div>
                                   <p class="text-[9px] text-slate-400">Location: Anchorage, AK</p>
                                   <p class="text-[9px] text-slate-400 mb-1">Members: 12</p>
                               </div>
                           </div>
                           <div
                               class="bg-slate-900/50 p-3 rounded-lg flex space-x-3 items-start border border-slate-800">
                               <img alt="Idea Thumb" class="w-16 h-12 rounded object-cover"
                                   src="https://lh3.googleusercontent.com/aida-public/AB6AXuDJnj8V5nyUWLPwd1HitvL9tyT0xo5MIGlwr65yxcijJsbbWt1xWcaREnLVyfyse4weKLkLAFUMMlgm1fv-kRML6tZLCmnHGE7ieZMcl-iYJksfALyafK7qxyM4jQawMFmv4eGRAhtuoECf4s6MgLw2Z6y97S4wf6vvsuFUTuVvXYMIu2pSiuhtTeBIRCISXHT7TSQKOzrhtHY_NRhyYMUxFVlCh0m3hPqrP1qgvGpQZZC8nblwxWtGDQ" />
                               <div class="flex-1">
                                   <div class="flex justify-between">
                                       <h4 class="text-[11px] font-bold">Looking for business advisor for...</h4>
                                       <span
                                           class="text-[9px] font-bold text-green-500 uppercase px-1 border border-green-500/30 rounded">Seeking
                                           Leader</span>
                                   </div>
                                   <p class="text-[9px] text-slate-400">Location: Fairbanks, AK</p>
                                   <p class="text-[9px] text-slate-400 mb-1">Members: 04</p>
                               </div>
                           </div>
                       </div>
                       <button
                           class="w-full mt-4 py-2 border border-dashed border-slate-700 text-slate-500 hover:text-gold hover:border-gold text-[10px] font-bold rounded transition-all">+
                           Post Leader Request</button>
                   </div>
               </div>
           </div>
           <!-- Right Column: Sidebar Actions & Activity -->
           <div class="col-span-3 space-y-6">
               <!-- Quick Actions -->
               <div class="bg-dark-card p-4 rounded-xl border border-slate-800">
                   <h3 class="text-xs font-bold text-slate-400 uppercase mb-4 tracking-widest">Quick Actions</h3>
                   <div class="grid grid-cols-2 gap-2">
                       <button
                           class="bg-slate-800 hover:bg-slate-700 p-2 rounded text-[9px] font-bold uppercase flex items-center justify-center space-x-2 text-slate-300">
                           <svg class="w-4 h-4 text-orange-400" fill="currentColor" viewbox="0 0 24 24">
                               <path
                                   d="M12 21l-8.228-9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01">
                               </path>
                           </svg>
                           <span>Create AI Video</span>
                       </button>
                       <button
                           class="bg-slate-800 hover:bg-slate-700 p-2 rounded text-[9px] font-bold uppercase flex items-center justify-center space-x-2 text-slate-300">
                           <svg class="w-4 h-4 text-green-400" fill="currentColor" viewbox="0 0 24 24">
                               <path
                                   d="M12 3v10.55c-.59-.34-1.27-.55-2-.55-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4V7h4V3h-6z">
                               </path>
                           </svg>
                           <span>Upload Music</span>
                       </button>
                       <button
                           class="bg-slate-800 hover:bg-slate-700 p-2 rounded text-[9px] font-bold uppercase flex items-center justify-center space-x-2 text-slate-300">
                           <svg class="w-4 h-4 text-blue-400" fill="currentColor" viewbox="0 0 24 24">
                               <path d="M12 14c1.66 0 3-1.34 3-3V5c0-1.66-1.34-3-3-3S9 3.34 9 5v6c0 1.66 1.34 3 3 3z">
                               </path>
                           </svg>
                           <span>Create Podcast</span>
                       </button>
                       <button
                           class="bg-slate-800 hover:bg-slate-700 p-2 rounded text-[9px] font-bold uppercase flex items-center justify-center space-x-2 text-slate-300">
                           <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewbox="0 0 24 24">
                               <path
                                   d="M9 21c0 .55.45 1 1 1h4c.55 0 1-.45 1-1v-1H9v1zm3-19C8.14 2 5 5.14 5 9c0 2.38 1.19 4.47 3 5.74V17c0 .55.45 1 1 1h6c.55 0 1-.45 1-1v-2.26c1.81-1.27 3-3.36 3-5.74 0-3.86-3.14-7-7-7z">
                               </path>
                           </svg>
                           <span>Submit Idea</span>
                       </button>
                   </div>
               </div>
               <!-- Music Library Mini -->
               <div class="bg-dark-card p-4 rounded-xl border border-slate-800">
                   <div class="flex justify-between items-center mb-4">
                       <h3 class="text-xs font-bold text-slate-300 uppercase tracking-widest">Music Library</h3>
                       <a class="text-[10px] text-gold font-bold uppercase hover:underline" href="#">View
                           All</a>
                   </div>
                   <div class="space-y-3">
                       <div class="flex items-center justify-between text-[10px] p-1 border-b border-slate-800">
                           <div class="flex items-center space-x-2">
                               <div
                                   class="w-6 h-6 bg-blue-500/20 rounded flex items-center justify-center text-blue-400">
                                   <svg class="w-3 h-3" fill="currentColor" viewbox="0 0 24 24">
                                       <path d="M8 5v14l11-7z"></path>
                                   </svg>
                               </div>
                               <div>
                                   <p class="font-bold text-slate-200">Rise Together</p>
                                   <p class="text-[8px] text-slate-500">By Community Worship</p>
                               </div>
                           </div>
                           <div class="flex items-center space-x-2 text-slate-500">
                               <span>4:12</span>
                               <svg class="w-3 h-3 cursor-pointer hover:text-white" fill="none"
                                   stroke="currentColor" viewbox="0 0 24 24">
                                   <path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                               </svg>
                           </div>
                       </div>
                       <div class="flex items-center justify-between text-[10px] p-1 border-b border-slate-800">
                           <div class="flex items-center space-x-2">
                               <div
                                   class="w-6 h-6 bg-blue-500/20 rounded flex items-center justify-center text-blue-400">
                                   <svg class="w-3 h-3" fill="currentColor" viewbox="0 0 24 24">
                                       <path d="M8 5v14l11-7z"></path>
                                   </svg>
                               </div>
                               <div>
                                   <p class="font-bold text-slate-200">Stronger Within</p>
                                   <p class="text-[8px] text-slate-500">By The Builders</p>
                               </div>
                           </div>
                           <div class="flex items-center space-x-2 text-slate-500">
                               <span>3:45</span>
                               <svg class="w-3 h-3 cursor-pointer hover:text-white" fill="none"
                                   stroke="currentColor" viewbox="0 0 24 24">
                                   <path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                               </svg>
                           </div>
                       </div>
                   </div>
               </div>
               <!-- Team Activity -->
               <div class="bg-dark-card p-4 rounded-xl border border-slate-800">
                   <h3 class="text-xs font-bold text-slate-400 uppercase mb-4 tracking-widest">Team Activity</h3>
                   <div class="space-y-4">
                       <div class="flex items-center space-x-3">
                           <img alt="Team member" class="h-8 w-8 rounded-full"
                               src="https://lh3.googleusercontent.com/aida-public/AB6AXuDnZDNsqFvYjUxjd0SLt7MfrVLJ2PSzFc59T_kU6h0a54qk2e17kiVc0sAbswo7n9ZYCRcUjsiMjW34iNs4woLkfDQypSIDgMRov2GkLPzcmJu3vfRrlRar52sqKJC28ssIybpuRAF5Zv6LyseRwovwUbwC2UdMid2k62yPAFoUauOGXn2NnubgtxSq_lywAueXfdZx-CdrvPGdh80mk4N_pL2qKLW_tATTiksxVEmpxfNAYAMeFqaOMw" />
                           <div class="flex-1">
                               <p class="text-[10px] font-bold text-white">Sarah Johnson</p>
                               <p class="text-[8px] text-slate-500">Content Creator | 45 Content Created</p>
                           </div>
                           <button
                               class="text-[8px] text-gold border border-gold px-2 py-0.5 rounded hover:bg-gold hover:text-black font-bold uppercase transition-colors">View
                               Profile</button>
                       </div>
                       <div class="flex items-center space-x-3">
                           <img alt="Team member" class="h-8 w-8 rounded-full"
                               src="https://lh3.googleusercontent.com/aida-public/AB6AXuD5pDncr3JyAlhJ5QZ8HSIoZVfysWIplTy0alR9NXd35_ScOVAplT8VrDNiBJX7v0_K1ulA5Djxp6Z2pa1viP5J3-iR0P0GJP6xWIb1uPGFBFmhjOClAJF9FVVTwPFfilp2dUuIuVm57MTsW_u2K5L5ZeKQ262ivZpn7K75szHtvQKZPLY7k_MdiQeqwoeJ9st_gdYXLdsY7sBaALIMQ08uRR7TpAfrr9SaYErh3f6p8TS4twYzJf1OyQ" />
                           <div class="flex-1">
                               <p class="text-[10px] font-bold text-white">Jordan Smith</p>
                               <p class="text-[8px] text-slate-500">Musician/Producer | 28 Uploads</p>
                           </div>
                           <button
                               class="text-[8px] text-gold border border-gold px-2 py-0.5 rounded hover:bg-gold hover:text-black font-bold uppercase transition-colors">View
                               Profile</button>
                       </div>
                       <div class="flex items-center space-x-3">
                           <img alt="Team member" class="h-8 w-8 rounded-full"
                               src="https://lh3.googleusercontent.com/aida-public/AB6AXuB4SLF9YbhjabCRkB1qrvJaoIJYSDpfCBuEL9jhRrhdSco8ExW-ayaL1S8OKToFCZ4RVmp8JbN22Fh7JSgaBfaSUlcbSXC8656ryWzgmIOAkW16cXSX0VbuBYBf1asw_4J58IttYFBnHiI1Cx63c7vzS7qZ14_KLW-1iL_NDbSwGcSlXwzdsgMVsiAnvcqvOAkQhpgkJACXcFGSDyL4TRfDZlUSVl4ilhpYz1s0xRyQhhS1lQ-b_VtZ6w" />
                           <div class="flex-1">
                               <p class="text-[10px] font-bold text-white">Emily Davis</p>
                               <p class="text-[8px] text-slate-500">Podcast Host | 15 Episodes</p>
                           </div>
                           <button
                               class="text-[8px] text-gold border border-gold px-2 py-0.5 rounded hover:bg-gold hover:text-black font-bold uppercase transition-colors">View
                               Profile</button>
                       </div>
                   </div>
                   <button
                       class="w-full mt-6 text-[10px] font-bold text-gold uppercase tracking-widest hover:underline">+
                       Become a Community Creator</button>
               </div>
           </div>
       </section>
       <!-- END: ContentDashboardBody -->
       <!-- BEGIN: Footer -->
       <footer class="bg-black/80 border-t border-slate-800 p-4 relative overflow-hidden">
           <div class="flex items-center justify-between relative z-10">
               <div class="flex items-center space-x-4">
                   <div class="bg-gold p-1 rounded-sm">
                       <svg class="w-6 h-6 text-black" fill="currentColor" viewbox="0 0 24 24">
                           <path
                               d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z">
                           </path>
                       </svg>
                   </div>
                   <div>
                       <p class="text-[12px] font-bold uppercase tracking-[0.2em] text-white">Your Voice. Your
                           Story. Your Community. Our Legacy.</p>
                       <p class="text-[10px] text-slate-500 font-medium">Together we created the future.</p>
                   </div>
               </div>
               <!-- Audio Wave Visualizer Simulation -->
               <div class="h-8 flex items-center space-x-1">
                   <div class="w-1 bg-gold h-4 animate-pulse"></div>
                   <div class="w-1 bg-gold h-2 animate-pulse"></div>
                   <div class="w-1 bg-gold h-6 animate-pulse"></div>
                   <div class="w-1 bg-gold h-3 animate-pulse"></div>
                   <div class="w-1 bg-gold h-5 animate-pulse"></div>
                   <div class="w-1 bg-gold h-7 animate-pulse"></div>
                   <div class="w-1 bg-gold h-4 animate-pulse"></div>
                   <div class="w-1 bg-gold h-2 animate-pulse"></div>
                   <div class="w-1 bg-gold h-6 animate-pulse"></div>
               </div>
           </div>
           <!-- Stylized Background Wave -->
           <div class="absolute inset-0 opacity-10 pointer-events-none">
               <svg class="w-full h-full" preserveaspectratio="none" viewbox="0 0 1440 320">
                   <path
                       d="M0,160L48,176C96,192,192,224,288,213.3C384,203,480,149,576,149.3C672,149,768,203,864,229.3C960,256,1056,256,1152,240C1248,224,1344,192,1392,176L1440,160V320H0Z"
                       fill="#d4af37"></path>
               </svg>
           </div>
       </footer>
       <!-- END: Footer -->
   </main>
