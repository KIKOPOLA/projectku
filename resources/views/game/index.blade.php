<x-app-layout>
    <div class="py-12 min-h-screen bg-slate-900 text-slate-200 bg-[url('https://www.transparenttextures.com/patterns/stardust.png')]" 
         x-data="alderiaGame()" x-init="initGame()">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Top Status Bar -->
            <div class="bg-slate-800/80 backdrop-blur-md border border-slate-700 rounded-xl p-4 mb-6 shadow-xl flex justify-between items-center flex-wrap gap-4">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-xl font-bold shadow-lg shadow-purple-500/30">
                        <span x-text="player.level"></span>
                    </div>
                    <div>
                        <div class="text-xs text-slate-400 uppercase tracking-wider font-bold">Commander</div>
                        <div class="text-xl font-extrabold text-white" x-text="player.name"></div>
                    </div>
                </div>
                
                <div class="flex gap-6">
                    <div class="bg-slate-900/50 px-4 py-2 rounded-lg border border-yellow-900/50 flex items-center gap-2">
                        <span class="text-yellow-400">🪙</span>
                        <span class="font-mono text-xl font-bold text-yellow-500" x-text="player.money"></span>
                    </div>
                </div>
            </div>

            <!-- Navigation Tabs -->
            <div class="flex gap-2 mb-6 overflow-x-auto pb-2 scrollbar-hide">
                <template x-for="t in ['explore', 'inventory', 'gacha', 'team']" :key="t">
                    <button @click="tab = t" 
                            class="px-6 py-3 rounded-lg font-bold text-sm uppercase tracking-wider transition-all duration-200"
                            :class="tab === t ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-500/30' : 'bg-slate-800 text-slate-400 hover:bg-slate-700 hover:text-white'">
                        <span x-text="t"></span>
                    </button>
                </template>
            </div>

            <!-- Premium Notification Popup -->
            <div x-show="notification.show" 
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                 x-transition:leave="transition ease-in duration-300"
                 x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 scale-95"
                 class="fixed bottom-10 right-10 z-[100] max-w-sm w-full bg-slate-900/90 backdrop-blur-xl border-l-4 rounded-xl shadow-[0_20px_50px_rgba(0,0,0,0.5)] p-4 flex items-start gap-4 overflow-hidden"
                 :class="notification.type === 'error' ? 'border-rose-500 shadow-rose-500/20' : 'border-emerald-500 shadow-emerald-500/20'"
                 style="display: none;">
                <!-- Decorative glow -->
                <div class="absolute -top-10 -right-10 w-20 h-20 blur-xl rounded-full opacity-50" :class="notification.type === 'error' ? 'bg-rose-500' : 'bg-emerald-500'"></div>
                
                <div class="p-2 rounded-full bg-slate-800 shrink-0 relative z-10" :class="notification.type === 'error' ? 'text-rose-400' : 'text-emerald-400'">
                    <svg x-show="notification.type === 'error'" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    <svg x-show="notification.type !== 'error'" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div class="relative z-10">
                    <h4 class="text-sm font-black text-white uppercase tracking-wider mb-1" x-text="notification.type === 'error' ? 'System Alert' : 'Success'"></h4>
                    <p class="text-sm text-slate-300 font-medium" x-text="notification.message"></p>
                </div>
            </div>

            <!-- Tab Content: EXPLORE -->
            <div x-show="tab === 'explore'" class="space-y-5" style="display: none;">
                
                <style>
                    @keyframes walkBounce {
                        0%, 100% { transform: translateY(0) rotate(0deg); }
                        25% { transform: translateY(-8px) rotate(-3deg); }
                        75% { transform: translateY(-4px) rotate(3deg); }
                    }
                    .animate-walk {
                        animation: walkBounce 0.35s ease-in-out infinite;
                    }
                    @keyframes walkCycle {
                        0% { transform: translateX(0) translateY(0); }
                        25% { transform: translateX(30px) translateY(-5px); }
                        50% { transform: translateX(60px) translateY(0); }
                        75% { transform: translateX(30px) translateY(-5px); }
                        100% { transform: translateX(0) translateY(0); }
                    }
                    @keyframes march {
                        0% { transform: translateX(0); }
                        100% { transform: translateX(120px); }
                    }
                    @keyframes scanPulse {
                        0% { transform: scale(0); opacity: 0.8; }
                        100% { transform: scale(15); opacity: 0; }
                    }
                    @keyframes nodePulse {
                        0%, 100% { transform: scale(1); opacity: 0.6; }
                        50% { transform: scale(1.3); opacity: 1; }
                    }
                    @keyframes chestOpen {
                        0% { transform: scale(0) rotate(-15deg); opacity: 0; }
                        60% { transform: scale(1.2) rotate(5deg); opacity: 1; }
                        100% { transform: scale(1) rotate(0deg); opacity: 1; }
                    }
                    .animate-chest {
                        animation: chestOpen 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
                    }
                    .animate-scan {
                        animation: scanPulse 1s ease-out forwards;
                    }
                    .animate-node {
                        animation: nodePulse 1.5s ease-in-out infinite;
                    }
                    .map-bg {
                        background-color: #0f172a;
                        background-image: 
                            radial-gradient(circle at top, #1e1b4b 0%, #0f172a 100%),
                            repeating-linear-gradient(rgba(255,255,255,0.03) 0px, rgba(255,255,255,0.03) 1px, transparent 1px, transparent 40px),
                            repeating-linear-gradient(90deg, rgba(255,255,255,0.03) 0px, rgba(255,255,255,0.03) 1px, transparent 1px, transparent 40px);
                    }
                    .map-tree {
                        width: 0; height: 0;
                        border-left: 12px solid transparent;
                        border-right: 12px solid transparent;
                        border-bottom: 24px solid rgba(52, 211, 153, 0.2);
                    }
                    .map-mountain {
                        width: 0; height: 0;
                        border-left: 20px solid transparent;
                        border-right: 20px solid transparent;
                        border-bottom: 30px solid rgba(99, 102, 241, 0.15);
                    }
                    .float-particle {
                        position: absolute;
                        width: 3px;
                        height: 3px;
                        background: rgba(255,255,255,0.2);
                        border-radius: 50%;
                        animation: floatUp 4s ease-in-out infinite;
                    }
                    @keyframes floatUp {
                        0%, 100% { transform: translateY(0) translateX(0); opacity: 0; }
                        30% { opacity: 1; }
                        70% { opacity: 1; }
                        100% { transform: translateY(-60px) translateX(20px); opacity: 0; }
                    }
                    @keyframes slideInUp {
                        0% { transform: translateY(20px); opacity: 0; }
                        100% { transform: translateY(0); opacity: 1; }
                    }
                </style>

                  <!-- Main Explore Card -->
                  <div class="bg-slate-900/60 backdrop-blur-xl rounded-[2rem] border border-slate-700/50 p-6 sm:p-10 shadow-2xl relative overflow-hidden group">
                      <!-- Ambient glow -->
                      <div class="absolute -top-32 -left-32 w-64 h-64 bg-emerald-600/10 blur-[100px] rounded-full group-hover:bg-emerald-500/20 transition-colors duration-700"></div>
                      
                      <div class="text-center mb-8 relative z-10">
                          <h3 class="text-3xl sm:text-5xl font-black text-transparent bg-clip-text bg-gradient-to-r from-emerald-400 to-cyan-400 drop-shadow-lg mb-2 tracking-tight">
                              Mystic Wilderness
                          </h3>
                          <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-slate-800/80 border border-slate-700 text-slate-300 text-xs sm:text-sm font-bold uppercase tracking-widest shadow-inner">
                              <span class="w-2 h-2 rounded-full" :class="explorePhase === 'idle' ? 'bg-slate-500' : (explorePhase === 'deploying' || explorePhase === 'searching' ? 'bg-yellow-400 animate-pulse' : 'bg-emerald-400')"></span>
                              <span x-text="explorePhase === 'idle' ? 'Awaiting Orders' : (explorePhase === 'deploying' ? 'Deploying Vanguard...' : (explorePhase === 'searching' ? 'Scanning Sector...' : 'Mission Complete'))"></span>
                          </div>
                      </div>
  
                      <!-- Expedition Map -->
                      <div class="w-full max-w-4xl h-64 sm:h-80 map-bg rounded-[2rem] border-2 border-indigo-900/40 relative overflow-hidden shadow-[inset_0_0_100px_rgba(0,0,0,0.8)] mx-auto">
  
                          <!-- Holographic Grid -->
                          <div class="absolute inset-0 bg-[linear-gradient(rgba(79,70,229,0.1)_1px,transparent_1px),linear-gradient(90deg,rgba(79,70,229,0.1)_1px,transparent_1px)] bg-[size:20px_20px] [transform:perspective(500px)_rotateX(60deg)_translateY(-100px)_scale(3)] opacity-30"></div>

                          <!-- Environment -->
                          <div class="absolute bottom-12 left-10 map-tree opacity-50"></div>
                          <div class="absolute bottom-16 left-32 map-mountain opacity-60"></div>
                          <div class="absolute bottom-20 right-40 map-tree scale-125 opacity-40"></div>
                          <div class="absolute bottom-10 right-20 map-mountain scale-75 opacity-70"></div>
  
                          <!-- Holographic Radar Pulse (Searching) -->
                          <div x-show="explorePhase === 'searching'" class="absolute bottom-1/2 left-1/2 -translate-x-1/2 translate-y-1/2 z-0">
                              <div class="w-10 h-10 border-2 border-cyan-400 rounded-full animate-scan opacity-0 absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 shadow-[0_0_20px_rgba(34,211,238,0.5)]"></div>
                              <div class="w-2 h-2 bg-cyan-300 rounded-full absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 shadow-[0_0_10px_#22d3ee]"></div>
                          </div>
  
                          <!-- Found Loot Portal -->
                          <div x-show="explorePhase === 'found' && lastFoundItem" 
                               class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 z-30 animate-chest text-center flex flex-col items-center">
                              <!-- Portal Glow -->
                              <div class="absolute inset-0 bg-yellow-500/30 blur-2xl rounded-full scale-150 animate-pulse"></div>
                              <!-- Item Icon -->
                              <div class="w-16 h-16 sm:w-20 sm:h-20 bg-gradient-to-br from-yellow-400 to-orange-600 rounded-2xl border-2 border-yellow-200 shadow-[0_0_30px_rgba(250,204,21,0.6)] flex items-center justify-center text-3xl sm:text-4xl transform hover:scale-110 transition-transform relative z-10">
                                  <span x-text="lastFoundItem ? lastFoundItem.icon : '🎁'"></span>
                              </div>
                              <div class="mt-4 bg-slate-900/90 backdrop-blur px-4 py-2 rounded-xl border border-yellow-500/50 shadow-xl relative z-10">
                                  <div class="text-yellow-400 font-black tracking-widest uppercase text-sm sm:text-base" x-text="lastFoundItem ? lastFoundItem.name : ''"></div>
                                  <div class="text-slate-300 text-xs mt-1" x-text="lastFoundItem ? lastFoundItem.description : ''"></div>
                              </div>
                              <!-- Loot Particles -->
                              <template x-for="i in 5">
                                  <div class="float-particle bg-yellow-300" :style="`left: ${Math.random()*100}%; animation-delay: ${Math.random()}s;`"></div>
                              </template>
                          </div>
  
                          <!-- Active Team Walking -->
                          <div class="absolute bottom-4 left-4 sm:left-10 flex gap-1 sm:gap-3 z-20"
                               :class="(explorePhase === 'deploying' || explorePhase === 'searching') ? 'animate-march' : ''">
                                <template x-for="(uc, index) in activeTeam" :key="uc.id || index">
                                    <div class="flex flex-col items-center transition-all duration-300 relative" 
                                         :class="(explorePhase !== 'idle') ? 'animate-walk' : ''"
                                         :style="`animation-delay: ${index * 0.12}s;`">
                                        
                                        <div class="relative group">
                                            <div class="absolute -inset-1 bg-gradient-to-t from-indigo-500/40 to-transparent blur-sm rounded-full opacity-0 group-hover:opacity-100 transition-opacity"></div>
                                            <img :src="`https://api.dicebear.com/7.x/pixel-art/svg?seed=${uc.character.name}`" 
                                                 class="w-12 h-12 sm:w-16 sm:h-16 rounded-full bg-slate-900 border-[3px] shadow-xl relative z-10 transition-colors" 
                                                 :class="explorePhase !== 'idle' ? 'border-emerald-400 shadow-[0_0_20px_rgba(52,211,153,0.5)]' : 'border-slate-600'"
                                                 alt="Hero">
                                        </div>
                                    </div>
                                </template>
                          </div>
                      </div>
  
                      <!-- Action Button -->
                      <button @click="explore()" :disabled="explorePhase !== 'idle' || activeTeam.length === 0"
                              class="mt-8 relative group inline-flex items-center justify-center px-12 py-4 sm:px-16 sm:py-5 text-lg sm:text-xl font-black text-white transition-all duration-300 rounded-full disabled:opacity-50 disabled:cursor-not-allowed overflow-hidden shadow-[0_0_40px_rgba(16,185,129,0.2)] hover:shadow-[0_0_60px_rgba(16,185,129,0.4)] border border-emerald-400/30 w-full sm:w-auto z-20"
                              style="background: linear-gradient(135deg, #059669, #0f766e);">
  
                          <div class="absolute inset-0 -translate-x-full group-hover:animate-[shimmer_1.5s_infinite] bg-gradient-to-r from-transparent via-white/20 to-transparent skew-x-12"></div>
                          
                          <span x-show="explorePhase === 'idle'" class="relative z-10 flex items-center gap-3 tracking-widest uppercase">
                              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path></svg>
                              Dispatch Vanguard
                          </span>
                          <span x-show="explorePhase !== 'idle'" class="relative z-10 flex items-center gap-3 tracking-widest uppercase text-emerald-200">
                              <svg class="w-6 h-6 animate-spin" fill="none" viewBox="0 0 24 24">
                                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                              </svg>
                              <span x-text="explorePhase === 'deploying' ? 'Scouting Terrain...' : (explorePhase === 'searching' ? 'Investigating Anomaly...' : 'Mission Accomplished')"></span>
                          </span>
                      </button>
  
                      <div x-show="activeTeam.length === 0" class="mt-4 px-6 py-2 bg-rose-900/30 border border-rose-500/50 rounded-lg text-rose-400 text-sm font-bold animate-pulse inline-block z-20">
                          ⚠️ Assemble a team to explore!
                      </div>
                  </div>

                <!-- Recent Discoveries (separate card) -->
                <div x-show="exploreHistory.length > 0" 
                     class="bg-slate-800/60 rounded-2xl border border-slate-700/60 p-5 shadow-lg" 
                     style="display: none;">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="text-sm">📜</span>
                        <span class="text-xs text-slate-500 uppercase tracking-widest font-black">Recent Discoveries</span>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <template x-for="(entry, idx) in exploreHistory" :key="idx">
                            <div class="bg-slate-900/80 border border-slate-700/60 rounded-xl px-3.5 py-2 flex items-center gap-2 shadow-sm hover:border-emerald-700/50 transition-colors">
                                <span class="text-base" x-text="getItemEmoji(entry.name)"></span>
                                <span class="text-slate-300 text-sm font-medium" x-text="entry.name"></span>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            <!-- Tab Content: INVENTORY -->
            <div x-show="tab === 'inventory'" class="space-y-6" style="display: none;">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                    <template x-for="userItem in inventory" :key="userItem.id">
                        <div class="bg-slate-800 rounded-xl border border-slate-700 p-4 shadow-lg hover:border-indigo-500 transition-colors group flex flex-col h-full">
                            <div class="flex justify-between items-start mb-2">
                                <h4 class="font-bold text-lg text-indigo-300" x-text="userItem.item.name"></h4>
                                <span class="bg-slate-700 text-xs px-2 py-1 rounded-full font-mono">x<span x-text="userItem.quantity"></span></span>
                            </div>
                            <p class="text-sm text-slate-400 mb-4 flex-grow" x-text="userItem.item.description"></p>
                            
                            <div class="flex justify-between items-center mt-auto pt-4 border-t border-slate-700">
                                <div class="text-yellow-500 font-mono text-sm">
                                    Sell: <span x-text="userItem.item.sell_price"></span>🪙
                                </div>
                                <button @click="sellItem(userItem.item.id, 1)" 
                                        class="px-3 py-1 bg-red-600 hover:bg-red-500 text-white rounded text-sm font-bold transition-colors">
                                    Sell 1
                                </button>
                            </div>
                        </div>
                    </template>
                    <div x-show="inventory.length === 0" class="col-span-full text-center py-12 text-slate-500">
                        Your inventory is empty. Go explore!
                    </div>
                </div>
            </div>

            <!-- Tab Content: GACHA -->
            <div x-show="tab === 'gacha'" class="space-y-6" style="display: none;">
                <div class="bg-gradient-to-br from-slate-800 to-purple-900/40 rounded-2xl border border-purple-500/30 p-8 text-center shadow-2xl relative overflow-hidden">
                    <h3 class="text-3xl font-black text-transparent bg-clip-text bg-gradient-to-r from-purple-400 to-pink-400 mb-2 relative z-10">
                        Summon Heroes
                    </h3>
                    <p class="text-slate-300 mb-6 max-w-lg mx-auto relative z-10">
                        Spend 100 gold to summon a random hero to join your team. Higher rarity heroes have better stats!
                    </p>

                    <div class="mb-8 relative z-10">
                        <div class="inline-block bg-slate-900/60 border border-purple-500/30 px-6 py-2 rounded-full text-sm font-bold shadow-inner">
                            <span class="text-slate-300 mr-2">Pity Counter:</span> 
                            <span class="text-yellow-400 font-mono text-lg" x-text="player.gacha_pity_count + ' / 10'"></span>
                            <span class="text-slate-400 ml-2 font-normal text-xs">(Guaranteed 5★ on 10th pull)</span>
                        </div>
                    </div>

                    <div class="mb-8 relative z-10" x-show="!isPulling" x-transition>
                        <button @click="pullGacha()" :disabled="player.money < 100"
                                class="relative inline-flex items-center justify-center px-10 py-5 text-xl font-black text-white transition-all duration-200 bg-gradient-to-r from-purple-600 to-pink-600 border-0 rounded-xl hover:from-purple-500 hover:to-pink-500 focus:outline-none focus:ring-4 focus:ring-purple-500/50 shadow-[0_0_20px_rgba(168,85,247,0.4)] disabled:opacity-50 disabled:grayscale">
                            <span>Summon (100 🪙)</span>
                        </button>
                    </div>
                    <!-- Moved to full screen overlay -->
                </div>
            </div>

            <!-- Tab Content: TEAM -->
            <div x-show="tab === 'team'" class="space-y-6" style="display: none;">
                <!-- Active Team -->
                <div class="bg-slate-800 rounded-xl border border-slate-700 p-6 shadow-xl mb-8">
                    <h3 class="text-xl font-bold text-white mb-4 flex justify-between items-center">
                        <span>Active Team (Max 5)</span>
                        <button @click="saveTeam()" class="text-sm px-4 py-2 bg-indigo-600 hover:bg-indigo-500 rounded font-bold transition-colors">
                            Save Lineup
                        </button>
                    </h3>
                    <div class="flex flex-wrap gap-4 min-h-[120px]">
                        <template x-for="(uc, index) in activeTeam" :key="index">
                            <div class="w-32 bg-slate-900 rounded-lg border border-slate-600 p-3 relative group cursor-pointer"
                                 @click="removeFromTeam(index)">
                                <div class="absolute -top-2 -right-2 bg-red-500 text-white w-6 h-6 rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                    &times;
                                </div>
                                <div class="text-xs text-center text-slate-400 mb-1">Slot <span x-text="index + 1"></span></div>
                                <div class="flex justify-center mb-2">
                                    <img :src="`https://api.dicebear.com/7.x/pixel-art/svg?seed=${uc.character.name}`" class="w-12 h-12 rounded-full bg-slate-800 border border-slate-600" alt="Hero Avatar">
                                </div>
                                <div class="font-bold text-center mb-1 text-sm truncate" :class="getRarityColor(uc.character.rarity)" x-text="uc.character.name"></div>
                                <div class="flex justify-center gap-1 text-xs">
                                    <template x-for="i in uc.character.rarity"><span class="text-yellow-400">★</span></template>
                                </div>
                            </div>
                        </template>
                        <div x-show="activeTeam.length === 0" class="w-full flex items-center justify-center text-slate-500 italic">
                            Your team is empty. Select heroes from below.
                        </div>
                    </div>
                </div>

                <!-- Roster -->
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-slate-300">Your Heroes</h3>
                    <span class="text-xs text-slate-500">Click to add to team · Sell for gold</span>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
                    <template x-for="uc in characters" :key="uc.id">
                        <div class="bg-slate-800 rounded-xl border border-slate-700 shadow-lg hover:border-indigo-500 transition-colors relative overflow-hidden group"
                             :class="isHeroInTeam(uc.id) ? 'opacity-50 ring-2 ring-indigo-500' : ''">
                            
                            <div class="p-3 cursor-pointer" @click="addToTeam(uc)">
                                <div class="flex justify-center mb-2 relative">
                                    <img :src="`https://api.dicebear.com/7.x/pixel-art/svg?seed=${uc.character.name}`" class="w-16 h-16 rounded-full bg-slate-900 border border-slate-600" alt="Hero Avatar">
                                    <div class="absolute -bottom-1 -right-1 bg-slate-900 text-xs rounded-full w-6 h-6 flex items-center justify-center border border-slate-600 font-bold text-white shadow" x-text="uc.level"></div>
                                </div>
                                <div class="font-bold text-center mb-1 text-sm truncate" :class="getRarityColor(uc.character.rarity)" x-text="uc.character.name"></div>
                                <div class="flex justify-center gap-1 text-xs mb-1">
                                    <template x-for="i in uc.character.rarity"><span class="text-yellow-400">★</span></template>
                                </div>
                                <div class="text-[10px] text-center text-indigo-400 font-bold" x-show="isHeroInTeam(uc.id)">IN TEAM</div>
                            </div>

                            <!-- Sell button -->
                            <button @click.stop="sellCharacter(uc.id, uc.character.name)"
                                    class="w-full py-1.5 text-xs font-black uppercase tracking-widest bg-red-600/80 hover:bg-red-500 text-white transition-colors border-t border-red-700/50">
                                Sell
                            </button>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <!-- FULL SCREEN GACHA OVERLAY -->
        <div x-show="showGachaOverlay" class="fixed inset-0 flex flex-col items-center justify-center overflow-hidden" style="display: none; background-color: rgba(2, 6, 23, 0.98); backdrop-filter: blur(24px); z-index: 9999;">
            
            <style>
                @keyframes starFall {
                    0% { transform: translate(400px, -800px) rotate(-45deg) scale(0.5); opacity: 0; }
                    10% { opacity: 1; }
                    80% { transform: translate(0, 0) rotate(-45deg) scale(1.5); opacity: 1; }
                    100% { transform: translate(0, 0) rotate(-45deg) scale(6); opacity: 0; }
                }
                @keyframes explosionRing {
                    0% { transform: scale(0); opacity: 1; border-width: 50px; }
                    100% { transform: scale(20); opacity: 0; border-width: 0px; }
                }
                @keyframes flashBang {
                    0% { background-color: rgba(255,255,255,1); opacity: 1; }
                    100% { background-color: rgba(255,255,255,0); opacity: 0; display: none; }
                }
                @keyframes cardFloat {
                    0%, 100% { transform: translateY(0); }
                    50% { transform: translateY(-10px); }
                }
                .star-fall {
                    animation: starFall 1.3s cubic-bezier(0.5, 0, 1, 1) forwards;
                }
                .explosion {
                    animation: explosionRing 0.5s ease-out 1.2s forwards;
                }
                .flash-bang {
                    animation: flashBang 1s ease-out forwards;
                }
                .card-float {
                    animation: cardFloat 4s ease-in-out infinite;
                }
            </style>

            <!-- Summoning Animation Sequence (Runs when isPulling is true) -->
            <div x-show="isPulling" class="absolute inset-0 flex items-center justify-center pointer-events-none">
                <!-- Background ambient pulse -->
                <div class="absolute inset-0 bg-indigo-900 bg-opacity-40 animate-[pulse_1s_ease-in-out_infinite]"></div>
                
                <!-- Falling Star -->
                <div class="star-fall absolute">
                    <!-- Tail -->
                    <div class="w-2 h-96 rounded-full" :style="`background: linear-gradient(to bottom, transparent, ${getTailColor(pullingRarity)}, white); box-shadow: 0 0 50px ${getTailColor(pullingRarity)};`"></div>
                    <!-- Head -->
                    <div class="absolute bottom-0 left-1/2 -translate-x-1/2 translate-y-1/2 w-24 h-24 bg-white rounded-full blur-[4px]" :style="`box-shadow: 0 0 120px white, 0 0 60px ${getGlowColor(pullingRarity)};`"></div>
                </div>

                <!-- Explosion Ring (Triggers at the end of fall) -->
                <div class="absolute w-40 h-40 rounded-full explosion opacity-0 border-[10px]" :style="`border-color: ${getTailColor(pullingRarity)}; box-shadow: 0 0 80px ${getTailColor(pullingRarity)};`"></div>
            </div>

            <!-- Pulled Character Display -->
            <div x-show="!isPulling && lastPulled" class="absolute inset-0 flex flex-col items-center justify-center z-10 w-full h-full">
                 
                 <!-- White Flash Effect on Reveal -->
                 <div x-show="!isPulling && lastPulled" class="absolute inset-0 pointer-events-none flash-bang z-50"></div>
                 
                 <!-- The Card -->
                 <div x-show="!isPulling && lastPulled"
                      x-transition:enter="transition cubic-bezier(0.175, 0.885, 0.32, 1.275) duration-1000"
                      x-transition:enter-start="opacity-0 transform scale-50 translate-y-32 rotate-12"
                      x-transition:enter-end="opacity-100 transform scale-100 translate-y-0 rotate-0"
                      class="border-4 border-purple-400 p-8 rounded-3xl text-center min-w-[340px] relative overflow-hidden group card-float"
                      style="background: linear-gradient(to bottom, #1e293b, #0f172a); box-shadow: 0 0 150px rgba(168, 85, 247, 0.5); backdrop-filter: blur(16px);">
                    
                    <!-- Inner Card Glow -->
                    <div class="absolute inset-0 bg-gradient-to-tr from-purple-500/20 to-pink-500/20 opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>

                    <h4 class="text-sm uppercase tracking-widest text-purple-300 mb-6 font-black animate-pulse relative z-10">✨ New Hero Acquired! ✨</h4>
                    
                    <div class="flex justify-center mb-8 relative z-10">
                        <!-- Behind Avatar Aura -->
                        <div class="absolute inset-0 bg-fuchsia-500/30 blur-3xl rounded-full animate-pulse"></div>
                        <!-- Avatar -->
                        <img :src="`https://api.dicebear.com/7.x/pixel-art/svg?seed=${lastPulled?.name}`" class="w-40 h-40 rounded-full bg-slate-900 border-[4px] border-slate-300 shadow-[0_20px_50px_rgba(0,0,0,0.5)] relative z-20 group-hover:scale-105 transition-transform duration-500" alt="Hero Avatar">
                    </div>

                    <div class="text-4xl font-black mb-3 relative z-10" 
                         :class="{
                            'text-gray-400': lastPulled?.rarity == 1,
                            'text-green-400': lastPulled?.rarity == 2,
                            'text-blue-400 drop-shadow-[0_0_10px_rgba(96,165,250,0.8)]': lastPulled?.rarity == 3,
                            'text-purple-400 drop-shadow-[0_0_15px_rgba(192,132,252,0.8)]': lastPulled?.rarity == 4,
                            'text-yellow-400 drop-shadow-[0_0_20px_rgba(250,204,21,0.8)]': lastPulled?.rarity == 5,
                         }">
                        <span x-text="lastPulled?.name"></span>
                    </div>
                    <div class="flex justify-center gap-2 mb-8 text-2xl relative z-10">
                        <template x-for="i in lastPulled?.rarity">
                            <span class="text-yellow-400 drop-shadow-[0_0_8px_rgba(250,204,21,0.8)]">★</span>
                        </template>
                    </div>
                    
                    <!-- Stats Section -->
                    <div class="grid grid-cols-3 gap-3 text-base relative z-10">
                        <div class="rounded-xl p-3 border border-red-900 border-opacity-50" style="background-color: rgba(2, 6, 23, 0.5);">
                            <div class="text-red-400 text-xs mb-1 uppercase font-black tracking-widest">HP</div>
                            <div class="font-black text-white text-lg" x-text="lastPulled?.base_hp"></div>
                        </div>
                        <div class="rounded-xl p-3 border border-orange-900 border-opacity-50" style="background-color: rgba(2, 6, 23, 0.5);">
                            <div class="text-orange-400 text-xs mb-1 uppercase font-black tracking-widest">ATK</div>
                            <div class="font-black text-white text-lg" x-text="lastPulled?.base_atk"></div>
                        </div>
                        <div class="rounded-xl p-3 border border-blue-900 border-opacity-50" style="background-color: rgba(2, 6, 23, 0.5);">
                            <div class="text-blue-400 text-xs mb-1 uppercase font-black tracking-widest">DEF</div>
                            <div class="font-black text-white text-lg" x-text="lastPulled?.base_def"></div>
                        </div>
                    </div>
                </div>

                <!-- Close Button -->
                <button @click="closeGachaOverlay()" class="mt-12 px-12 py-4 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white rounded-full font-black uppercase tracking-widest transition-all shadow-[0_10px_30px_rgba(168,85,247,0.4)] hover:shadow-[0_10px_40px_rgba(168,85,247,0.6)] hover:-translate-y-1 text-sm relative z-20">
                    Accept Hero
                </button>
            </div>
        </div>
    </div>
