 <div class="flex-1 flex flex-col h-screen overflow-hidden">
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
         <div class="xl:col-span-2 glass-card rounded-xl p-5 animate-fade-in" style="animation-delay: 0.55s">
             <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-4">
                 <h4 class="text-sm font-bold text-white">Users <span class="text-gray-500 font-normal">(12)</span></h4>
                 <div class="flex items-center gap-2">
                     <div class="relative">
                         <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-500 text-xs"></i>
                         <input type="text" placeholder="Search members..."
                             class="search-input bg-dark-700/60 border border-dark-500/50 rounded-lg pl-9 pr-4 py-2 text-xs text-gray-300 placeholder-gray-500 w-44">
                     </div>

                     <button
                         class="w-9 h-9 rounded-lg bg-dark-700/60 border border-dark-500/50 flex items-center justify-center text-gray-400 hover:text-white transition-colors">
                         <i class="fas fa-plus text-xs"></i>
                     </button>
                 </div>
             </div>

             <div class="overflow-x-auto -mx-2">
                 <table class="w-full min-w-[600px]">
                     <thead>
                         <tr class="border-b border-dark-500/40">
                             <th
                                 class="text-left py-3 px-3 text-[0.65rem] font-bold text-gray-500 uppercase tracking-wider">
                                 #</th>
                             <th
                                 class="text-left py-3 px-3 text-[0.65rem] font-bold text-gray-500 uppercase tracking-wider">
                                 Member</th>
                             <th
                                 class="text-left py-3 px-3 text-[0.65rem] font-bold text-gray-500 uppercase tracking-wider">
                                 Role</th>
                             <th
                                 class="text-left py-3 px-3 text-[0.65rem] font-bold text-gray-500 uppercase tracking-wider">
                                 XP Earned</th>
                             <th
                                 class="text-left py-3 px-3 text-[0.65rem] font-bold text-gray-500 uppercase tracking-wider">
                                 Joined</th>
                             <th
                                 class="text-left py-3 px-3 text-[0.65rem] font-bold text-gray-500 uppercase tracking-wider">
                                 Status</th>
                             <th
                                 class="text-left py-3 px-3 text-[0.65rem] font-bold text-gray-500 uppercase tracking-wider">
                                 Action</th>
                         </tr>
                     </thead>
                     <tbody>
                         <tr class="member-row border-b border-dark-500/20">
                             <td class="py-3 px-3 text-xs text-gray-400">1</td>
                             <td class="py-3 px-3">
                                 <div class="flex items-center gap-3">
                                     <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=60&amp;h=60&amp;fit=crop&amp;crop=face"
                                         alt="" class="w-8 h-8 rounded-lg object-cover">
                                     <span class="text-xs font-semibold text-white">Jordan Smith</span>
                                 </div>
                             </td>
                             <td class="py-3 px-3"><span
                                     class="text-[0.7rem] text-brand-green bg-brand-green/10 px-2.5 py-1 rounded-full border border-brand-green/20 font-medium">Team
                                     Leader</span></td>
                             <td class="py-3 px-3 text-xs font-semibold text-white">2,450</td>
                             <td class="py-3 px-3 text-xs text-gray-500">Feb 2024</td>
                             <td class="py-3 px-3"><span class="status-badge status-active"><span
                                         class="w-1.5 h-1.5 rounded-full bg-brand-green pulse-dot"></span>Active</span>
                             </td>
                             <td class="py-3 px-3">
                                 <div class="flex items-center gap-2">
                                     <button
                                         class="w-7 h-7 rounded-lg bg-dark-700/60 border border-dark-500/40 flex items-center justify-center text-gray-400 hover:text-brand-green hover:border-brand-green/30 transition-all">
                                         <i class="fas fa-eye text-[0.6rem]"></i>
                                     </button>
                                     <button
                                         class="w-7 h-7 rounded-lg bg-dark-700/60 border border-dark-500/40 flex items-center justify-center text-gray-400 hover:text-brand-green hover:border-brand-green/30 transition-all">
                                         <i class="fas fa-pencil-alt text-[0.6rem]"></i>
                                     </button>
                                 </div>
                             </td>
                         </tr>
                         <tr class="member-row border-b border-dark-500/20">
                             <td class="py-3 px-3 text-xs text-gray-400">2</td>
                             <td class="py-3 px-3">
                                 <div class="flex items-center gap-3">
                                     <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=60&amp;h=60&amp;fit=crop&amp;crop=face"
                                         alt="" class="w-8 h-8 rounded-lg object-cover">
                                     <span class="text-xs font-semibold text-white">Benny Johnson</span>
                                 </div>
                             </td>
                             <td class="py-3 px-3"><span
                                     class="text-[0.7rem] text-gray-400 bg-dark-700/60 px-2.5 py-1 rounded-full border border-dark-500/40 font-medium">Member</span>
                             </td>
                             <td class="py-3 px-3 text-xs font-semibold text-white">1,800</td>
                             <td class="py-3 px-3 text-xs text-gray-500">Mar 2024</td>
                             <td class="py-3 px-3"><span class="status-badge status-active"><span
                                         class="w-1.5 h-1.5 rounded-full bg-brand-green pulse-dot"></span>Active</span>
                             </td>
                             <td class="py-3 px-3">
                                 <div class="flex items-center gap-2">
                                     <button
                                         class="w-7 h-7 rounded-lg bg-dark-700/60 border border-dark-500/40 flex items-center justify-center text-gray-400 hover:text-brand-green hover:border-brand-green/30 transition-all">
                                         <i class="fas fa-eye text-[0.6rem]"></i>
                                     </button>
                                     <button
                                         class="w-7 h-7 rounded-lg bg-dark-700/60 border border-dark-500/40 flex items-center justify-center text-gray-400 hover:text-brand-green hover:border-brand-green/30 transition-all">
                                         <i class="fas fa-pencil-alt text-[0.6rem]"></i>
                                     </button>
                                 </div>
                             </td>
                         </tr>
                         <tr class="member-row border-b border-dark-500/20">
                             <td class="py-3 px-3 text-xs text-gray-400">3</td>
                             <td class="py-3 px-3">
                                 <div class="flex items-center gap-3">
                                     <img src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?w=60&amp;h=60&amp;fit=crop&amp;crop=face"
                                         alt="" class="w-8 h-8 rounded-lg object-cover">
                                     <span class="text-xs font-semibold text-white">Michael Brown</span>
                                 </div>
                             </td>
                             <td class="py-3 px-3"><span
                                     class="text-[0.7rem] text-gray-400 bg-dark-700/60 px-2.5 py-1 rounded-full border border-dark-500/40 font-medium">Member</span>
                             </td>
                             <td class="py-3 px-3 text-xs font-semibold text-white">1,500</td>
                             <td class="py-3 px-3 text-xs text-gray-500">Mar 2024</td>
                             <td class="py-3 px-3"><span class="status-badge status-active"><span
                                         class="w-1.5 h-1.5 rounded-full bg-brand-green pulse-dot"></span>Active</span>
                             </td>
                             <td class="py-3 px-3">
                                 <div class="flex items-center gap-2">
                                     <button
                                         class="w-7 h-7 rounded-lg bg-dark-700/60 border border-dark-500/40 flex items-center justify-center text-gray-400 hover:text-brand-green hover:border-brand-green/30 transition-all">
                                         <i class="fas fa-eye text-[0.6rem]"></i>
                                     </button>
                                     <button
                                         class="w-7 h-7 rounded-lg bg-dark-700/60 border border-dark-500/40 flex items-center justify-center text-gray-400 hover:text-brand-green hover:border-brand-green/30 transition-all">
                                         <i class="fas fa-pencil-alt text-[0.6rem]"></i>
                                     </button>
                                 </div>
                             </td>
                         </tr>
                         <tr class="member-row">
                             <td class="py-3 px-3 text-xs text-gray-400">4</td>
                             <td class="py-3 px-3">
                                 <div class="flex items-center gap-3">
                                     <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=60&amp;h=60&amp;fit=crop&amp;crop=face"
                                         alt="" class="w-8 h-8 rounded-lg object-cover">
                                     <span class="text-xs font-semibold text-white">Kelly Davis</span>
                                 </div>
                             </td>
                             <td class="py-3 px-3"><span
                                     class="text-[0.7rem] text-gray-400 bg-dark-700/60 px-2.5 py-1 rounded-full border border-dark-500/40 font-medium">Member</span>
                             </td>
                             <td class="py-3 px-3 text-xs font-semibold text-white">1,200</td>
                             <td class="py-3 px-3 text-xs text-gray-500">Apr 2024</td>
                             <td class="py-3 px-3"><span class="status-badge status-active"><span
                                         class="w-1.5 h-1.5 rounded-full bg-brand-green pulse-dot"></span>Active</span>
                             </td>
                             <td class="py-3 px-3">
                                 <div class="flex items-center gap-2">
                                     <button
                                         class="w-7 h-7 rounded-lg bg-dark-700/60 border border-dark-500/40 flex items-center justify-center text-gray-400 hover:text-brand-green hover:border-brand-green/30 transition-all">
                                         <i class="fas fa-eye text-[0.6rem]"></i>
                                     </button>
                                     <button
                                         class="w-7 h-7 rounded-lg bg-dark-700/60 border border-dark-500/40 flex items-center justify-center text-gray-400 hover:text-brand-green hover:border-brand-green/30 transition-all">
                                         <i class="fas fa-pencil-alt text-[0.6rem]"></i>
                                     </button>
                                 </div>
                             </td>
                         </tr>
                     </tbody>
                 </table>
             </div>

             <!-- Pagination -->
             <div class="flex items-center justify-between mt-4 pt-4 border-t border-dark-500/30">
                 <span class="text-[0.7rem] text-gray-500">Showing 1-4 of 12 members</span>
                 <div class="flex items-center gap-1">
                     <button
                         class="w-8 h-8 rounded-lg bg-dark-700/60 border border-dark-500/40 flex items-center justify-center text-gray-500 cursor-not-allowed"
                         disabled="">
                         <i class="fas fa-chevron-left text-xs"></i>
                     </button>
                     <button
                         class="w-8 h-8 rounded-lg bg-brand-green/20 border border-brand-green/40 flex items-center justify-center text-brand-green text-xs font-semibold">1</button>
                     <button
                         class="w-8 h-8 rounded-lg bg-dark-700/60 border border-dark-500/40 flex items-center justify-center text-gray-400 hover:text-white text-xs transition-colors">2</button>
                     <button
                         class="w-8 h-8 rounded-lg bg-dark-700/60 border border-dark-500/40 flex items-center justify-center text-gray-400 hover:text-white text-xs transition-colors">3</button>
                     <button
                         class="w-8 h-8 rounded-lg bg-dark-700/60 border border-dark-500/40 flex items-center justify-center text-gray-400 hover:text-white transition-colors">
                         <i class="fas fa-chevron-right text-xs"></i>
                     </button>
                 </div>
             </div>
         </div>
     </main>
 </div>
