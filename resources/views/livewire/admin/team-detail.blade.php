  <div class="main-content flex-1 flex flex-col min-w-0 lg:ml-0">

      <!-- Top Header -->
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

      <!-- Page Content -->
      <main class="flex-1 p-4 lg:p-6 overflow-x-hidden">

          <!-- Page Title -->
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 animate-fade-in">
              <div>
                  <h2 class="text-xl font-bold text-white tracking-tight">TEAM DETAILS</h2>
              </div>
              <div class="flex items-center gap-2">
                  <button class="btn-outline px-4 py-2 rounded-lg text-xs font-semibold flex items-center gap-2">
                      <i class="fas fa-ellipsis-h"></i> Actions
                  </button>
                  <button
                      class="btn-primary px-4 py-2 rounded-lg text-xs font-semibold text-white flex items-center gap-2 shadow-glow-green">
                      <i class="fas fa-pencil-alt text-[0.6rem]"></i> Edit Team
                  </button>
              </div>
          </div>

          <!-- Tabs -->
          <div class="flex gap-6 border-b border-dark-500/50 mb-6 overflow-x-auto animate-fade-in">
              <button class="tab-item active pb-3 text-xs font-semibold whitespace-nowrap">OVERVIEW</button>
              <button class="tab-item pb-3 text-xs font-semibold text-gray-500 whitespace-nowrap">MEMBERS</button>
              <button class="tab-item pb-3 text-xs font-semibold text-gray-500 whitespace-nowrap">PERFORMANCE</button>
              <button class="tab-item pb-3 text-xs font-semibold text-gray-500 whitespace-nowrap">ACTIVITY</button>
              <button class="tab-item pb-3 text-xs font-semibold text-gray-500 whitespace-nowrap">RESOURCES</button>
              <button class="tab-item pb-3 text-xs font-semibold text-gray-500 whitespace-nowrap">SETTINGS</button>
          </div>

          <!-- Team Header Card -->
          <div class="glass-card-strong rounded-xl p-5 lg:p-6 mb-6 animate-fade-in">
              <div class="flex flex-col xl:flex-row gap-6">
                  <!-- Left: Team Info -->
                  <div class="flex-1 flex flex-col sm:flex-row gap-5">
                      <div
                          class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl bg-gradient-to-br from-brand-green/20 to-brand-green/5 border border-brand-green/30 flex items-center justify-center flex-shrink-0">
                          <i class="fas fa-tree text-3xl sm:text-4xl text-brand-green"></i>
                      </div>
                      <div class="flex-1 min-w-0">
                          <div class="flex flex-wrap items-center gap-3 mb-2">
                              <h3 class="text-xl lg:text-2xl font-bold text-white">GREEN BUILDERS</h3>
                              <span class="tag text-[0.65rem] px-2.5 py-1 rounded-full font-semibold">CSR
                                  2024-2025</span>
                          </div>
                          <p class="text-sm text-gray-400 mb-3">Eco-friendly construction activities for a better
                              future.</p>
                          <div class="flex flex-wrap items-center gap-x-4 gap-y-2 text-xs text-gray-500">
                              <span class="flex items-center gap-1.5"><i
                                      class="fas fa-calendar-alt text-brand-green/60"></i> Created: Feb 14,
                                  2024</span>
                              <span class="flex items-center gap-1.5"><i class="fas fa-tag text-brand-green/60"></i>
                                  Team Type: Community
                                  Team</span>
                          </div>
                      </div>
                  </div>

                  <!-- Right: Level & Stats -->
                  <div
                      class="flex flex-col sm:flex-row items-start sm:items-center gap-6 xl:border-l xl:border-dark-500/50 xl:pl-6">
                      <div class="flex items-center gap-5 flex-wrap">
                          <div class="text-center">
                              <div class="text-2xl font-bold text-white">12</div>
                              <div class="text-[0.65rem] text-gray-500 uppercase tracking-wide mt-0.5">Tasks
                              </div>
                          </div>
                          <div class="w-px h-10 bg-dark-500/50 hidden sm:block"></div>
                          <div class="text-center">
                              <div class="text-2xl font-bold text-white">8</div>
                              <div class="text-[0.65rem] text-gray-500 uppercase tracking-wide mt-0.5">Projects
                              </div>
                          </div>
                          <div class="w-px h-10 bg-dark-500/50 hidden sm:block"></div>
                          <div class="text-center">
                              <div class="text-2xl font-bold text-white">1,245</div>
                              <div class="text-[0.65rem] text-gray-500 uppercase tracking-wide mt-0.5">XP Points
                              </div>
                          </div>
                      </div>
                      <div class="level-badge rounded-xl p-3 flex items-center gap-3">
                          <div
                              class="w-12 h-12 rounded-full bg-brand-green/20 border-2 border-brand-green/40 flex items-center justify-center">
                              <i class="fas fa-crown text-brand-green text-lg"></i>
                          </div>
                          <div>
                              <div class="text-[0.6rem] text-brand-green-light font-semibold uppercase tracking-wider">
                                  Level 3</div>
                              <div class="text-sm font-bold text-white">Impact Builder</div>
                          </div>
                      </div>
                  </div>
              </div>
          </div>

          <!-- Stats Row -->
          <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3 mb-6">
              <div class="stat-card rounded-xl p-4 animate-fade-in" style="animation-delay: 0.05s">
                  <div class="flex items-center gap-3 mb-3">
                      <div
                          class="w-9 h-9 rounded-lg bg-brand-green/10 border border-brand-green/20 flex items-center justify-center">
                          <i class="fas fa-chart-line text-brand-green text-sm"></i>
                      </div>
                      <span class="text-[0.65rem] text-gray-500 uppercase tracking-wide font-semibold">Total XP
                          Earned</span>
                  </div>
                  <div class="text-xl font-bold text-white">12,450</div>
              </div>
              <div class="stat-card rounded-xl p-4 animate-fade-in" style="animation-delay: 0.1s">
                  <div class="flex items-center gap-3 mb-3">
                      <div
                          class="w-9 h-9 rounded-lg bg-brand-green/10 border border-brand-green/20 flex items-center justify-center">
                          <i class="fas fa-check-circle text-brand-green text-sm"></i>
                      </div>
                      <span class="text-[0.65rem] text-gray-500 uppercase tracking-wide font-semibold">Missions
                          Completed</span>
                  </div>
                  <div class="text-xl font-bold text-white">18</div>
              </div>
              <div class="stat-card rounded-xl p-4 animate-fade-in" style="animation-delay: 0.15s">
                  <div class="flex items-center gap-3 mb-3">
                      <div
                          class="w-9 h-9 rounded-lg bg-brand-green/10 border border-brand-green/20 flex items-center justify-center">
                          <i class="fas fa-shield-alt text-brand-green text-sm"></i>
                      </div>
                      <span class="text-[0.65rem] text-gray-500 uppercase tracking-wide font-semibold">Badges
                          Earned</span>
                  </div>
                  <div class="text-xl font-bold text-white">8</div>
              </div>
              <div class="stat-card rounded-xl p-4 animate-fade-in" style="animation-delay: 0.2s">
                  <div class="flex items-center gap-3 mb-3">
                      <div
                          class="w-9 h-9 rounded-lg bg-brand-green/10 border border-brand-green/20 flex items-center justify-center">
                          <i class="fas fa-heart text-brand-green text-sm"></i>
                      </div>
                      <span class="text-[0.65rem] text-gray-500 uppercase tracking-wide font-semibold">Community
                          Impact</span>
                  </div>
                  <div class="text-xl font-bold text-white">2,440</div>
              </div>
              <div class="stat-card rounded-xl p-4 animate-fade-in" style="animation-delay: 0.25s">
                  <div class="flex items-center gap-3 mb-3">
                      <div
                          class="w-9 h-9 rounded-lg bg-brand-green/10 border border-brand-green/20 flex items-center justify-center">
                          <i class="fas fa-calendar-check text-brand-green text-sm"></i>
                      </div>
                      <span class="text-[0.65rem] text-gray-500 uppercase tracking-wide font-semibold">Avg
                          Attendance</span>
                  </div>
                  <div class="text-xl font-bold text-white">92%</div>
              </div>
              <div class="stat-card rounded-xl p-4 animate-fade-in" style="animation-delay: 0.3s">
                  <div class="flex items-center gap-3 mb-3">
                      <div
                          class="w-9 h-9 rounded-lg bg-brand-green/10 border border-brand-green/20 flex items-center justify-center">
                          <i class="fas fa-user-clock text-brand-green text-sm"></i>
                      </div>
                      <span class="text-[0.65rem] text-gray-500 uppercase tracking-wide font-semibold">Members
                          Since</span>
                  </div>
                  <div class="text-xl font-bold text-white">18</div>
              </div>
          </div>

          <!-- Main Grid: Overview + Leader -->
          <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-6">

              <!-- Team Overview (Left 2/3) -->
              <div class="xl:col-span-2 space-y-6">

                  <!-- XP Growth Chart -->
                  <div class="glass-card rounded-xl p-5 animate-fade-in" style="animation-delay: 0.35s">
                      <div class="flex items-center justify-between mb-4">
                          <div>
                              <h4 class="text-sm font-bold text-white">TEAM OVERVIEW</h4>
                              <p class="text-[0.65rem] text-gray-500 mt-0.5">XP Growth</p>
                          </div>
                          <a href="#"
                              class="text-[0.7rem] text-brand-green hover:text-brand-green-light font-semibold transition-colors">View
                              All</a>
                      </div>
                      <div class="xp-chart-container">
                          <canvas id="xpChart"></canvas>
                      </div>
                  </div>

                  <!-- Recent Mission -->
                  <div class="glass-card rounded-xl p-5 animate-fade-in" style="animation-delay: 0.4s">
                      <h4 class="text-sm font-bold text-white mb-4">RECENT MISSION</h4>
                      <div class="space-y-2">
                          <div
                              class="mission-item flex items-center gap-4 p-3 rounded-xl bg-dark-700/40 border border-dark-500/30">
                              <img src="https://images.unsplash.com/photo-1593113598332-cd288d649433?w=80&h=80&fit=crop"
                                  alt="Community Cleanup" class="w-14 h-14 rounded-xl object-cover flex-shrink-0">
                              <div class="flex-1 min-w-0">
                                  <div class="flex items-center gap-2 mb-1">
                                      <h5 class="text-xs font-semibold text-white truncate">Community Cleanup
                                      </h5>
                                      <i class="fas fa-check-circle text-brand-green text-xs flex-shrink-0"></i>
                                  </div>
                                  <p class="text-[0.7rem] text-gray-500">May 20, 2024</p>
                              </div>
                              <div class="text-right flex-shrink-0">
                                  <span
                                      class="text-[0.65rem] text-brand-green font-semibold bg-brand-green/10 px-2.5 py-1 rounded-full border border-brand-green/20">Completed</span>
                              </div>
                          </div>

                          <div
                              class="mission-item flex items-center gap-4 p-3 rounded-xl bg-dark-700/40 border border-dark-500/30">
                              <img src="https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?w=80&h=80&fit=crop"
                                  alt="Planting Awareness" class="w-14 h-14 rounded-xl object-cover flex-shrink-0">
                              <div class="flex-1 min-w-0">
                                  <div class="flex items-center gap-2 mb-1">
                                      <h5 class="text-xs font-semibold text-white truncate">Planting Awareness
                                      </h5>
                                      <i class="fas fa-check-circle text-brand-green text-xs flex-shrink-0"></i>
                                  </div>
                                  <p class="text-[0.7rem] text-gray-500">May 15, 2024</p>
                              </div>
                              <div class="text-right flex-shrink-0">
                                  <span
                                      class="text-[0.65rem] text-brand-green font-semibold bg-brand-green/10 px-2.5 py-1 rounded-full border border-brand-green/20">Completed</span>
                              </div>
                          </div>

                          <div
                              class="mission-item flex items-center gap-4 p-3 rounded-xl bg-dark-700/40 border border-dark-500/30">
                              <img src="https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?w=80&h=80&fit=crop"
                                  alt="Food Drive" class="w-14 h-14 rounded-xl object-cover flex-shrink-0">
                              <div class="flex-1 min-w-0">
                                  <div class="flex items-center gap-2 mb-1">
                                      <h5 class="text-xs font-semibold text-white truncate">Food Drive</h5>
                                      <i class="fas fa-check-circle text-brand-green text-xs flex-shrink-0"></i>
                                  </div>
                                  <p class="text-[0.7rem] text-gray-500">Apr 28, 2024</p>
                              </div>
                              <div class="text-right flex-shrink-0">
                                  <span
                                      class="text-[0.65rem] text-brand-green font-semibold bg-brand-green/10 px-2.5 py-1 rounded-full border border-brand-green/20">Completed</span>
                              </div>
                          </div>

                          <div
                              class="mission-item flex items-center gap-4 p-3 rounded-xl bg-dark-700/40 border border-dark-500/30">
                              <img src="https://images.unsplash.com/photo-1532996122724-e3c354a0b15b?w=80&h=80&fit=crop"
                                  alt="Recycling Workshop" class="w-14 h-14 rounded-xl object-cover flex-shrink-0">
                              <div class="flex-1 min-w-0">
                                  <div class="flex items-center gap-2 mb-1">
                                      <h5 class="text-xs font-semibold text-white truncate">Recycling Workshop
                                      </h5>
                                      <i class="fas fa-check-circle text-brand-green text-xs flex-shrink-0"></i>
                                  </div>
                                  <p class="text-[0.7rem] text-gray-500">Apr 10, 2024</p>
                              </div>
                              <div class="text-right flex-shrink-0">
                                  <span
                                      class="text-[0.65rem] text-brand-green font-semibold bg-brand-green/10 px-2.5 py-1 rounded-full border border-brand-green/20">Completed</span>
                              </div>
                          </div>
                      </div>
                  </div>
              </div>

              <!-- Right Column: Team Leader + Recent Activity -->
              <div class="space-y-6">

                  <!-- Team Leader Card -->
                  <div class="glass-card rounded-xl p-5 animate-fade-in" style="animation-delay: 0.45s">
                      <h4 class="text-[0.65rem] font-bold text-gray-500 uppercase tracking-wider mb-4">TEAM
                          LEADER</h4>
                      <div class="flex items-center gap-4 mb-5">
                          <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=120&h=120&fit=crop&crop=face"
                              alt="Jordan Smith"
                              class="w-16 h-16 rounded-2xl object-cover border-2 border-brand-green/30">
                          <div>
                              <h5 class="text-sm font-bold text-white">Jordan Smith</h5>
                              <p class="text-[0.7rem] text-brand-green font-medium">Team Leader</p>
                              <p class="text-[0.65rem] text-gray-500 mt-0.5">jordan.smith@company.com</p>
                              <p class="text-[0.65rem] text-gray-500">(555) 123-4567</p>
                          </div>
                      </div>

                      <div class="border-t border-dark-500/40 pt-4 mb-4">
                          <h6 class="text-[0.65rem] font-bold text-gray-500 uppercase tracking-wider mb-2">TEAM
                              DESCRIPTION</h6>
                          <p class="text-xs text-gray-400 leading-relaxed">Green Builders is a dedicated team
                              focused on sustainable construction and eco-friendly community projects. We combine
                              our passion for environmental stewardship with hands-on building activities.</p>
                      </div>

                      <div>
                          <h6 class="text-[0.65rem] font-bold text-gray-500 uppercase tracking-wider mb-2">FOCUS
                              AREAS</h6>
                          <div class="flex flex-wrap gap-2">
                              <span class="tag text-[0.65rem] px-2.5 py-1 rounded-full">Environment</span>
                              <span class="tag text-[0.65rem] px-2.5 py-1 rounded-full">Education</span>
                              <span class="tag text-[0.65rem] px-2.5 py-1 rounded-full">Community Service</span>
                          </div>
                      </div>
                  </div>

                  <!-- Recent Activity -->
                  <div class="glass-card rounded-xl p-5 animate-fade-in" style="animation-delay: 0.5s">
                      <div class="flex items-center justify-between mb-4">
                          <h4 class="text-[0.65rem] font-bold text-gray-500 uppercase tracking-wider">RECENT
                              ACTIVITY</h4>
                          <a href="#"
                              class="text-[0.7rem] text-brand-green hover:text-brand-green-light font-semibold transition-colors">View
                              All</a>
                      </div>
                      <div class="space-y-0">
                          <div class="activity-item flex gap-3 pb-4">
                              <div class="relative flex-shrink-0">
                                  <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=60&h=60&fit=crop&crop=face"
                                      alt="" class="w-8 h-8 rounded-lg object-cover">
                                  <div
                                      class="absolute -bottom-0.5 -right-0.5 w-3.5 h-3.5 rounded-full bg-brand-green border-2 border-dark-700 flex items-center justify-center">
                                      <i class="fas fa-check text-[0.4rem] text-white"></i>
                                  </div>
                              </div>
                              <div>
                                  <p class="text-xs text-gray-300"><span class="font-semibold text-white">Jordan
                                          Smith</span> completed a mission</p>
                                  <p class="text-[0.7rem] text-brand-green mt-0.5">Community Cleanup <span
                                          class="text-gray-600">earned 200 XP</span></p>
                                  <p class="text-[0.6rem] text-gray-600 mt-0.5">2 hours ago</p>
                              </div>
                          </div>

                          <div class="activity-item flex gap-3 pb-4">
                              <div class="relative flex-shrink-0">
                                  <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=60&h=60&fit=crop&crop=face"
                                      alt="" class="w-8 h-8 rounded-lg object-cover">
                                  <div
                                      class="absolute -bottom-0.5 -right-0.5 w-3.5 h-3.5 rounded-full bg-yellow-500 border-2 border-dark-700 flex items-center justify-center">
                                      <i class="fas fa-medal text-[0.4rem] text-white"></i>
                                  </div>
                              </div>
                              <div>
                                  <p class="text-xs text-gray-300"><span class="font-semibold text-white">Benny
                                          Johnson</span> earned a badge</p>
                                  <p class="text-[0.7rem] text-yellow-500 mt-0.5">First Planting</p>
                                  <p class="text-[0.6rem] text-gray-600 mt-0.5">5 hours ago</p>
                              </div>
                          </div>

                          <div class="activity-item flex gap-3 pb-4">
                              <div class="relative flex-shrink-0">
                                  <img src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?w=60&h=60&fit=crop&crop=face"
                                      alt="" class="w-8 h-8 rounded-lg object-cover">
                                  <div
                                      class="absolute -bottom-0.5 -right-0.5 w-3.5 h-3.5 rounded-full bg-blue-500 border-2 border-dark-700 flex items-center justify-center">
                                      <i class="fas fa-user-plus text-[0.4rem] text-white"></i>
                                  </div>
                              </div>
                              <div>
                                  <p class="text-xs text-gray-300"><span class="font-semibold text-white">Michael
                                          Brown</span> joined the team
                                  </p>
                                  <p class="text-[0.6rem] text-gray-600 mt-1">1 day ago</p>
                              </div>
                          </div>

                          <div class="activity-item flex gap-3">
                              <div class="relative flex-shrink-0">
                                  <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=60&h=60&fit=crop&crop=face"
                                      alt="" class="w-8 h-8 rounded-lg object-cover">
                                  <div
                                      class="absolute -bottom-0.5 -right-0.5 w-3.5 h-3.5 rounded-full bg-brand-green border-2 border-dark-700 flex items-center justify-center">
                                      <i class="fas fa-check text-[0.4rem] text-white"></i>
                                  </div>
                              </div>
                              <div>
                                  <p class="text-xs text-gray-300"><span class="font-semibold text-white">Kelly
                                          Davis</span> completed</p>
                                  <p class="text-[0.7rem] text-brand-green mt-0.5">Food Drive</p>
                                  <p class="text-[0.6rem] text-gray-600 mt-0.5">1 day ago</p>
                              </div>
                          </div>
                      </div>
                  </div>
              </div>
          </div>

          <!-- Bottom Row: Team Members + Quick Actions -->
          <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

              <!-- Team Members Table -->
              <div class="xl:col-span-2 glass-card rounded-xl p-5 animate-fade-in" style="animation-delay: 0.55s">
                  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-4">
                      <h4 class="text-sm font-bold text-white">TEAM MEMBERS <span
                              class="text-gray-500 font-normal">(12)</span></h4>
                      <div class="flex items-center gap-2">
                          <div class="relative">
                              <i
                                  class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-500 text-xs"></i>
                              <input type="text" placeholder="Search members..."
                                  class="search-input bg-dark-700/60 border border-dark-500/50 rounded-lg pl-9 pr-4 py-2 text-xs text-gray-300 placeholder-gray-500 w-44">
                          </div>
                          <button
                              class="w-9 h-9 rounded-lg bg-dark-700/60 border border-dark-500/50 flex items-center justify-center text-gray-400 hover:text-white transition-colors">
                              <i class="fas fa-filter text-xs"></i>
                          </button>
                          <button
                              class="w-9 h-9 rounded-lg bg-dark-700/60 border border-dark-500/50 flex items-center justify-center text-gray-400 hover:text-white transition-colors">
                              <i class="fas fa-th-large text-xs"></i>
                          </button>
                          <button
                              class="w-9 h-9 rounded-lg bg-dark-700/60 border border-dark-500/50 flex items-center justify-center text-gray-400 hover:text-white transition-colors">
                              <i class="fas fa-list text-xs"></i>
                          </button>
                          <button
                              class="w-9 h-9 rounded-lg bg-dark-700/60 border border-dark-500/50 flex items-center justify-center text-gray-400 hover:text-white transition-colors">
                              <i class="fas fa-cog text-xs"></i>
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
                                      Team Member</th>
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
                                          <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=60&h=60&fit=crop&crop=face"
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
                                          <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=60&h=60&fit=crop&crop=face"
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
                                          <img src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?w=60&h=60&fit=crop&crop=face"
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
                                          <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=60&h=60&fit=crop&crop=face"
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
                              disabled>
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

              <!-- Quick Actions -->
              <div class="glass-card rounded-xl p-5 animate-fade-in" style="animation-delay: 0.6s">
                  <h4 class="text-[0.65rem] font-bold text-gray-500 uppercase tracking-wider mb-4">QUICK ACTIONS
                  </h4>
                  <div class="grid grid-cols-2 gap-3">
                      <button
                          class="quick-action-btn flex flex-col items-center gap-2.5 p-4 rounded-xl bg-dark-700/40 text-gray-300 hover:text-white">
                          <div
                              class="w-10 h-10 rounded-xl bg-brand-green/10 border border-brand-green/20 flex items-center justify-center">
                              <i class="fas fa-plus text-brand-green"></i>
                          </div>
                          <span class="text-[0.7rem] font-semibold">Create Activity</span>
                      </button>
                      <button
                          class="quick-action-btn flex flex-col items-center gap-2.5 p-4 rounded-xl bg-dark-700/40 text-gray-300 hover:text-white">
                          <div
                              class="w-10 h-10 rounded-xl bg-blue-500/10 border border-blue-500/20 flex items-center justify-center">
                              <i class="fas fa-tasks text-blue-400"></i>
                          </div>
                          <span class="text-[0.7rem] font-semibold">Assign Mission</span>
                      </button>
                      <button
                          class="quick-action-btn flex flex-col items-center gap-2.5 p-4 rounded-xl bg-dark-700/40 text-gray-300 hover:text-white">
                          <div
                              class="w-10 h-10 rounded-xl bg-purple-500/10 border border-purple-500/20 flex items-center justify-center">
                              <i class="fas fa-chart-bar text-purple-400"></i>
                          </div>
                          <span class="text-[0.7rem] font-semibold">View Reports</span>
                      </button>
                      <button
                          class="quick-action-btn flex flex-col items-center gap-2.5 p-4 rounded-xl bg-dark-700/40 text-gray-300 hover:text-white">
                          <div
                              class="w-10 h-10 rounded-xl bg-orange-500/10 border border-orange-500/20 flex items-center justify-center">
                              <i class="fas fa-envelope text-orange-400"></i>
                          </div>
                          <span class="text-[0.7rem] font-semibold">Send Message</span>
                      </button>
                  </div>
              </div>
          </div>

      </main>
  </div>
