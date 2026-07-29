<x-app-layout>
    <div class="py-12 min-h-screen bg-slate-950 text-slate-200 relative overflow-hidden" x-data="dashboardState()" x-init="fetchState()">
        <!-- Background Effects -->
        <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/stardust.png')] opacity-50 mix-blend-screen pointer-events-none"></div>
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[800px] h-[500px] bg-indigo-600/20 blur-[120px] rounded-full pointer-events-none"></div>
        <div class="absolute bottom-0 right-0 w-[600px] h-[400px] bg-purple-600/10 blur-[100px] rounded-full pointer-events-none"></div>

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-12 relative z-10">
            
            <!-- Heroic Banner -->
            <div class="bg-slate-900/40 backdrop-blur-xl rounded-[2rem] border border-indigo-500/30 p-10 sm:p-14 shadow-[0_0_50px_rgba(79,70,229,0.15)] flex flex-col md:flex-row items-center justify-between gap-10 relative overflow-hidden group">
                <div class="absolute inset-0 bg-gradient-to-r from-indigo-500/10 to-purple-500/10 opacity-0 group-hover:opacity-100 transition-opacity duration-1000"></div>
                
                <div class="relative z-10 text-center md:text-left">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-500/20 border border-indigo-500/50 text-indigo-300 text-xs font-black uppercase tracking-widest mb-4">
                        <span class="relative flex h-2 w-2">
                          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
                          <span class="relative inline-flex rounded-full h-2 w-2 bg-indigo-500"></span>
                        </span>
                        System Online
                    </div>
                    <h1 class="text-5xl sm:text-7xl font-black text-transparent bg-clip-text bg-gradient-to-br from-white via-indigo-200 to-purple-400 mb-2 drop-shadow-lg">
                        Commander<br>Lobby
                    </h1>
                    <p class="text-slate-400 text-lg">Welcome back, <span x-text="player.name" class="text-indigo-400 font-bold drop-shadow-[0_0_8px_rgba(129,140,248,0.8)]"></span>.</p>
                </div>
                
                <!-- Cinematic Entry Button -->
                <div class="relative z-10 shrink-0">
                    <a href="/game" class="relative group inline-flex items-center justify-center px-10 py-5 sm:px-14 sm:py-6 text-xl sm:text-2xl font-black text-white transition-all duration-300 bg-gradient-to-br from-indigo-600 to-purple-700 rounded-full hover:scale-105 shadow-[0_0_40px_rgba(99,102,241,0.5)] hover:shadow-[0_0_80px_rgba(168,85,247,0.7)] border border-indigo-400/50 overflow-hidden">
                        <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent -translate-x-full group-hover:animate-[shimmer_1.5s_infinite] skew-x-12"></div>
                        <style>
                            @keyframes shimmer { 100% { transform: translateX(100%); } }
                        </style>
                        <span class="relative z-10 flex items-center gap-4 tracking-widest uppercase">
                            <svg class="w-8 h-8 group-hover:animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            ENTER GAME HUB
                        </span>
                    </a>
                </div>
            </div>

            <!-- Vanguard Showcase -->
            <div class="bg-slate-800/30 backdrop-blur-md rounded-3xl border border-slate-700/50 p-8 sm:p-12 shadow-2xl relative">
                <div class="absolute top-0 left-1/2 -translate-x-1/2 -translate-y-1/2 px-8 py-2 bg-slate-900 border border-slate-700 rounded-full shadow-lg">
                    <h3 class="text-sm sm:text-base font-black text-slate-300 uppercase tracking-widest flex items-center gap-3">
                        <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        Active Vanguard
                    </h3>
                </div>

                <div class="flex flex-wrap gap-12 sm:gap-16 justify-center min-h-[250px] items-end mt-8">
                    <template x-for="(uc, index) in activeTeam" :key="uc.id || index">
                        <div class="flex flex-col items-center group relative cursor-pointer" :style="`animation: float ${3 + index*0.5}s ease-in-out infinite`">
                            <!-- Pedestal Glow -->
                            <div class="absolute -bottom-8 w-24 h-12 rounded-[100%] blur-xl opacity-50 group-hover:opacity-100 transition-opacity duration-500"
                                 :class="{
                                     'bg-slate-400': uc.character.rarity === 'Common',
                                     'bg-emerald-500': uc.character.rarity === 'Uncommon',
                                     'bg-blue-500': uc.character.rarity === 'Rare',
                                     'bg-purple-500': uc.character.rarity === 'Epic',
                                     'bg-yellow-500': uc.character.rarity === 'Legendary',
                                     'bg-red-500': uc.character.rarity === 'Mythic'
                                 }"></div>
                            
                            <!-- Pedestal Base -->
                            <div class="absolute -bottom-4 w-20 h-6 border-2 border-slate-700 rounded-[100%] bg-slate-900/80 shadow-[inset_0_-5px_15px_rgba(0,0,0,0.8)] z-0 group-hover:border-indigo-500/50 transition-colors"></div>

                            <div class="relative z-10 transition-transform duration-500 group-hover:-translate-y-4">
                                <img :src="`https://api.dicebear.com/7.x/pixel-art/svg?seed=${uc.character.name}`" 
                                     class="w-28 h-28 sm:w-32 sm:h-32 rounded-full bg-slate-900 border-[4px] shadow-2xl relative z-10" 
                                     :class="{
                                         'border-slate-400': uc.character.rarity === 'Common',
                                         'border-emerald-400': uc.character.rarity === 'Uncommon',
                                         'border-blue-400': uc.character.rarity === 'Rare',
                                         'border-purple-400': uc.character.rarity === 'Epic',
                                         'border-yellow-400': uc.character.rarity === 'Legendary',
                                         'border-red-500': uc.character.rarity === 'Mythic'
                                     }"
                                     alt="Hero">
                                <div class="absolute -bottom-2 -right-2 bg-slate-950 text-sm sm:text-base rounded-full w-10 h-10 flex items-center justify-center border-2 border-slate-700 font-black text-white shadow-xl z-20" x-text="uc.level"></div>
                            </div>
                            
                            <div class="mt-8 font-black text-center text-lg sm:text-xl tracking-wide text-white group-hover:text-indigo-300 transition-colors drop-shadow-md relative z-10" x-text="uc.character.name"></div>
                            <div class="text-xs font-bold uppercase tracking-widest mt-1 opacity-75"
                                 :class="{
                                     'text-slate-400': uc.character.rarity === 'Common',
                                     'text-emerald-400': uc.character.rarity === 'Uncommon',
                                     'text-blue-400': uc.character.rarity === 'Rare',
                                     'text-purple-400': uc.character.rarity === 'Epic',
                                     'text-yellow-400': uc.character.rarity === 'Legendary',
                                     'text-red-500': uc.character.rarity === 'Mythic'
                                 }" x-text="uc.character.rarity"></div>
                        </div>
                    </template>

                    <style>
                        @keyframes float {
                            0%, 100% { transform: translateY(0); }
                            50% { transform: translateY(-10px); }
                        }
                    </style>

                    <div x-show="activeTeam.length === 0" class="w-full text-center text-slate-500 py-12 flex flex-col items-center gap-4">
                        <svg class="w-16 h-16 opacity-20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                        <p class="font-bold tracking-widest uppercase">No Vanguard Assigned</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>

<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('dashboardState', () => ({
            player: { name: 'Commander' },
            activeTeam: [],

            async fetchState() {
                try {
                    const res = await axios.get('/game/state');
                    this.player.name = res.data.user.name;
                    
                    // Reconstruct team
                    this.activeTeam = res.data.user.characters
                        .filter(c => c.is_in_team)
                        .sort((a, b) => a.team_position - b.team_position);
                } catch (error) {
                    console.error("Error fetching state", error);
                }
            }
        }));
    });
</script>
