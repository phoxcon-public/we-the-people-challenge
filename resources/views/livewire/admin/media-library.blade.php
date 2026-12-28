 <main class="flex-1 flex flex-col h-screen overflow-y-auto" data-purpose="dashboard-container">
     <!-- Top Header Navigation -->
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
     <div class="flex flex-1">
         <!-- Main Content Grid -->
         <div class="flex-1 p-6 space-y-6">
             <!-- Hero Completion Banner -->
             <section
                 class="relative rounded-xl overflow-hidden bg-black h-56 flex flex-col items-center justify-center text-center p-6"
                 data-purpose="completion-banner">
                 <div
                     class="absolute inset-0 opacity-40 bg-[url('https://placehold.co/1200x400/000000/FFFFFF?text=Golden+Particle+Background')] bg-cover">
                 </div>
                 <div class="relative z-10">
                     <div
                         class="bg-gold w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-4 border-4 border-gold/30 shadow-lg shadow-gold/20">
                         <span class="text-black font-bold">✓</span>
                     </div>
                     <h2 class="text-sm font-semibold tracking-[0.3em] uppercase text-white/90">Resources Library
                     </h2>
                     <h3 class="text-3xl font-black text-gold mt-1 mb-2">SECTION COMPLETE!</h3>
                     <div class="flex justify-center gap-1 text-gold text-lg mb-4">★★★★★</div>
                     <p class="text-xs max-w-lg mx-auto text-slate-200 leading-relaxed">The Resources Library and
                         Community Media Center are fully built, tested, and ready for our community!</p>
                 </div>
                 <!-- Bottom glow effect -->
                 <div
                     class="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-transparent via-gold to-transparent">
                 </div>
             </section>
             <!-- Tool Grid -->
             <section class="grid grid-cols-4 gap-4" data-purpose="resource-tools-grid">
                 <!-- Card 1 -->
                 <div
                     class="bg-card p-5 rounded-lg text-center flex flex-col items-center hover:bg-slate-800 transition-colors cursor-pointer group">
                     <div class="text-3xl mb-3 opacity-80 group-hover:scale-110 transition-transform">📁</div>
                     <h4 class="text-[10px] font-bold uppercase tracking-wider mb-2">Resources Library</h4>
                     <p class="text-[9px] text-slate-400 mb-4 h-8">Document, videos, templates guides and downloads.
                     </p>
                     <div
                         class="border border-teal-accent text-teal-accent text-[8px] font-bold px-3 py-1 rounded uppercase flex items-center gap-1">
                         Complete <span
                             class="bg-teal-accent text-white rounded-full w-2.5 h-2.5 flex items-center justify-center text-[6px]">✓</span>
                     </div>
                 </div>
                 <!-- Card 2 -->
                 <div
                     class="bg-card p-5 rounded-lg text-center flex flex-col items-center hover:bg-slate-800 transition-colors cursor-pointer group">
                     <div class="text-3xl mb-3 opacity-80 group-hover:scale-110 transition-transform">▶️</div>
                     <h4 class="text-[10px] font-bold uppercase tracking-wider mb-2">Community Media Center</h4>
                     <p class="text-[9px] text-slate-400 mb-4 h-8">Create videos, upload music, submit ideas &amp;
                         more.</p>
                     <div
                         class="border border-teal-accent text-teal-accent text-[8px] font-bold px-3 py-1 rounded uppercase flex items-center gap-1">
                         Complete <span
                             class="bg-teal-accent text-white rounded-full w-2.5 h-2.5 flex items-center justify-center text-[6px]">✓</span>
                     </div>
                 </div>
                 <!-- Card 3 -->
                 <div
                     class="bg-card p-5 rounded-lg text-center flex flex-col items-center hover:bg-slate-800 transition-colors cursor-pointer group">
                     <div class="text-3xl mb-3 opacity-80 group-hover:scale-110 transition-transform">🤖</div>
                     <h4 class="text-[10px] font-bold uppercase tracking-wider mb-2">AI Video Studio</h4>
                     <p class="text-[9px] text-slate-400 mb-4 h-8">AI video creation from scripts, images, voice and
                         music.</p>
                     <div
                         class="border border-teal-accent text-teal-accent text-[8px] font-bold px-3 py-1 rounded uppercase flex items-center gap-1">
                         Complete <span
                             class="bg-teal-accent text-white rounded-full w-2.5 h-2.5 flex items-center justify-center text-[6px]">✓</span>
                     </div>
                 </div>
                 <!-- Card 4 -->
                 <div
                     class="bg-card p-5 rounded-lg text-center flex flex-col items-center hover:bg-slate-800 transition-colors cursor-pointer group">
                     <div class="text-3xl mb-3 opacity-80 group-hover:scale-110 transition-transform">🎵</div>
                     <h4 class="text-[10px] font-bold uppercase tracking-wider mb-2">Music Platform</h4>
                     <p class="text-[9px] text-slate-400 mb-4 h-8">Upload, manage and share original music content.
                     </p>
                     <div
                         class="border border-teal-accent text-teal-accent text-[8px] font-bold px-3 py-1 rounded uppercase flex items-center gap-1">
                         Complete <span
                             class="bg-teal-accent text-white rounded-full w-2.5 h-2.5 flex items-center justify-center text-[6px]">✓</span>
                     </div>
                 </div>
                 <!-- Row 2 -->
                 <div class="bg-card p-5 rounded-lg text-center flex flex-col items-center">
                     <div class="text-3xl mb-3 opacity-80">🎙️</div>
                     <h4 class="text-[10px] font-bold uppercase tracking-wider mb-2">Podcast Network</h4>
                     <p class="text-[9px] text-slate-400 mb-4 h-8">Record, upload and publish podcast episodes.</p>
                     <div
                         class="border border-teal-accent text-teal-accent text-[8px] font-bold px-3 py-1 rounded uppercase flex items-center gap-1">
                         Complete ✓</div>
                 </div>
                 <div class="bg-card p-5 rounded-lg text-center flex flex-col items-center">
                     <div class="text-3xl mb-3 opacity-80">💡</div>
                     <h4 class="text-[10px] font-bold uppercase tracking-wider mb-2">Community Idea Hub</h4>
                     <p class="text-[9px] text-slate-400 mb-4 h-8">Submit ideas, propose projects, vote and build
                         team.</p>
                     <div
                         class="border border-teal-accent text-teal-accent text-[8px] font-bold px-3 py-1 rounded uppercase flex items-center gap-1">
                         Complete ✓</div>
                 </div>
                 <div class="bg-card p-5 rounded-lg text-center flex flex-col items-center">
                     <div class="text-3xl mb-3 opacity-80">👤</div>
                     <h4 class="text-[10px] font-bold uppercase tracking-wider mb-2">Leader Request Center</h4>
                     <p class="text-[9px] text-slate-400 mb-4 h-8">Request mentorship, support, and leadership
                         assistance.</p>
                     <div
                         class="border border-teal-accent text-teal-accent text-[8px] font-bold px-3 py-1 rounded uppercase flex items-center gap-1">
                         Complete ✓</div>
                 </div>
                 <div class="bg-card p-5 rounded-lg text-center flex flex-col items-center">
                     <div class="text-3xl mb-3 opacity-80">🛡️</div>
                     <h4 class="text-[10px] font-bold uppercase tracking-wider mb-2">Content Approval Center</h4>
                     <p class="text-[9px] text-slate-400 mb-4 h-8">Review, approve and manage all community
                         submissions.</p>
                     <div
                         class="border border-teal-accent text-teal-accent text-[8px] font-bold px-3 py-1 rounded uppercase flex items-center gap-1">
                         Complete ✓</div>
                 </div>
             </section>
             <!-- Bottom Footer Statistics -->
             <footer class="flex items-center justify-between pt-6 border-t border-slate-800"
                 data-purpose="footer-stats">
                 <div class="flex items-center gap-4">
                     <div class="bg-gold p-1 rounded shadow-lg shadow-gold/20">
                         <img alt="Trophy" class="w-10"
                             src="https://lh3.googleusercontent.com/aida-public/AB6AXuBk3DK07EqmKx8chwAk5YO86-rHMUJcfxZW11fXbzi4QqjqCHa5VlkgDSmN1nTSbNnCQlc0C5oS-T3J5qJmjC-OMKjUDM-gzSAyXiuJWLRQsZQgRUzneiwIPk-U-vN1dcn9pW74EGuKB1F7tJpXMYLzcHKuBNhOFYXhAHRAMtm1UhB9XgPCMhbpfbdW_PKdjmjLjfwwpn04KsKBUwp9pTeqw2zrXOGJUgO5UhpwQJ1mF5NArwpElbIPzw" />
                     </div>
                     <div>
                         <h5 class="text-gold font-black uppercase text-sm tracking-tight">Building the future
                             together</h5>
                         <p class="text-[9px] text-slate-400">Your content. Your voice. Your impact. Our legacy.</p>
                     </div>
                 </div>
                 <div class="flex gap-12">
                     <div class="text-center">
                         <div class="flex justify-center mb-1"><span class="text-lg">👥</span></div>
                         <p class="text-lg font-bold">2105</p>
                         <p class="text-[8px] uppercase tracking-widest text-slate-400">Community Creators</p>
                     </div>
                     <div class="text-center">
                         <div class="flex justify-center mb-1"><span class="text-lg">▶️</span></div>
                         <p class="text-lg font-bold">4582</p>
                         <p class="text-[8px] uppercase tracking-widest text-slate-400">Videos Created</p>
                     </div>
                     <div class="text-center">
                         <div class="flex justify-center mb-1"><span class="text-lg">🎵</span></div>
                         <p class="text-lg font-bold">1842</p>
                         <p class="text-[8px] uppercase tracking-widest text-slate-400">Songs Uploaded</p>
                     </div>
                     <div class="text-center">
                         <div class="flex justify-center mb-1"><span class="text-lg">💡</span></div>
                         <p class="text-lg font-bold">8451</p>
                         <p class="text-[8px] uppercase tracking-widest text-slate-400">Ideas Submitted</p>
                     </div>
                 </div>
             </footer>
         </div>
         <!-- Right Sidebar Sidebar -->
         <aside class="w-72 p-6 bg-slate-900/30 border-l border-slate-800 space-y-6" data-purpose="right-info-panel">
             <!-- Resource Library Subpages -->
             <div class="space-y-4">
                 <h4
                     class="text-[10px] font-bold uppercase tracking-widest text-slate-300 border-b border-slate-700 pb-2">
                     Resource Library Subpages</h4>
                 <ul class="text-[9px] space-y-3">
                     <li class="flex justify-between items-center text-slate-400 hover:text-white cursor-pointer">
                         Resources Library (Main) <span class="text-teal-accent text-[8px]">COMPLETE ✓</span></li>
                     <li class="flex justify-between items-center text-slate-400 hover:text-white cursor-pointer">
                         Community Media Center <span class="text-teal-accent text-[8px]">COMPLETE ✓</span></li>
                     <li class="flex justify-between items-center text-slate-400 hover:text-white cursor-pointer">AI
                         Video Studio <span class="text-teal-accent text-[8px]">COMPLETE ✓</span></li>
                     <li class="flex justify-between items-center text-slate-400 hover:text-white cursor-pointer">
                         Music Platform <span class="text-teal-accent text-[8px]">COMPLETE ✓</span></li>
                     <li class="flex justify-between items-center text-slate-400 hover:text-white cursor-pointer">
                         Podcast Network <span class="text-teal-accent text-[8px]">COMPLETE ✓</span></li>
                     <li class="flex justify-between items-center text-slate-400 hover:text-white cursor-pointer">
                         Community Idea Hub <span class="text-teal-accent text-[8px]">COMPLETE ✓</span></li>
                     <li class="flex justify-between items-center text-slate-400 hover:text-white cursor-pointer">
                         Leader Request Center <span class="text-teal-accent text-[8px]">COMPLETE ✓</span></li>
                     <li class="flex justify-between items-center text-slate-400 hover:text-white cursor-pointer">
                         Content Approval Center <span class="text-teal-accent text-[8px]">COMPLETE ✓</span></li>
                 </ul>
             </div>
             <!-- What's Included Checklist -->
             <div class="space-y-4">
                 <h4
                     class="text-[10px] font-bold uppercase tracking-widest text-slate-300 border-b border-slate-700 pb-2">
                     What's Included</h4>
                 <ul class="text-[9px] space-y-2">
                     <li class="flex items-center gap-2 text-slate-300"><span class="text-teal-accent">✓</span>
                         Create Videos (AI + Manual)</li>
                     <li class="flex items-center gap-2 text-slate-300"><span class="text-teal-accent">✓</span>
                         Upload Videos &amp; Manage Library</li>
                     <li class="flex items-center gap-2 text-slate-300"><span class="text-teal-accent">✓</span>
                         Upload &amp; Manage Music</li>
                     <li class="flex items-center gap-2 text-slate-300"><span class="text-teal-accent">✓</span>
                         Upload Podcast &amp; Interviews</li>
                     <li class="flex items-center gap-2 text-slate-300"><span class="text-teal-accent">✓</span> Posts
                         Ideas &amp; Project Requests</li>
                     <li class="flex items-center gap-2 text-slate-300"><span class="text-teal-accent">✓</span>
                         Request Leaders &amp; Mentorship</li>
                     <li class="flex items-center gap-2 text-slate-300"><span class="text-teal-accent">✓</span>
                         Community Voting &amp; Team</li>
                     <li class="flex items-center gap-2 text-slate-300"><span class="text-teal-accent">✓</span>
                         Content Moderation &amp; Approval</li>
                     <li class="flex items-center gap-2 text-slate-300"><span class="text-teal-accent">✓</span> Email
                         Notifications &amp; Alerts</li>
                 </ul>
             </div>
             <!-- Promotional Card -->
             <div
                 class="relative rounded-lg overflow-hidden h-36 bg-black border border-slate-700 p-4 text-center flex flex-col items-center justify-center">
                 <div
                     class="absolute inset-0 opacity-40 bg-[url('https://placehold.co/300x150/000000/FFFFFF?text=Sparkles')] bg-cover">
                 </div>
                 <div class="relative z-10 space-y-2">
                     <img alt="Badge" class="w-8 mx-auto mb-1"
                         src="https://lh3.googleusercontent.com/aida-public/AB6AXuDNJejPZfylUdgbkKKyl6_0fwAB785eoC8QPYgPff66kZhp9HjDbIMYsLjRNYIKTlijTucaSJ7VprJc-pXKh2AD9NgD1KuZP5I5bsVvyMQGxkebX2eC_5zHJeWU2qF-hleQBXUBPjMCj72MnpFSaMAnNLtTAiX4nJ3NHQHcfMFg87fh17IgeqpbKdewfAHIpVQ3fNZzvWSicQle62eHARQy6xp9ZAT7OKcKHUxIVZFAJyRHsp7RtCRnKg" />
                     <h5 class="text-xs font-black text-gold uppercase">100% Complete</h5>
                     <h6 class="text-[10px] font-bold text-white uppercase tracking-tighter">Resources Library
                         Section</h6>
                     <p class="text-[8px] text-slate-300">Thank you for building with us.<br />The community is
                         ready!</p>
                 </div>
             </div>
         </aside>
     </div>
 </main>
