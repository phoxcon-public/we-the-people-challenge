 <div class="flex-1 flex flex-col h-screen overflow-hidden">
     <!-- BEGIN: Top Navigation Bar -->
  <header class="h-16 bg-[#0b1a21] border-b border-slate-800 flex items-center justify-between px-8"
           data-purpose="top-nav">
           <div class="flex items-center gap-8">
               <h2 class="text-yellow-500 font-bold uppercase tracking-widest text-lg">Admin Panel</h2>
               <div class="relative w-96">
                   <input
                       class="w-full bg-[#162a33] border-none rounded-md py-2 pl-4 pr-10 text-sm text-slate-200 placeholder-slate-500 focus:ring-1 focus:ring-yellow-500"
                       placeholder="Search users, missions, teams..." type="text" />
                   <span class="absolute right-3 top-2.5 text-slate-500">🔍</span>
               </div>
           </div>
           <div class="flex items-center gap-6">
               <div class="flex items-center gap-4 text-slate-400">
                   <button class="relative hover:text-white">🔔 <span
                           class="absolute -top-1 -right-1 bg-yellow-500 text-[8px] text-[#0b1a21] font-bold px-1 rounded-full">3</span></button>
                   <button class="hover:text-white">💬</button>
                   <button class="hover:text-white">❓</button>
               </div>
               <div class="flex items-center gap-3 pl-6 border-l border-slate-700">
                   <div class="text-right">
                       <p class="text-sm font-semibold text-white">Admin User</p>
                       <p class="text-[10px] text-slate-500">Super Administrator</p>
                   </div>
                   <img alt="Avatar" class="w-10 h-10 rounded-full border border-slate-600"
                       src="https://lh3.googleusercontent.com/aida-public/AB6AXuARfgOhJDes4i_9-rhp7_ior69VeXvJ796R6nqYBFbrL4Hdu2ebGTKIlJrdAHDR9nIVtpMiQy7jQ-5xCcBq3kEKN3J8cyEfvqjb3WQgkxiEpGy3_tIaQHiuZMk1w_sGhFDneEr17n0eJ9j_SmBAiMvxeAXWR29AyY1IOVNaH8a7Szv2HlORjSpp31WxrwrLr6sKqo8trVRZe9vc8XPmgtrTEMRPkxJRmPe60YR0yzUrgwYfe8qXlcIbbQ" />
                   <span class="text-slate-500 text-xs">▼</span>
               </div>
           </div>
       </header>
     <!-- END: Top Navigation Bar -->
     <!-- BEGIN: Main Content Scrollable Area -->
     <main class="flex-1 overflow-y-auto p-6 space-y-6">
         <!-- Breadcrumbs and Action Buttons -->
         <div class="flex items-center justify-between">
             <div class="text-xs text-slate-400 flex items-center gap-2">
                 Administrator <svg class="w-3 h-3" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                     <path d="M9 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                     </path>
                 </svg>
                 Users <svg class="w-3 h-3" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                     <path d="M9 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                     </path>
                 </svg>
                 <span class="text-slate-200">Users Details</span>
             </div>
             <div class="flex gap-2">
                 <button class="bg-slate-700 text-xs px-3 py-1.5 rounded flex items-center gap-2">Actions <svg
                         class="w-3 h-3" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                         <path d="M19 9l-7 7-7-7" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                         </path>
                     </svg></button>
                 <button class="bg-slate-700 text-xs px-3 py-1.5 rounded flex items-center gap-2"><svg class="w-3 h-3"
                         fill="none" stroke="currentColor" viewbox="0 0 24 24">
                         <path
                             d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
                             stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                     </svg> Send Message</button>
                 <button
                     class="bg-accent-gold text-black font-semibold text-xs px-3 py-1.5 rounded flex items-center gap-2"><svg
                         class="w-3 h-3" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                         <path
                             d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"
                             stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                     </svg> Edit User</button>
             </div>
         </div>
         <!-- BEGIN: User Profile Info Header Card -->
         <section class="card-bg rounded-lg p-6 border border-slate-800 flex flex-col md:flex-row gap-8"
             data-purpose="user-profile-header">
             <div class="flex gap-6 items-center flex-1">
                 <div class="relative">
                     <img alt="Jordan Smith" class="w-24 h-24 rounded-full border-4 border-slate-700"
                         src="https://lh3.googleusercontent.com/aida-public/AB6AXuCKYbSetOHhpT2MVkRD-s4JI85v4IJNnQKGBLQL1_OzrPrGKu9XrYNrTq0vc2L7THJB1Z4U8q_WFrzHzWzJqraPhhO1OE9SD9skR_QgwhYocFtVqXUsIisRKy6P7U5DWqp6ahXax8dk69uNU4AQ5HfFS7_XlHwBvorbxyL8VDy7kWU4LXJwelCUsVpeCXJbAZHNfBbtLt3PII1yyUfqnAKM3ogiLdIPzwOIvCPv1HG0-YRIUQD32xqemA" />
                     <span
                         class="absolute bottom-1 right-1 w-6 h-6 bg-green-500 rounded-full border-4 border-slate-900"></span>
                 </div>
                 <div class="space-y-2">
                     <div class="flex items-center gap-3">
                         <h1 class="text-2xl font-bold">Jordan Smith</h1>
                         <span
                             class="bg-green-900/30 text-green-400 text-[10px] px-2 py-0.5 rounded-full border border-green-800 uppercase font-bold">Active</span>
                     </div>
                     <div class="flex items-center gap-4 text-xs text-slate-400">
                         <span class="flex items-center gap-1"><svg class="w-3 h-3" fill="currentColor"
                                 viewbox="0 0 20 20">
                                 <path
                                     d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z">
                                 </path>
                             </svg> Impact Builder</span>
                         <span class="flex items-center gap-1">• Level 3</span>
                     </div>
                     <div class="flex flex-col text-xs text-slate-400 gap-1 mt-2">
                         <span class="flex items-center gap-2"><svg class="w-3 h-3" fill="none"
                                 stroke="currentColor" viewbox="0 0 24 24">
                                 <path
                                     d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
                                     stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                             </svg> jordan.smith@example.com</span>
                         <span class="flex items-center gap-2"><svg class="w-3 h-3" fill="none"
                                 stroke="currentColor" viewbox="0 0 24 24">
                                 <path
                                     d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"
                                     stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                             </svg> (555) 123-4567 | Joined May 18, 2024</span>
                     </div>
                     <div class="flex gap-2 pt-2">
                         <span
                             class="text-[9px] px-2 py-0.5 rounded-sm bg-green-900/40 text-green-300 border border-green-800">Impact
                             Builder</span>
                         <span
                             class="text-[9px] px-2 py-0.5 rounded-sm bg-purple-900/40 text-purple-300 border border-purple-800">Community
                             Leader</span>
                         <span
                             class="text-[9px] px-2 py-0.5 rounded-sm bg-blue-900/40 text-blue-300 border border-blue-800">Team
                             Leader</span>
                         <span
                             class="text-[9px] px-2 py-0.5 rounded-sm bg-emerald-900/40 text-emerald-300 border border-emerald-800">Verified</span>
                     </div>
                 </div>
             </div>
             <div class="grid grid-cols-2 gap-x-12 gap-y-2 text-xs border-l border-slate-700 pl-8">
                 <div class="text-dim">User ID</div>
                 <div class="font-medium">UTPC-2024-8899</div>
                 <div class="text-dim">Role</div>
                 <div class="font-medium">Participant</div>
                 <div class="text-dim">Team</div>
                 <div class="text-accent-gold font-medium">Green Builders</div>
                 <div class="text-dim">Location</div>
                 <div class="font-medium">Atlanta, GA, USA</div>
                 <div class="text-dim">DOB</div>
                 <div class="font-medium">Apr 15, 2002</div>
                 <div class="text-dim">Last Login</div>
                 <div class="font-medium">May 23, 2025 11:45 AM</div>
                 <div class="text-dim">Status</div>
                 <div class="text-green-400 font-medium">Active</div>
                 <div class="text-dim">Account Type</div>
                 <div class="font-medium">Standard</div>
             </div>
         </section>
         <!-- END: User Profile Info Header Card -->
         <!-- BEGIN: Key Performance Indicators (KPIs) -->
         <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4" data-purpose="user-kpis">
             <!-- Overall Progress -->
             <div class="card-bg p-4 rounded-lg border border-slate-800 flex items-center gap-4">
                 <div class="relative w-12 h-12 flex items-center justify-center">
                     <svg class="w-12 h-12 rotate-[-90deg]">
                         <circle cx="24" cy="24" fill="none" r="20" stroke="#1a3a41"
                             stroke-width="4"></circle>
                         <circle cx="24" cy="24" fill="none" r="20" stroke="#facc15"
                             stroke-dasharray="125.6" stroke-dashoffset="47.7" stroke-width="4"></circle>
                     </svg>
                     <span class="absolute text-[10px] font-bold">62%</span>
                 </div>
                 <div>
                     <p class="text-[10px] text-dim uppercase">Overall Progress</p>
                     <p class="text-sm font-bold">62% <span class="text-[9px] text-dim block leading-tight">Progress
                             to Next Level</span></p>
                 </div>
             </div>
             <!-- Missions Completed -->
             <div class="card-bg p-4 rounded-lg border border-slate-800 flex items-center gap-4">
                 <div class="w-12 h-12 bg-green-500/20 rounded flex items-center justify-center text-green-500">
                     <svg class="w-8 h-8" fill="currentColor" viewbox="0 0 20 20">
                         <path clip-rule="evenodd"
                             d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                             fill-rule="evenodd"></path>
                     </svg>
                 </div>
                 <div>
                     <p class="text-[10px] text-dim uppercase">Missions</p>
                     <p class="text-sm font-bold">12 <span
                             class="text-[9px] text-dim block leading-tight text-nowrap">of 28 Mission</span></p>
                 </div>
             </div>
             <!-- XP Earned -->
             <div class="card-bg p-4 rounded-lg border border-slate-800 flex items-center gap-4">
                 <div
                     class="w-12 h-12 bg-yellow-500/20 rounded flex items-center justify-center text-yellow-500 border border-yellow-500/30">
                     <svg class="w-8 h-8" fill="currentColor" viewbox="0 0 20 20">
                         <path
                             d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                         </path>
                     </svg>
                 </div>
                 <div>
                     <p class="text-[10px] text-dim uppercase">XP Earned</p>
                     <p class="text-sm font-bold">12450 <span class="text-[9px] text-dim block leading-tight">Total
                             points</span></p>
                 </div>
             </div>
             <!-- Current Streak -->
             <div class="card-bg p-4 rounded-lg border border-slate-800 flex items-center gap-4">
                 <div class="w-12 h-12 bg-orange-500/20 rounded flex items-center justify-center text-orange-500">
                     <svg class="w-8 h-8" fill="currentColor" viewbox="0 0 20 20">
                         <path clip-rule="evenodd"
                             d="M12.395 2.553a1 1 0 00-1.45-.385c-.345.23-.614.558-.822.88-.214.33-.403.713-.57 1.116-.334.804-.614 1.768-.84 2.734a31.365 31.365 0 00-.613 3.58 2.64 2.64 0 01-.945-1.067c-.328-.68-.398-1.534-.398-2.654A1 1 0 005.05 6.05 6.981 6.981 0 003 11a7 7 0 1014 0c0-1.187-.216-2.324-.611-3.372a1 1 0 00-1.623-.339 4.962 4.962 0 01-.759.549c-.248.148-.543.299-.868.448-.377.173-.784.321-1.193.405a1.731 1.731 0 01-.51.037 11.252 11.252 0 00.125-2.427c.03-.635.012-1.298-.052-1.962-.062-.644-.153-1.281-.284-1.892a7.357 7.357 0 00-.339-1.301z"
                             fill-rule="evenodd"></path>
                     </svg>
                 </div>
                 <div>
                     <p class="text-[10px] text-dim uppercase">Current Streak</p>
                     <p class="text-sm font-bold">7 <span class="text-[9px] text-dim block leading-tight">Days in a
                             row</span></p>
                 </div>
             </div>
             <!-- Community Impact -->
             <div class="card-bg p-4 rounded-lg border border-slate-800 flex items-center gap-4">
                 <div class="w-12 h-12 bg-purple-500/20 rounded flex items-center justify-center text-purple-400">
                     <svg class="w-8 h-8" fill="currentColor" viewbox="0 0 20 20">
                         <path
                             d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3.005 3.005 0 013.75-2.906z">
                         </path>
                     </svg>
                 </div>
                 <div>
                     <p class="text-[10px] text-dim uppercase">Impact</p>
                     <p class="text-sm font-bold">145 <span class="text-[9px] text-dim block leading-tight">Lives
                             Impacted</span></p>
                 </div>
             </div>
             <!-- Volunteer Hours -->
             <div class="card-bg p-4 rounded-lg border border-slate-800 flex items-center gap-4">
                 <div class="w-12 h-12 bg-blue-500/20 rounded flex items-center justify-center text-blue-400">
                     <svg class="w-8 h-8" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                         <path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" stroke-linecap="round"
                             stroke-linejoin="round" stroke-width="2"></path>
                     </svg>
                 </div>
                 <div>
                     <p class="text-[10px] text-dim uppercase">Volunteer</p>
                     <p class="text-sm font-bold">84 <span class="text-[9px] text-dim block leading-tight">Hours
                             Contributed</span></p>
                 </div>
             </div>
         </section>
         <!-- END: Key Performance Indicators -->
         <!-- BEGIN: Tabs Navigation -->
         <section class="border-b border-slate-800" data-purpose="content-tabs">
             <div class="flex gap-8 text-[10px] font-bold tracking-widest text-dim uppercase">
                 <a class="pb-3 border-b-2 border-accent-gold text-white" href="#">Overview</a>
                 <a class="pb-3 hover:text-white transition-colors" href="#">Activity Timeline</a>
                 <a class="pb-3 hover:text-white transition-colors" href="#">Missions</a>
                 <a class="pb-3 hover:text-white transition-colors" href="#">Training</a>
                 <a class="pb-3 hover:text-white transition-colors" href="#">Achievements</a>
                 <a class="pb-3 hover:text-white transition-colors" href="#">Team</a>
                 <a class="pb-3 hover:text-white transition-colors" href="#">Notes</a>
                 <a class="pb-3 hover:text-white transition-colors" href="#">Communications</a>
                 <a class="pb-3 hover:text-white transition-colors" href="#">Files</a>
             </div>
         </section>
         <!-- END: Tabs Navigation -->
         <div class="grid grid-cols-12 gap-6">
             <!-- BEGIN: Left Column (Progress Overview & Stats) -->
             <div class="col-span-12 lg:col-span-7 space-y-6">
                 <!-- Progress Chart Card -->
                 <div class="card-bg rounded-lg border border-slate-800 p-5">
                     <div class="flex justify-between items-center mb-6">
                         <h3 class="text-[11px] font-bold uppercase tracking-wider text-dim">Progress Overview</h3>
                         <select class="bg-slate-800 border-none text-[10px] rounded px-2 py-1 focus:ring-0">
                             <option>Last 6 Months</option>
                         </select>
                     </div>
                     <div class="relative h-48 w-full mt-4 flex items-end justify-between px-2">
                         <!-- Simple Visual Chart using Tailwind -->
                         <div class="absolute inset-0 flex flex-col justify-between pointer-events-none">
                             <div class="border-t border-slate-700 w-full flex justify-between"><span
                                     class="text-[10px] text-dim -mt-2">75%</span></div>
                             <div class="border-t border-slate-700 w-full flex justify-between"><span
                                     class="text-[10px] text-dim -mt-2">50%</span></div>
                             <div class="border-t border-slate-700 w-full flex justify-between"><span
                                     class="text-[10px] text-dim -mt-2">25%</span></div>
                             <div class="border-t border-slate-700 w-full flex justify-between"><span
                                     class="text-[10px] text-dim -mt-2">0%</span></div>
                         </div>
                         <!-- Data visualization line & area (abstract representation) -->
                         <svg class="absolute bottom-0 left-0 w-full h-40" preserveaspectratio="none"
                             viewbox="0 0 500 100">
                             <path d="M 0 80 Q 50 70 100 65 T 200 55 T 300 45 T 400 35 T 500 20 V 100 H 0 Z"
                                 fill="rgba(250, 204, 21, 0.15)"></path>
                             <path d="M 0 80 Q 50 70 100 65 T 200 55 T 300 45 T 400 35 T 500 20" fill="none"
                                 stroke="#facc15" stroke-width="2"></path>
                             <circle cx="0" cy="80" fill="#facc15" r="3"></circle>
                             <circle cx="100" cy="65" fill="#facc15" r="3"></circle>
                             <circle cx="200" cy="55" fill="#facc15" r="3"></circle>
                             <circle cx="300" cy="45" fill="#facc15" r="3"></circle>
                             <circle cx="400" cy="35" fill="#facc15" r="3"></circle>
                             <circle cx="500" cy="20" fill="#facc15" r="3"></circle>
                         </svg>
                         <div
                             class="z-10 absolute top-0 right-10 bg-accent-gold text-black text-[10px] font-bold px-2 py-1 rounded">
                             62%</div>
                         <div class="z-10 w-full flex justify-between pt-4 mt-40">
                             <span class="text-[10px] text-dim">Dec '24</span>
                             <span class="text-[10px] text-dim">Jan '25</span>
                             <span class="text-[10px] text-dim">Feb '25</span>
                             <span class="text-[10px] text-dim">Mar '25</span>
                             <span class="text-[10px] text-dim">Apr '25</span>
                             <span class="text-[10px] text-dim">May '25</span>
                         </div>
                     </div>
                 </div>
                 <!-- Level Progression Card -->
                 <div class="card-bg rounded-lg border border-slate-800 p-5">
                     <h3 class="text-[11px] font-bold uppercase tracking-wider text-dim mb-6">Level Progression</h3>
                     <div class="flex justify-between items-center px-4 relative">
                         <!-- Connector Line -->
                         <div class="absolute h-1 bg-slate-700 left-10 right-10 top-5 z-0"></div>
                         <div class="absolute h-1 bg-accent-gold left-10 w-[40%] top-5 z-0"></div>
                         <div class="flex flex-col items-center gap-3 z-10">
                             <div
                                 class="w-10 h-10 rounded-full bg-green-500 flex items-center justify-center text-white border-4 border-slate-900">
                                 <svg class="w-5 h-5" fill="currentColor" viewbox="0 0 20 20">
                                     <path clip-rule="evenodd"
                                         d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                         fill-rule="evenodd"></path>
                                 </svg>
                             </div>
                             <span class="text-[9px] text-center font-bold">LEVEL 1<br /><span
                                     class="font-normal text-dim uppercase">Builder</span></span>
                         </div>
                         <div class="flex flex-col items-center gap-3 z-10">
                             <div
                                 class="w-10 h-10 rounded-full bg-green-500 flex items-center justify-center text-white border-4 border-slate-900">
                                 <svg class="w-5 h-5" fill="currentColor" viewbox="0 0 20 20">
                                     <path clip-rule="evenodd"
                                         d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                         fill-rule="evenodd"></path>
                                 </svg>
                             </div>
                             <span class="text-[9px] text-center font-bold">LEVEL 2<br /><span
                                     class="font-normal text-dim uppercase">Contributor</span></span>
                         </div>
                         <div class="flex flex-col items-center gap-3 z-10">
                             <div
                                 class="w-10 h-10 rounded-full bg-accent-gold flex items-center justify-center text-black border-4 border-slate-900">
                                 <svg class="w-5 h-5" fill="currentColor" viewbox="0 0 20 20">
                                     <path
                                         d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3.005 3.005 0 013.75-2.906z">
                                     </path>
                                 </svg>
                             </div>
                             <span class="text-[9px] text-center font-bold">LEVEL 3<br /><span
                                     class="font-normal text-dim uppercase">Impact Builder</span></span>
                         </div>
                         <div class="flex flex-col items-center gap-3 z-10 opacity-40">
                             <div
                                 class="w-10 h-10 rounded-full bg-slate-800 flex items-center justify-center text-slate-400 border-4 border-slate-900">
                                 <svg class="w-5 h-5" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                                     <path
                                         d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"
                                         stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                                 </svg>
                             </div>
                             <span class="text-[9px] text-center font-bold">LEVEL 4<br /><span
                                     class="font-normal text-dim uppercase">Community Leader</span></span>
                         </div>
                         <div class="flex flex-col items-center gap-3 z-10 opacity-40">
                             <div
                                 class="w-10 h-10 rounded-full bg-slate-800 flex items-center justify-center text-slate-400 border-4 border-slate-900">
                                 <svg class="w-5 h-5" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                                     <path
                                         d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"
                                         stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                                 </svg>
                             </div>
                             <span class="text-[9px] text-center font-bold">LEVEL 5<br /><span
                                     class="font-normal text-dim uppercase">Steward</span></span>
                         </div>
                         <div class="flex flex-col items-center gap-3 z-10 opacity-40">
                             <div
                                 class="w-10 h-10 rounded-full bg-slate-800 flex items-center justify-center text-slate-400 border-4 border-slate-900">
                                 <svg class="w-5 h-5" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                                     <path
                                         d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"
                                         stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                                 </svg>
                             </div>
                             <span class="text-[9px] text-center font-bold">LEVEL 6<br /><span
                                     class="font-normal text-dim uppercase">Legacy Builder</span></span>
                         </div>
                     </div>
                 </div>
                 <!-- Team Membership Card -->
                 <div class="card-bg rounded-lg border border-slate-800 p-5">
                     <h3 class="text-[11px] font-bold uppercase tracking-wider text-dim mb-4">Team Membership</h3>
                     <div class="flex items-center justify-between">
                         <div class="flex items-center gap-4">
                             <div
                                 class="w-12 h-12 rounded bg-green-500/20 flex items-center justify-center text-green-500">
                                 <svg class="w-8 h-8" fill="currentColor" viewbox="0 0 20 20">
                                     <path
                                         d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3.005 3.005 0 013.75-2.906z">
                                     </path>
                                 </svg>
                             </div>
                             <div>
                                 <h4 class="font-bold text-sm uppercase">Green Builders</h4>
                                 <p class="text-xs text-dim">Team Leader</p>
                                 <p class="text-[10px] text-dim">Joined : May 12, 2024</p>
                             </div>
                         </div>
                         <div class="flex gap-8 items-center">
                             <div class="text-center">
                                 <p class="text-sm font-bold">12</p>
                                 <p class="text-[9px] text-dim uppercase">Members</p>
                             </div>
                             <div class="text-center">
                                 <p class="text-sm font-bold">5</p>
                                 <p class="text-[9px] text-dim uppercase">Projects</p>
                             </div>
                             <div class="text-center">
                                 <p class="text-sm font-bold">78%</p>
                                 <p class="text-[9px] text-dim uppercase">Team Progress</p>
                             </div>
                             <button
                                 class="text-accent-gold border border-accent-gold/40 text-[9px] px-3 py-1 rounded font-bold uppercase hover:bg-accent-gold/10 transition-colors">View
                                 Team</button>
                         </div>
                     </div>
                 </div>
             </div>
             <!-- END: Left Column -->
             <!-- BEGIN: Right Column (Activity & Badges) -->
             <div class="col-span-12 lg:col-span-5 space-y-6">
                 <!-- Recent Activity Card -->
                 <div class="card-bg rounded-lg border border-slate-800 p-5 flex flex-col h-[340px]">
                     <div class="flex justify-between items-center mb-4">
                         <h3 class="text-[11px] font-bold uppercase tracking-wider text-dim">Recent Activity</h3>
                         <a class="text-accent-gold text-[10px] uppercase font-bold" href="#">View All</a>
                     </div>
                     <div class="space-y-4 overflow-y-auto pr-2">
                         <!-- Activity Item 1 -->
                         <div class="flex gap-4">
                             <div
                                 class="w-8 h-8 rounded-full bg-green-500/20 flex-shrink-0 flex items-center justify-center text-green-500">
                                 <svg class="w-4 h-4" fill="currentColor" viewbox="0 0 20 20">
                                     <path clip-rule="evenodd"
                                         d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                         fill-rule="evenodd"></path>
                                 </svg>
                             </div>
                             <div class="flex-1">
                                 <div class="flex justify-between">
                                     <p class="text-xs font-bold">Completed Mission</p>
                                     <span class="text-[9px] text-dim">May 23, 2025 <span
                                             class="text-green-500 ml-1">11:15 AM</span></span>
                                 </div>
                                 <p class="text-[10px] text-dim">Community Service Project</p>
                             </div>
                         </div>
                         <!-- Activity Item 2 -->
                         <div class="flex gap-4">
                             <div
                                 class="w-8 h-8 rounded-full bg-blue-500/20 flex-shrink-0 flex items-center justify-center text-blue-500">
                                 <svg class="w-4 h-4" fill="currentColor" viewbox="0 0 20 20">
                                     <path
                                         d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z">
                                     </path>
                                     <path clip-rule="evenodd"
                                         d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z"
                                         fill-rule="evenodd"></path>
                                 </svg>
                             </div>
                             <div class="flex-1">
                                 <div class="flex justify-between">
                                     <p class="text-xs font-bold">Submitted Reflection</p>
                                     <span class="text-[9px] text-dim">May 22, 2025 <span
                                             class="text-green-500 ml-1">04:30 PM</span></span>
                                 </div>
                                 <p class="text-[10px] text-dim">Mission Reflection Leadership</p>
                             </div>
                         </div>
                         <!-- Activity Item 3 -->
                         <div class="flex gap-4">
                             <div
                                 class="w-8 h-8 rounded-full bg-yellow-500/20 flex-shrink-0 flex items-center justify-center text-yellow-500">
                                 <svg class="w-4 h-4" fill="currentColor" viewbox="0 0 20 20">
                                     <path
                                         d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                     </path>
                                 </svg>
                             </div>
                             <div class="flex-1">
                                 <div class="flex justify-between">
                                     <p class="text-xs font-bold">Earned Badge</p>
                                     <span class="text-[9px] text-dim">May 21, 2025 <span
                                             class="text-green-500 ml-1">09:10 AM</span></span>
                                 </div>
                                 <p class="text-[10px] text-dim">Community Servant</p>
                             </div>
                         </div>
                         <!-- Activity Item 4 -->
                         <div class="flex gap-4">
                             <div
                                 class="w-8 h-8 rounded-full bg-indigo-500/20 flex-shrink-0 flex items-center justify-center text-indigo-500">
                                 <svg class="w-4 h-4" fill="currentColor" viewbox="0 0 20 20">
                                     <path
                                         d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.392 0z">
                                     </path>
                                 </svg>
                             </div>
                             <div class="flex-1">
                                 <div class="flex justify-between">
                                     <p class="text-xs font-bold">Completed Training</p>
                                     <span class="text-[9px] text-dim">May 20, 2025 <span
                                             class="text-green-500 ml-1">01:45 PM</span></span>
                                 </div>
                                 <p class="text-[10px] text-dim">Leadership Fundamentals</p>
                             </div>
                         </div>
                         <!-- Activity Item 5 -->
                         <div class="flex gap-4">
                             <div
                                 class="w-8 h-8 rounded-full bg-orange-500/20 flex-shrink-0 flex items-center justify-center text-orange-500">
                                 <svg class="w-4 h-4" fill="currentColor" viewbox="0 0 20 20">
                                     <path
                                         d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3.005 3.005 0 013.75-2.906z">
                                     </path>
                                 </svg>
                             </div>
                             <div class="flex-1">
                                 <div class="flex justify-between">
                                     <p class="text-xs font-bold">Team Contribution</p>
                                     <span class="text-[9px] text-dim">May 19, 2025 <span
                                             class="text-green-500 ml-1">11:20 AM</span></span>
                                 </div>
                                 <p class="text-[10px] text-dim">Green Builders Project Update</p>
                             </div>
                         </div>
                     </div>
                 </div>
                 <!-- Statistics & Notes Column Layout -->
                 <div class="grid grid-cols-2 gap-6">
                     <!-- User Statistics Card -->
                     <div class="card-bg rounded-lg border border-slate-800 p-5">
                         <h3 class="text-[11px] font-bold uppercase tracking-wider text-dim mb-4">User Statistics
                         </h3>
                         <div class="space-y-2 text-[11px]">
                             <div class="flex justify-between border-b border-slate-700/50 pb-1">
                                 <span class="text-dim">Total Logins</span>
                                 <span class="font-bold">48</span>
                             </div>
                             <div class="flex justify-between border-b border-slate-700/50 pb-1">
                                 <span class="text-dim">Avg Session Time</span>
                                 <span class="font-bold">34m</span>
                             </div>
                             <div class="flex justify-between border-b border-slate-700/50 pb-1">
                                 <span class="text-dim">Courses Completed</span>
                                 <span class="font-bold">8</span>
                             </div>
                             <div class="flex justify-between border-b border-slate-700/50 pb-1">
                                 <span class="text-dim">Resources Downloaded</span>
                                 <span class="font-bold">15</span>
                             </div>
                             <div class="flex justify-between border-b border-slate-700/50 pb-1">
                                 <span class="text-dim">Forum Posts</span>
                                 <span class="font-bold">23</span>
                             </div>
                             <div class="flex justify-between border-b border-slate-700/50 pb-1">
                                 <span class="text-dim">Comments</span>
                                 <span class="font-bold">17</span>
                             </div>
                             <div class="flex justify-between border-b border-slate-700/50 pb-1">
                                 <span class="text-dim">Project Completed</span>
                                 <span class="font-bold">5</span>
                             </div>
                             <div class="flex justify-between">
                                 <span class="text-dim">Reports Submitted</span>
                                 <span class="font-bold">6</span>
                             </div>
                         </div>
                     </div>
                     <!-- Notes Card -->
                     <div class="card-bg rounded-lg border border-slate-800 p-5 flex flex-col">
                         <div class="flex justify-between items-center mb-4">
                             <h3 class="text-[11px] font-bold uppercase tracking-wider text-dim">Notes</h3>
                             <a class="text-accent-gold text-[10px] font-bold" href="#">Add Note</a>
                         </div>
                         <div class="bg-yellow-900/20 border border-yellow-700/30 rounded p-3 flex-1">
                             <p class="text-[10px] text-yellow-100 leading-relaxed italic mb-4">
                                 Great leadership potential. Activity engaged in community projects and team
                                 collaboration.
                             </p>
                             <div
                                 class="flex justify-between items-center text-[9px] text-yellow-500 font-bold uppercase">
                                 <span>-Admin</span>
                                 <span>May 15, 2025</span>
                             </div>
                         </div>
                     </div>
                 </div>
                 <!-- Badges Earned Card -->
                 <div class="card-bg rounded-lg border border-slate-800 p-5">
                     <div class="flex justify-between items-center mb-6">
                         <h3 class="text-[11px] font-bold uppercase tracking-wider text-dim">Badges Earned (7)</h3>
                         <a class="text-accent-gold text-[10px] uppercase font-bold" href="#">View All</a>
                     </div>
                     <div class="flex justify-between px-2">
                         <!-- Badge 1 -->
                         <div class="flex flex-col items-center gap-2">
                             <div
                                 class="w-10 h-10 rounded-full bg-yellow-500/80 flex items-center justify-center text-black shadow-lg shadow-yellow-500/20">
                                 <svg class="w-6 h-6" fill="currentColor" viewbox="0 0 20 20">
                                     <path
                                         d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3.005 3.005 0 013.75-2.906z">
                                     </path>
                                 </svg>
                             </div>
                             <span class="text-[8px] text-center font-bold">Identify<br />Builder</span>
                         </div>
                         <!-- Badge 2 -->
                         <div class="flex flex-col items-center gap-2">
                             <div
                                 class="w-10 h-10 rounded-full bg-green-500/80 flex items-center justify-center text-black">
                                 <svg class="w-6 h-6" fill="currentColor" viewbox="0 0 20 20">
                                     <path clip-rule="evenodd"
                                         d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z"
                                         fill-rule="evenodd"></path>
                                 </svg>
                             </div>
                             <span class="text-[8px] text-center font-bold">Community<br />Servant</span>
                         </div>
                         <!-- Badge 3 -->
                         <div class="flex flex-col items-center gap-2">
                             <div
                                 class="w-10 h-10 rounded-full bg-orange-500/80 flex items-center justify-center text-black">
                                 <svg class="w-6 h-6" fill="currentColor" viewbox="0 0 20 20">
                                     <path
                                         d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                     </path>
                                 </svg>
                             </div>
                             <span class="text-[8px] text-center font-bold">Team<br />Leader</span>
                         </div>
                         <!-- Badge 4 -->
                         <div class="flex flex-col items-center gap-2">
                             <div
                                 class="w-10 h-10 rounded-full bg-blue-500/80 flex items-center justify-center text-black">
                                 <svg class="w-6 h-6" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                                     <path
                                         d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"
                                         stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                                 </svg>
                             </div>
                             <span class="text-[8px] text-center font-bold">Problem<br />Solver</span>
                         </div>
                         <!-- Badge 5 -->
                         <div class="flex flex-col items-center gap-2">
                             <div
                                 class="w-10 h-10 rounded-full bg-purple-500/80 flex items-center justify-center text-black">
                                 <svg class="w-6 h-6" fill="currentColor" viewbox="0 0 20 20">
                                     <path clip-rule="evenodd"
                                         d="M12.395 2.553a1 1 0 00-1.45-.385c-.345.23-.614.558-.822.88-.214.33-.403.713-.57 1.116-.334.804-.614 1.768-.84 2.734a31.365 31.365 0 00-.613 3.58 2.64 2.64 0 01-.945-1.067c-.328-.68-.398-1.534-.398-2.654A1 1 0 005.05 6.05 6.981 6.981 0 003 11a7 7 0 1014 0c0-1.187-.216-2.324-.611-3.372a1 1 0 00-1.623-.339 4.962 4.962 0 01-.759.549c-.248.148-.543.299-.868.448-.377.173-.784.321-1.193.405a1.731 1.731 0 01-.51.037 11.252 11.252 0 00.125-2.427c.03-.635.012-1.298-.052-1.962-.062-.644-.153-1.281-.284-1.892a7.357 7.357 0 00-.339-1.301z"
                                         fill-rule="evenodd"></path>
                                 </svg>
                             </div>
                             <span class="text-[8px] text-center font-bold">Impact<br />Maker</span>
                         </div>
                         <!-- Badge 6 -->
                         <div class="flex flex-col items-center gap-2">
                             <div
                                 class="w-10 h-10 rounded-full bg-emerald-500/80 flex items-center justify-center text-black">
                                 <svg class="w-6 h-6" fill="currentColor" viewbox="0 0 20 20">
                                     <path
                                         d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3z">
                                     </path>
                                 </svg>
                             </div>
                             <span class="text-[8px] text-center font-bold">Stewardship<br />Builder</span>
                         </div>
                         <!-- Badge 7 -->
                         <div class="flex flex-col items-center gap-2">
                             <div
                                 class="w-10 h-10 rounded-full bg-pink-500/80 flex items-center justify-center text-black border-2 border-pink-400">
                                 <svg class="w-6 h-6" fill="currentColor" viewbox="0 0 20 20">
                                     <path
                                         d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                     </path>
                                 </svg>
                             </div>
                             <span class="text-[8px] text-center font-bold">Rising<br />Star</span>
                         </div>
                     </div>
                 </div>
             </div>
             <!-- END: Right Column -->
         </div>
     </main>
     <!-- END: Main Content Scrollable Area -->
 </div>