</x-app-layout>

<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('alderiaGame', () => ({
            tab: 'explore',
            player: { name: 'Player', level: 1, money: 0, exp: 0, gacha_pity_count: 0 },
            inventory: [],
            characters: [],
            activeTeam: [],
            explorePhase: 'idle',
            exploreSpot: { x: 50, y: 40 },
            isPulling: false,
            showGachaOverlay: false,
            pullingRarity: null,
            lastPulled: null,
            lastFoundItem: null,
            exploreHistory: [],
            notification: { show: false, message: '', type: 'success' },

            initGame() {
                if(window.location.hash) {
                    const hash = window.location.hash.substring(1);
                    if(['explore', 'inventory', 'gacha', 'team'].includes(hash)) {
                        this.tab = hash;
                    }
                }
                this.fetchState();
            },

            showNotification(message, type = 'success') {
                this.notification.message = message;
                this.notification.type = type;
                this.notification.show = true;
                setTimeout(() => { this.notification.show = false; }, 3000);
            },

            async fetchState() {
                try {
                    const res = await axios.get('/game/state');
                    const user = res.data.user;
                    this.player = {
                        name: user.name,
                        level: user.level,
                        money: user.money,
                        exp: user.exp,
                        gacha_pity_count: user.gacha_pity_count || 0
                    };
                    // Filter out zero quantities
                    this.inventory = user.items.filter(i => i.quantity > 0);
                    this.characters = user.characters;
                    
                    // Reconstruct team
                    this.activeTeam = this.characters
                        .filter(c => c.is_in_team)
                        .sort((a, b) => a.team_position - b.team_position);

                } catch (error) {
                    console.error("Error fetching state", error);
                    this.showNotification('Error loading game data', 'error');
                }
            },

            async explore() {
                if (this.explorePhase !== 'idle') return;

                this.explorePhase = 'deploying';
                this.lastFoundItem = null;

                try {
                    await new Promise(r => setTimeout(r, 1200));

                    this.explorePhase = 'searching';
                    this.exploreSpot = {
                        x: 20 + Math.random() * 60,
                        y: 25 + Math.random() * 35
                    };

                    await new Promise(r => setTimeout(r, 1000));

                    const res = await axios.post('/game/explore');
                    if (res.data.success) {
                        this.explorePhase = 'found';
                        this.lastFoundItem = res.data.item;
                        this.exploreHistory.unshift({ name: res.data.item.name, id: res.data.item.id });
                        if (this.exploreHistory.length > 8) {
                            this.exploreHistory.pop();
                        }
                        this.showNotification(res.data.message);
                        this.fetchState();

                        await new Promise(r => setTimeout(r, 2000));
                    } else {
                        this.showNotification(res.data.message, 'error');
                    }
                } catch (error) {
                    this.showNotification('Exploration failed', 'error');
                } finally {
                    this.explorePhase = 'idle';
                }
            },

            async sellItem(itemId, quantity) {
                try {
                    const res = await axios.post('/game/sell', { item_id: itemId, quantity });
                    if (res.data.success) {
                        this.showNotification(res.data.message);
                        this.fetchState();
                    }
                } catch (error) {
                    this.showNotification(error.response?.data?.message || 'Failed to sell', 'error');
                }
            },

            async sellCharacter(ucId, name) {
                if (!confirm(`Sell ${name} for gold?`)) return;
                try {
                    const res = await axios.post('/game/character/sell', { user_character_id: ucId });
                    if (res.data.success) {
                        this.showNotification(res.data.message);
                        this.fetchState();
                    }
                } catch (error) {
                    this.showNotification(error.response?.data?.message || 'Failed to sell character', 'error');
                }
            },

            async pullGacha() {
                if (this.isPulling) return;
                this.isPulling = true;
                this.showGachaOverlay = true;
                this.lastPulled = null;
                this.pullingRarity = null;

                try {
                    // Fetch result first so we know what rarity animation to play
                    const res = await axios.post('/game/gacha/pull');
                    
                    if (res.data.success) {
                        this.pullingRarity = res.data.character.rarity;
                        
                        // Dramatic pause for animation
                        await new Promise(r => setTimeout(r, 1500));
                        
                        this.lastPulled = res.data.character;
                        this.showNotification(res.data.message);
                        this.fetchState();
                    } else {
                        this.isPulling = false;
                        this.showGachaOverlay = false;
                        this.showNotification(res.data.message, 'error');
                    }
                } catch (error) {
                    this.isPulling = false;
                    this.showGachaOverlay = false;
                    this.showNotification(error.response?.data?.message || 'Summon failed', 'error');
                } finally {
                    this.isPulling = false;
                }
            },

            closeGachaOverlay() {
                this.showGachaOverlay = false;
            },

            isHeroInTeam(userCharacterId) {
                return this.activeTeam.some(uc => uc.id === userCharacterId);
            },

            addToTeam(uc) {
                if (this.isHeroInTeam(uc.id)) return;
                if (this.activeTeam.length >= 5) {
                    this.showNotification('Team is full! Remove a hero first.', 'error');
                    return;
                }
                this.activeTeam.push(uc);
            },

            removeFromTeam(index) {
                this.activeTeam.splice(index, 1);
            },

            async saveTeam() {
                try {
                    const teamIds = this.activeTeam.map(uc => uc.id);
                    const res = await axios.post('/game/team', { team: teamIds });
                    if (res.data.success) {
                        this.showNotification(res.data.message);
                        this.fetchState();
                    }
                } catch (error) {
                    this.showNotification('Failed to save team', 'error');
                }
            },

            getRarityColor(rarity) {
                const colors = {
                    1: 'text-gray-400',
                    2: 'text-green-400',
                    3: 'text-blue-400',
                    4: 'text-purple-400',
                    5: 'text-yellow-400'
                };
                return colors[rarity] || 'text-white';
            },

            getGlowColor(rarity) {
                if (rarity === 5) return '#eab308'; // Gold
                if (rarity === 4) return '#a855f7'; // Purple
                if (rarity === 3) return '#3b82f6'; // Blue
                if (rarity === 2) return '#22c55e'; // Green
                return '#ffffff'; // White
            },

            getTailColor(rarity) {
                if (rarity === 5) return '#fef08a';
                if (rarity === 4) return '#d8b4fe';
                if (rarity === 3) return '#93c5fd';
                if (rarity === 2) return '#86efac';
                return '#ffffff';
            },

            getItemEmoji(name) {
                const map = {
                    'Wood': '🪵',
                    'Stone': '🪨',
                    'Iron Ore': '⛏️',
                    'Gold Nugget': '🪙',
                    'Mana Crystal': '💎',
                };
                return map[name] || '📦';
            }
        }));
    });
</script>

<style>
    /* Hide scrollbar for tabs */
    .scrollbar-hide::-webkit-scrollbar {
        display: none;
    }
    .scrollbar-hide {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
</style>
