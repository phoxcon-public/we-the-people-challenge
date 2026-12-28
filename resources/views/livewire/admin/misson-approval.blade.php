   <div class="flex-1 flex flex-col min-w-0">
       <!-- BEGIN: Top Navigation -->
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
       <!-- END: Top Navigation -->
       <!-- Scrollable Body Content -->
       <main class="flex-1 overflow-y-auto p-6 bg-[#0b1a21]">
           <!-- Breadcrumbs and Heading -->
           <div class="mb-6">
               <nav class="text-[11px] text-slate-500 mb-2">
                   Dashboard &gt; Mission Approvals &gt; <span class="text-slate-300">Pending Review</span>
               </nav>
               <h1 class="text-3xl font-bold text-white tracking-tight uppercase">Mission Approval Center</h1>
               <p class="text-slate-400 text-sm mt-1">Review and approve mission submissions from students and teams.
               </p>
           </div>
           <!-- BEGIN: Status Summary Cards -->
           <div class="grid grid-cols-5 gap-4 mb-8" data-purpose="stats-overview">
               <div class="bg-[#162a33] border border-slate-700 p-4 rounded-lg flex flex-col">
                   <span class="text-[10px] font-bold text-slate-400 uppercase">Pending Review</span>
                   <div class="flex items-baseline gap-2 mt-1">
                       <span class="text-2xl font-bold text-white">68</span>
                       <span class="text-[10px] text-slate-500">Needs Attention</span>
                   </div>
               </div>
               <div class="bg-[#162a33] border border-slate-700 p-4 rounded-lg flex flex-col">
                   <span class="text-[10px] font-bold text-slate-400 uppercase">In Review</span>
                   <div class="flex items-baseline gap-2 mt-1">
                       <span class="text-2xl font-bold text-sky-400">16</span>
                       <span class="text-[10px] text-slate-500">Assigned</span>
                   </div>
               </div>
               <div class="bg-[#162a33] border border-slate-700 p-4 rounded-lg flex flex-col">
                   <span class="text-[10px] font-bold text-slate-400 uppercase">Approved Today</span>
                   <div class="flex items-baseline gap-2 mt-1">
                       <span class="text-2xl font-bold text-green-500">24</span>
                       <span class="text-[10px] text-slate-500">Completed</span>
                   </div>
               </div>
               <div class="bg-[#162a33] border border-slate-700 p-4 rounded-lg flex flex-col">
                   <span class="text-[10px] font-bold text-slate-400 uppercase">Rejected Today</span>
                   <div class="flex items-baseline gap-2 mt-1">
                       <span class="text-2xl font-bold text-red-500">04</span>
                       <span class="text-[10px] text-slate-500">Returned</span>
                   </div>
               </div>
               <div class="bg-[#162a33] border border-slate-700 p-4 rounded-lg flex flex-col">
                   <span class="text-[10px] font-bold text-slate-400 uppercase">Avg. Review Time</span>
                   <div class="flex items-baseline gap-2 mt-1">
                       <span class="text-2xl font-bold text-yellow-500">2.4 Hrs</span>
                       <span class="text-[10px] text-slate-500">This Week</span>
                   </div>
               </div>
           </div>
           <!-- END: Status Summary Cards -->
           <!-- Filters Bar -->
           <div class="flex items-center gap-3 mb-6" data-purpose="filter-bar">
               <select class="bg-[#162a33] border-slate-700 text-xs text-slate-300 rounded focus:ring-yellow-500">
                   <option>All Missions</option>
               </select>
               <select class="bg-[#162a33] border-slate-700 text-xs text-slate-300 rounded focus:ring-yellow-500">
                   <option>All Missions Types</option>
               </select>
               <select class="bg-[#162a33] border-slate-700 text-xs text-slate-300 rounded focus:ring-yellow-500">
                   <option>All Status</option>
               </select>
               <select class="bg-[#162a33] border-slate-700 text-xs text-slate-300 rounded focus:ring-yellow-500">
                   <option>All Teams</option>
               </select>
               <div class="relative flex-1">
                   <input
                       class="w-full bg-[#162a33] border-slate-700 rounded py-1.5 pl-8 text-xs text-slate-300 focus:ring-yellow-500"
                       placeholder="Search submissions..." type="text" />
                   <span class="absolute left-3 top-2 text-slate-500 text-xs">🔍</span>
               </div>
               <button
                   class="flex items-center gap-2 bg-[#162a33] border border-slate-700 px-4 py-1.5 rounded text-xs text-slate-300">
                   <span>⚙️</span> Filters <span>▼</span>
               </button>
           </div>
           <!-- Main Review Interface Grid -->
           <div class="grid grid-cols-12 gap-6 h-full items-start">
               <!-- BEGIN: Submissions List (Left Sidebar) -->
               <div class="col-span-3 space-y-3" data-purpose="submissions-list">
                   <div class="flex justify-between items-center px-1 mb-2">
                       <h3 class="text-xs font-bold text-slate-400 uppercase">Submission (68)</h3>
                       <select class="bg-transparent border-none text-[10px] text-white focus:ring-0 cursor-pointer">
                           <option>Newest First</option>
                       </select>
                   </div>
                   <!-- List Items -->
                   <div
                       class="bg-[#1e323b] border-2 border-sky-600 p-3 rounded-lg flex items-center gap-3 cursor-pointer">
                       <img alt="Avatar" class="w-10 h-10 rounded-full border border-slate-600"
                           src="https://lh3.googleusercontent.com/aida-public/AB6AXuB21sue4l5JrjU9tSKjHn15RAhAn0LayyLkhUqePolX4y34VOukR_pdmmSe1mXV-vZlva6Hh3dIEVC4ZvaiDlpQBO9veyfamMvGAzIh-QkUu0E9gPskwQUPs6zLF292SKcFDbDTPvUxMGy6lu0zHrDR_lqWf3PEX-2QShDYsX3ZUktgqEZvJsNiEDDiDd9jzV_e2JUlbEx6jc1IwqZjX72TS8AADTxC1EKkyZeCKdtVAnR_J-e9pCLMrw" />
                       <div class="flex-1 min-w-0">
                           <div class="flex justify-between items-start">
                               <p class="text-[11px] font-semibold text-white truncate">Community Garden Project</p>
                               <span
                                   class="text-[8px] bg-yellow-500/20 text-yellow-500 px-1.5 py-0.5 rounded font-bold uppercase">Pending</span>
                           </div>
                           <p class="text-[9px] text-slate-400 mt-0.5">Team: Green Builders</p>
                           <p class="text-[9px] text-slate-500">Submitted: May 25, 2023 | 10:45 AM</p>
                       </div>
                       <span class="text-slate-500 text-xs">›</span>
                   </div>
                   <div
                       class="bg-[#162a33] hover:bg-[#1c303a] p-3 rounded-lg flex items-center gap-3 cursor-pointer border border-transparent">
                       <img alt="Avatar" class="w-10 h-10 rounded-full border border-slate-600"
                           src="https://lh3.googleusercontent.com/aida-public/AB6AXuAwYflT1NGE1ktLocXahLA3-miV0tLEcwfKYq1BtB3d9Emwh44e9g4SC7xoZTFD4EeClpr20j3phvwho1oR_dDwW5v8dzsj5FAL8QiwRHw1m_BZz55UFp6dgTKMfnH6Ujpi-BngP3K959hI9I1msas8NzF4q__FjtTUmeNTDpeaSsGzINk7r5w7jn9OHot6UJRkN6KRsbykHdt6rrTaAfHFeBuIstLxbOgHgZJCgF_ugnnVpS08KtO7yQ" />
                       <div class="flex-1 min-w-0">
                           <div class="flex justify-between items-start">
                               <p class="text-[11px] font-semibold text-slate-300 truncate">Neighborhood Clean-Up</p>
                               <span
                                   class="text-[8px] bg-yellow-500/20 text-yellow-500 px-1.5 py-0.5 rounded font-bold uppercase">Pending</span>
                           </div>
                           <p class="text-[9px] text-slate-400 mt-0.5">User: Michael B.</p>
                           <p class="text-[9px] text-slate-500">Submitted: May 25, 2023 | 09:15 AM</p>
                       </div>
                       <span class="text-slate-500 text-xs">›</span>
                   </div>
                   <div
                       class="bg-[#162a33] hover:bg-[#1c303a] p-3 rounded-lg flex items-center gap-3 cursor-pointer border border-transparent">
                       <img alt="Avatar" class="w-10 h-10 rounded-full border border-slate-600"
                           src="https://lh3.googleusercontent.com/aida-public/AB6AXuAbjfEXNlcMpDMl8hJ4WYNp88NV4_aSBD-4B0rWtsO_w63TskIpT6-MyRa3GDufXQw-dw9tEsKIZ3HSEts5eKFjJyP4ddMtcARem5FrS3ewgx8wsnAGP_WOFyzBOj1iw6yC-0jUN7c-QQJGeaIFer332vNcPoiSyxYl2l0aMca096Zl-QWEqcxNF4XOGag2GqhCPN9_SNsC5WTUb6fDQ93QpwcTyfGOpGggszdH7t0-QFppmDfMN3fZ_A" />
                       <div class="flex-1 min-w-0">
                           <div class="flex justify-between items-start">
                               <p class="text-[11px] font-semibold text-slate-300 truncate">Water Awareness Campaign
                               </p>
                               <span
                                   class="text-[8px] bg-sky-500/20 text-sky-400 px-1.5 py-0.5 rounded font-bold uppercase">In
                                   Review</span>
                           </div>
                           <p class="text-[9px] text-slate-400 mt-0.5">Team: Impact Warriors</p>
                           <p class="text-[9px] text-slate-500">Submitted: May 23, 2023 | 04:30 PM</p>
                       </div>
                       <span class="text-slate-500 text-xs">›</span>
                   </div>
                   <div
                       class="bg-[#162a33] hover:bg-[#1c303a] p-3 rounded-lg flex items-center gap-3 cursor-pointer border border-transparent">
                       <img alt="Avatar" class="w-10 h-10 rounded-full border border-slate-600"
                           src="https://lh3.googleusercontent.com/aida-public/AB6AXuAm-FOX5e40maT9lyZMHnE5NBfy9gOqd2dqaZijX7VQJ5a0Lki-NufOvBl2nSppejkHpTkdLJGbjpcJlScRUcTnWnf4_3s6SppEmhZgjgc6uZWeBgkTt2f00ADflr4V7tUZPBuVHGN3BI6VqPdubFAS8DQydDn_EgqtuWq2Kxb6IHw0smglKXqSHMHAqk_9z9ab5tt9kXM0XCUC0BCLOrH-KSnSe3qv_cJFd7wr7OgZ8cSk7VYCpzYAtw" />
                       <div class="flex-1 min-w-0">
                           <div class="flex justify-between items-start">
                               <p class="text-[11px] font-semibold text-slate-300 truncate">Tree Planting Initiative
                               </p>
                               <span
                                   class="text-[8px] bg-yellow-500/20 text-yellow-500 px-1.5 py-0.5 rounded font-bold uppercase">Pending</span>
                           </div>
                           <p class="text-[9px] text-slate-400 mt-0.5">Team: Future Leaders</p>
                           <p class="text-[9px] text-slate-500">Submitted: May 23, 2023 | 01:20 PM</p>
                       </div>
                       <span class="text-slate-500 text-xs">›</span>
                   </div>
                   <!-- Pagination -->
                   <div class="flex items-center justify-center gap-2 pt-4">
                       <button class="p-1 text-slate-500">‹</button>
                       <button
                           class="w-6 h-6 flex items-center justify-center rounded bg-yellow-500 text-[#0b1a21] text-xs font-bold">1</button>
                       <button
                           class="w-6 h-6 flex items-center justify-center rounded text-slate-400 text-xs hover:bg-slate-800">2</button>
                       <button
                           class="w-6 h-6 flex items-center justify-center rounded text-slate-400 text-xs hover:bg-slate-800">3</button>
                       <button
                           class="w-6 h-6 flex items-center justify-center rounded text-slate-400 text-xs hover:bg-slate-800">4</button>
                       <span class="text-slate-500 text-xs">...</span>
                       <button
                           class="w-6 h-6 flex items-center justify-center rounded text-slate-400 text-xs hover:bg-slate-800">7</button>
                       <button class="p-1 text-slate-500">›</button>
                   </div>
               </div>
               <!-- END: Submissions List -->
               <!-- BEGIN: Main Review Detail (Center) -->
               <div class="col-span-6 space-y-4" data-purpose="submission-detail">
                   <div class="bg-[#162a33] border border-slate-700 rounded-lg overflow-hidden">
                       <div class="p-5 border-b border-slate-700 flex justify-between items-start">
                           <div>
                               <div class="flex items-center gap-2 mb-1">
                                   <h2 class="text-xl font-bold text-white uppercase">Community Garden Project</h2>
                                   <span class="text-[10px] text-slate-400 font-normal">Team Mission</span>
                                   <span
                                       class="text-[10px] text-green-500 bg-green-500/10 px-2 py-0.5 rounded font-bold">Community</span>
                               </div>
                               <p class="text-xs text-slate-400">Team: Green Builders • Submitted: May 25, 2023 |
                                   10:45 AM</p>
                               <p class="text-[11px] text-slate-300 mt-3 leading-relaxed">Our team created a community
                                   garden to promote healthy and bring fresh produce to local families in need.</p>
                           </div>
                           <span
                               class="text-[10px] bg-yellow-500/20 text-yellow-500 px-2 py-1 rounded font-bold uppercase tracking-widest">Pending</span>
                       </div>
                       <!-- Mission Evidence Summary Icons -->
                       <div class="p-4 bg-[#0d1e26] grid grid-cols-5 gap-2 border-b border-slate-700">
                           <div class="flex flex-col items-center p-2 rounded bg-slate-800/40">
                               <span class="text-lg">🌱</span>
                               <span class="text-[8px] text-slate-500 mt-1 uppercase">Mission Type</span>
                               <span class="text-[9px] text-slate-300 font-semibold">Community Service</span>
                           </div>
                           <div class="flex flex-col items-center p-2 rounded bg-slate-800/40">
                               <span class="text-lg">⭐</span>
                               <span class="text-[8px] text-slate-500 mt-1 uppercase">XP Reward</span>
                               <span class="text-[9px] text-slate-300 font-semibold">500 XP</span>
                           </div>
                           <div class="flex flex-col items-center p-2 rounded bg-slate-800/40">
                               <span class="text-lg">👥</span>
                               <span class="text-[8px] text-slate-500 mt-1 uppercase">Team Size</span>
                               <span class="text-[9px] text-slate-300 font-semibold">12 Members</span>
                           </div>
                           <div class="flex flex-col items-center p-2 rounded bg-slate-800/40">
                               <span class="text-lg">📅</span>
                               <span class="text-[8px] text-slate-500 mt-1 uppercase">Duration</span>
                               <span class="text-[9px] text-slate-300 font-semibold">May 11 - 25, 2023</span>
                           </div>
                           <div class="flex flex-col items-center p-2 rounded bg-slate-800/40">
                               <span class="text-lg">📍</span>
                               <span class="text-[8px] text-slate-500 mt-1 uppercase">Location</span>
                               <span class="text-[9px] text-slate-300 font-semibold">Atlanta, GA</span>
                           </div>
                       </div>
                       <!-- Evidence Content -->
                       <div class="p-5">
                           <div class="flex gap-4 border-b border-slate-700 mb-4 pb-1">
                               <button class="text-xs font-bold text-white border-b-2 border-yellow-500 pb-2">Photos
                                   (8)</button>
                               <button class="text-xs font-bold text-slate-500 pb-2">Videos (2)</button>
                               <button class="text-xs font-bold text-slate-500 pb-2">Documents (3)</button>
                           </div>
                           <!-- Media Grid -->
                           <div class="grid grid-cols-3 gap-2">
                               <img alt="Garden 1" class="rounded border border-slate-700 w-full h-24 object-cover"
                                   src="https://lh3.googleusercontent.com/aida-public/AB6AXuBYaNqw-jiARCsucPgxuSHnug8g3Y_OIo-BWERD_FQXGP2rHXmmSVvb_IJuH7pAyL_rVvNBZvOs1OhlSxe62CU0LnXk4GhWEz1mklM_dBN9y4fblygEsBqJi17XfyeHK1eHeTIJXai5aaNGxoj22vo1IplHoteJHBOx1qGkI2LExJo3Wf2-TmQA1fCEHWJpar9k_SGC1oHMy44T53Yyj2hppk6kRZF2RVR_BFuegKDOq98RJbVcxANLxw" />
                               <img alt="Garden 2" class="rounded border border-slate-700 w-full h-24 object-cover"
                                   src="https://lh3.googleusercontent.com/aida-public/AB6AXuA7puQXU6ekCdywLXqw0Ff6Sdilk0anGV3JxuoddXmt9qMfEPFsCG4MnrHNWvTHR92zJ4WZPzWX80PNw4AR2_qXPUYM8DYaV_w0ov2tK2UCEbjlsXW8RI3t6VF2zliNb-U-DmI5saudpQbmgGvR-vz9pWhGYKrsZI0_1Z3dBMtO_yXDRw7IKQtA4lpsgeWSJ_YId095Kgyik9JpvG52xlbWW1Tvmu1amrTSrEZpf79gTpcGjQ7TUFWpIA" />
                               <img alt="Garden 3" class="rounded border border-slate-700 w-full h-24 object-cover"
                                   src="https://lh3.googleusercontent.com/aida-public/AB6AXuCE-H75Q52qrcWplxatZf9myPy7M5JvkM1FZDewaPskbKDymlrxluk0z6QLpcJxsE9UU5l0A743_rRv28_aKoayf3LfnnkBWAYIwyb41g0rCvXJtO4HZgwB0I6uzaShfVYRBdYecnmvLAbApLPO89qg9Yc2tY4_xWRrGj_YOTtbiQn7SPKIq-lBEHiQ56Ku5mIlTx0SokhTAyO3CiHNw3RZsKM52ugVE9T_6IivwpElxjsABt6C0LlVcQ" />
                               <img alt="Garden 4" class="rounded border border-slate-700 w-full h-24 object-cover"
                                   src="https://lh3.googleusercontent.com/aida-public/AB6AXuDOJqNHjQWV-ZmButWq13T9djeUVkh67dQAGxrotE7RZ1Fh8qyRZzipaqN5OM8FL69OsWRZMcRYI-d1o_aXMz8AHh71J7EkMtJFShss1oAIQHaUThWB6EjIteBTeIwmqjqsLRebAsbYefrga6Gjkb0nch0DZL6KK1U7eabYBxrb_L8miAsh-D13fIpzskJXZmQbfUPrREJsdORn87SKl0D3ObLn-_j9iZoi8-rpQQq_5oSWnsXQotjSOg" />
                               <img alt="Garden 5" class="rounded border border-slate-700 w-full h-24 object-cover"
                                   src="https://lh3.googleusercontent.com/aida-public/AB6AXuApp_iXPsEsgwgkfUD3BwaFHHRbvzH7vTn2oFl9CGUfqGXvZi9mqkqqNDzuly3F_8Xl5BbB4MONss4xvbtVnOFrTEKkv3WmbVfVE7kJ284k0LF9EU53HNT_I8qjpJvtoL1XQvONXVXaDlxn8KcHcgmpNctjmG7fJUkaqE44gl2R-3q2AbST552raUIHh1RsvcI4U9pidgxaSpo5JEM1KjYbq8kgTFNevr5f58WNxQA9HuwlD_dZaqA5mQ" />
                               <img alt="Garden 6" class="rounded border border-slate-700 w-full h-24 object-cover"
                                   src="https://lh3.googleusercontent.com/aida-public/AB6AXuCiuyMD26SQu0JpmZ0ZeuZOZJFymlFCoR_JL04nF8I9qAJ61Y-HcD3hw42oRFQ0pI1xuzX-eEpfkTR47mUCfFhUlEznk32Q8pgAeK5DMucpAZ0-Gg2T8DdJV3f2I6uaOdhoxzdPhEOG4UPQNG8AUClfv2WamTDmCszu6EG3cOa8P1XT-Kj1bV6RPkcooByIlJsTpEvM1k9e5HATWscKjNigpd7upc9zCraXEFH0nFamnyyarJkegEUmUw" />
                           </div>
                           <!-- Team Members Section -->
                           <div class="mt-6 pt-6 border-t border-slate-700">
                               <div class="flex justify-between items-center mb-3">
                                   <h4 class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">Team
                                       Members</h4>
                                   <span class="text-[10px] text-slate-400">12 Members Total</span>
                               </div>
                               <div class="flex items-center -space-x-2">
                                   <img alt="Member" class="w-8 h-8 rounded-full border-2 border-[#162a33]"
                                       src="https://lh3.googleusercontent.com/aida-public/AB6AXuDzYPV6Dyg0nGeln7Q_M-WgRcAaa9waDtTXehtUupai9SsyV9_Njh-f6lRKfggEtS9TFp2UOnz3X7l1WyFhHzOY9enUrgRB-d1O5kIl0ewNpnQ23LnS7dhiRR-AkLaV33ZdPmOkKBGNl-5HerwsB7M_m9z2DBVAv5wpn_ev1u2oOCVIcYhSgJma7Ourpn6pVhHmdQsdQj3NOUxd7OW0MxXF60tdz2xa05JpTWut-mD2mNcgi1lGVRaO6Q" />
                                   <img alt="Member" class="w-8 h-8 rounded-full border-2 border-[#162a33]"
                                       src="https://lh3.googleusercontent.com/aida-public/AB6AXuCmWGchs0VJJdk91Fc6LN0RtJANCaCuoJSfDkj9zKVsXAufzGlG0OkgfAYq9Er8n6eVWQVhK6j8qTpLGRh8XpQwg-KHRV_iuIvp1ZC7E0e69leP8edyk2DZDj_nqE--uZv5Hd20CK4GEQsA2nQGUcPGN5n461DjIp35c2o83PNf7YWIhdxnyjDNZvo6jW1wtSf98nwaPns1BFzGxddhML6XPrs5neQJimjX0lA58pohA1Tslsg9_tinvA" />
                                   <img alt="Member" class="w-8 h-8 rounded-full border-2 border-[#162a33]"
                                       src="https://lh3.googleusercontent.com/aida-public/AB6AXuBf5DXB29t067iheOScBerLj4rDs6_6MBzulhabkQx9skeZsfRCYLfhn3VTpYYZQeU0Ovd6LNma7Tp2xOoNb5jU9FsHzLt_KIalTEOMYot6gFeObF9XhkE0gDHXKoORwbYPyFDenh_x6CkwoSnwjaYI_TsfVMRZ4mllTKibc-cZ5BTY_jdSLPphkWxoYmtAr7g5Fx_UAUthPCfnk01vuZJYGw7u4IAtdopcTem9VRK4zXV-GMRzKfXYBg" />
                                   <img alt="Member" class="w-8 h-8 rounded-full border-2 border-[#162a33]"
                                       src="https://lh3.googleusercontent.com/aida-public/AB6AXuCoNfLL-opwOsnBEh6aedZEv2-ZSWjx1QLIun7lq6XZuPjlIeniJaQHRQTupyPHTdqtiNrpf_lRRyj40_oX1PKnGI4yAnNJ0IMNrIo1stTQlFxUn9Rtg3ek1fLPzbLrFAkctSwOFDfEO7XBTqwdyWFFV56G4BZLdJr7kDbZNRva-T0kgbbfLw5inCf9P65Pblv7hosSxPNqJ7hvSNcqy7vvpfsfNG93ZARUXZTE_ciuEIOMOlz_57pDzw" />
                                   <img alt="Member" class="w-8 h-8 rounded-full border-2 border-[#162a33]"
                                       src="https://lh3.googleusercontent.com/aida-public/AB6AXuCJBxT6oDjR2mFft4Y2RkfeFLJZetsfVa2SssodIDR2L-QwGpBZcpBygwO2FVGkmQf3Zbzy7gOdENPoNSBpxGLhFzXzVntff2KmBLIjz6DoU9v0dMKt-HacBexyaiuJFHkC7xuaB_mSVV9AieUljlLLbevbegT9cXhLdRqKDWY123pMnwmtb-81__kVCI7zTt3oj70ShBhYBlyX4bOiIn12XddcF6SNboUm5dvLw3170AaLY7gqMIDb0g" />
                                   <img alt="Member" class="w-8 h-8 rounded-full border-2 border-[#162a33]"
                                       src="https://lh3.googleusercontent.com/aida-public/AB6AXuATT8_4cMYU90UN4-abRyupxGk_5KcGX2uh4rzzDA1hUyiXvF9WjtA51fgpwpP8M1aqp_8TEmQOxFIixAUmvi_D0n4ScYYqpKvDeHccVujowyKbRq06P1zXZpOeix6UGDydI3ef_ryMichDg95Mg3gislX3QieZhR4MjfnqzjV_x3Ny3BKa0k1nKI9R4x-GUDrT-BLq9BAF0fkSvisC5co5s8ZsGPaKO5_0abf_xvay6O0E77hWuWWJLw" />
                                   <div
                                       class="w-8 h-8 rounded-full border-2 border-[#162a33] bg-slate-800 flex items-center justify-center text-[10px] font-bold text-white">
                                       +6</div>
                               </div>
                           </div>
                           <!-- Impact Summary Section -->
                           <div class="mt-6 pt-6 border-t border-slate-700">
                               <h4 class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-4">Mission
                                   Impact Summary</h4>
                               <div class="grid grid-cols-4 gap-3">
                                   <div class="bg-emerald-500/10 p-3 rounded text-center">
                                       <span class="block text-xl">🌿</span>
                                       <span class="block text-lg font-bold text-emerald-400">350</span>
                                       <span class="block text-[8px] text-slate-400 uppercase">Plants Grown</span>
                                   </div>
                                   <div class="bg-purple-500/10 p-3 rounded text-center">
                                       <span class="block text-xl">👥</span>
                                       <span class="block text-lg font-bold text-purple-400">48</span>
                                       <span class="block text-[8px] text-slate-400 uppercase">Families Served</span>
                                   </div>
                                   <div class="bg-blue-500/10 p-3 rounded text-center">
                                       <span class="block text-xl">🕒</span>
                                       <span class="block text-lg font-bold text-blue-400">96</span>
                                       <span class="block text-[8px] text-slate-400 uppercase">Volunteer Hours</span>
                                   </div>
                                   <div class="bg-green-500/10 p-3 rounded text-center">
                                       <span class="block text-xl">📍</span>
                                       <span class="block text-lg font-bold text-green-400">1200 <span
                                               class="text-[10px]">sq ft</span></span>
                                       <span class="block text-[8px] text-slate-400 uppercase">Area Improved</span>
                                   </div>
                               </div>
                           </div>
                       </div>
                   </div>
               </div>
               <!-- END: Main Review Detail -->
               <!-- BEGIN: Review Actions (Right Sidebar) -->
               <div class="col-span-3 space-y-6" data-purpose="review-actions-sidebar">
                   <!-- Action Buttons -->
                   <div class="space-y-3">
                       <h3 class="text-[10px] font-bold text-slate-500 uppercase tracking-widest px-1">Review Actions
                       </h3>
                       <button
                           class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-2.5 rounded-md flex flex-col items-center">
                           <span class="text-xs flex items-center gap-2">✔ APPROVE MISSION</span>
                           <span class="text-[9px] font-normal opacity-80 uppercase tracking-tighter">Award XP and
                               mark as complete</span>
                       </button>
                       <button
                           class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-2.5 rounded-md flex flex-col items-center">
                           <span class="text-xs flex items-center gap-2">✖ REJECT MISSION</span>
                           <span class="text-[9px] font-normal opacity-80 uppercase tracking-tighter">Return for
                               changes or not approve</span>
                       </button>
                       <button
                           class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 rounded-md flex flex-col items-center">
                           <span class="text-xs flex items-center gap-2">🔃 REQUEST CHANGES</span>
                           <span class="text-[9px] font-normal opacity-80 uppercase tracking-tighter">Send back for
                               more information</span>
                       </button>
                   </div>
                   <!-- Reviewer Notes -->
                   <div class="space-y-3">
                       <h3 class="text-[10px] font-bold text-slate-500 uppercase tracking-widest px-1">Reviewer Notes
                       </h3>
                       <div class="bg-[#162a33] border border-slate-700 rounded-lg p-1">
                           <textarea class="w-full bg-transparent border-none text-xs text-slate-300 h-24 focus:ring-0 resize-none"
                               placeholder="Add notes about this submission..."></textarea>
                           <div class="p-2 flex justify-start">
                               <button class="bg-yellow-500 text-[#0b1a21] font-bold text-[9px] px-3 py-1 rounded">💾
                                   Save Note</button>
                           </div>
                       </div>
                   </div>
                   <!-- Submission Info -->
                   <div class="space-y-3">
                       <h3 class="text-[10px] font-bold text-slate-500 uppercase tracking-widest px-1">Submission Info
                       </h3>
                       <div class="bg-[#162a33] border border-slate-700 rounded-lg p-4 space-y-3">
                           <div class="flex justify-between items-center text-[11px]">
                               <span class="text-slate-500">Mission ID</span>
                               <span class="text-slate-200">#M-2023-0589</span>
                           </div>
                           <div class="flex justify-between items-center text-[11px]">
                               <span class="text-slate-500">Submitted By</span>
                               <span class="text-slate-200">Jessica Brown</span>
                           </div>
                           <div class="flex justify-between items-center text-[11px]">
                               <span class="text-slate-500">Team Leader</span>
                               <span class="text-slate-200">Jessica Brown</span>
                           </div>
                           <div class="flex justify-between items-center text-[11px]">
                               <span class="text-slate-500">Team</span>
                               <span class="text-slate-200">Green Builders</span>
                           </div>
                           <div class="flex justify-between items-center text-[11px]">
                               <span class="text-slate-500">Total XP Earned</span>
                               <span class="text-slate-200">Pending</span>
                           </div>
                           <div class="flex justify-between items-center text-[11px]">
                               <span class="text-slate-500">Review Priority</span>
                               <div class="flex items-center gap-1">
                                   <span class="w-2 h-2 rounded-full bg-green-500"></span>
                                   <span class="text-slate-200">Normal ▼</span>
                               </div>
                           </div>
                       </div>
                   </div>
                   <!-- Activity Log -->
                   <div class="space-y-3">
                       <h3 class="text-[10px] font-bold text-slate-500 uppercase tracking-widest px-1">Activity Log
                       </h3>
                       <div
                           class="relative pl-6 space-y-6 before:content-[''] before:absolute before:left-2.5 before:top-1 before:bottom-1 before:w-[1px] before:bg-slate-700">
                           <div class="relative">
                               <div
                                   class="absolute -left-[19px] top-1 w-3 h-3 rounded-full bg-yellow-500 border-2 border-[#0b1a21]">
                               </div>
                               <p class="text-[10px] font-bold text-yellow-500 uppercase">May 25, 2023 10:45 AM</p>
                               <p class="text-[11px] text-slate-300 mt-0.5">Mission submitted by Jessica Brown</p>
                           </div>
                           <div class="relative">
                               <div
                                   class="absolute -left-[19px] top-1 w-3 h-3 rounded-full bg-slate-500 border-2 border-[#0b1a21]">
                               </div>
                               <p class="text-[10px] font-bold text-slate-400 uppercase">May 25, 2023 11:02 AM</p>
                               <p class="text-[11px] text-slate-300 mt-0.5">Auto-assigned to Admin User</p>
                           </div>
                       </div>
                   </div>
               </div>
               <!-- END: Review Actions -->
           </div>
       </main>
   </div>
