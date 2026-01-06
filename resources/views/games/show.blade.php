<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center" x-data="{ editing: false, name: '{{ $game->name }}' }">
            <div>
                <template x-if="!editing">
                    <div class="flex items-center gap-3">
                        <h2 class="font-semibold text-xl text-white leading-tight" x-text="name"></h2>
                        <button @click="editing = true" class="text-slate-500 hover:text-blue-400 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                        </button>
                    </div>
                </template>

                <template x-if="editing">
                    <div class="flex items-center gap-2">
                        <input type="text" x-model="name" class="bg-slate-900 border-blue-500 text-white rounded-lg text-sm px-2 py-1 focus:ring-blue-500">
                        <button @click="
                            fetch('{{ route('games.updateName', $game->id) }}', {
                                method: 'PATCH',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                },
                                body: JSON.stringify({ name: name })
                            }).then(() => editing = false)" 
                            class="bg-green-600 text-white px-3 py-1 rounded-lg text-xs font-bold">OK</button>
                    </div>
                </template>
            </div>
            
            <div class="text-right">
                <span class="bg-blue-600/20 text-blue-400 text-[10px] sm:text-xs font-bold px-2 sm:px-3 py-1 rounded-full border border-blue-500/30">
                    {{ $game->player_count }} Spelers
                </span>
            </div>
        </div>
    </x-slot>

    <div class="py-4 sm:py-12 pb-32" x-data="{ activeTab: 'table' }"> 
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="flex gap-2 mb-6 bg-slate-900/50 p-1 rounded-xl border border-slate-700/50 w-fit mx-4 sm:mx-0 overflow-x-auto no-scrollbar">
                <button @click="activeTab = 'table'" 
                    :class="activeTab === 'table' ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20' : 'text-slate-400 hover:text-white'"
                    class="px-5 py-2 rounded-lg text-xs font-black uppercase tracking-widest transition-all whitespace-nowrap">
                    Score
                </button>
                <button @click="activeTab = 'chart'; setTimeout(() => { window.dispatchEvent(new Event('resize')); }, 100)" 
                    :class="activeTab === 'chart' ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20' : 'text-slate-400 hover:text-white'"
                    class="px-5 py-2 rounded-lg text-xs font-black uppercase tracking-widest transition-all whitespace-nowrap">
                    Grafiek
                </button>
                <button @click="activeTab = 'rules'" 
                    :class="activeTab === 'rules' ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20' : 'text-slate-400 hover:text-white'"
                    class="px-5 py-2 rounded-lg text-xs font-black uppercase tracking-widest transition-all whitespace-nowrap">
                    Biedingen
                </button>
            </div>

            <div x-show="activeTab === 'table'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95">
                <div class="bg-slate-800 border border-slate-700 shadow-2xl sm:rounded-2xl overflow-hidden">
                    <div class="p-0 sm:p-6"> 
                        <table class="w-full table-fixed border-collapse">
                            <thead>
                                <tr class="bg-slate-900/50 border-b border-slate-700">
                                    <th class="w-8 sm:w-16 p-2 sm:p-4 text-slate-500 font-bold uppercase text-[9px] sm:text-xs text-center">#</th>
                                    @foreach(range(1, $game->player_count) as $i)
                                        <th class="p-2 sm:p-4 text-blue-400 font-bold uppercase text-[10px] sm:text-sm text-center truncate">
                                            {{ $game->{'player_'.$i} }}
                                        </th>
                                    @endforeach
                                    <th class="w-10 sm:w-24 p-2 sm:p-4 text-slate-500 font-bold uppercase text-[9px] sm:text-xs text-center">Type</th>
                                </tr>
                            </thead>
                            
                            <tbody class="text-white">
                                @forelse($rounds as $index => $round)
                                    <tr class="border-b border-slate-700/50 hover:bg-slate-700/10 transition-colors relative">
                                        <td class="p-2 sm:p-4 text-center">
                                            <span class="text-slate-500 font-mono text-[10px] sm:text-xs">{{ $index + 1 }}</span>
                                        </td>

                                        @foreach(range(1, $game->player_count) as $pNum)
                                            <td class="p-1 sm:p-4 text-center relative">
                                                <div class="flex items-center justify-center">
                                                    <div class="
                                                        {{ $round->dealer_index == $pNum ? 'bg-yellow-500 shadow-lg shadow-yellow-500/20' : '' }} 
                                                        w-8 h-8 sm:w-12 sm:h-12 
                                                        rounded-full 
                                                        flex items-center justify-center 
                                                        transition-all
                                                    ">
                                                        @if($round->type !== 'pas')
                                                            <span class="
                                                                {{ $round->dealer_index == $pNum ? 'text-slate-900' : ($round->{'score_' . $pNum} >= 0 ? 'text-green-400' : 'text-red-400') }} 
                                                                font-mono font-bold text-sm sm:text-lg
                                                            ">
                                                                {{ $round->{'score_' . $pNum} > 0 ? '+' : '' }}{{ $round->{'score_' . $pNum} }}
                                                            </span>
                                                        @else
                                                            <span class="{{ $round->dealer_index == $pNum ? 'text-slate-900' : 'text-slate-600' }} font-mono text-xs">-</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                        @endforeach                                     

                                        <td class="p-2 text-center">
                                            <div class="flex items-center justify-center gap-1.5">
                                                <span class="sm:hidden text-[9px] font-black text-slate-500 tracking-tighter">
                                                    {{ $round->short_type }}                                             
                                                </span>

                                                <span class="hidden sm:inline-block px-2 py-1 rounded bg-slate-700 text-[10px] uppercase font-bold text-slate-400 whitespace-nowrap">
                                                    {{ $round->formatted_type }}
                                                </span>
                                                
                                                @if($round->multiplier > 1)
                                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[9px] sm:text-[10px] font-black bg-red-500/20 text-red-500 border border-red-500/50 uppercase tracking-tighter shadow-sm">
                                                        x{{ $round->multiplier }}
                                                    </span>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ $game->player_count + 2 }}" class="p-12 text-center text-slate-500 italic">
                                            Nog geen rondes gespeeld.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                            @if($rounds->count() > 0)
                                <tfoot id="bottom-marker" class="bg-slate-900/80 font-bold border-t-2 border-slate-700">
                                    <tr>
                                        <td class="p-2 sm:p-4 text-slate-500 text-[9px] sm:text-xs uppercase text-center">Tot</td>
                                        @foreach(range(1, $game->player_count) as $pNum)
                                            <td class="p-2 sm:p-4 text-center">
                                                @php $total = $rounds->sum('score_' . $pNum); @endphp
                                                <span class="{{ $total >= 0 ? 'text-green-400' : 'text-red-400' }} font-mono text-sm sm:text-xl font-black">
                                                    {{ $total > 0 ? '+' : '' }}{{ $total }}
                                                </span>
                                            </td>
                                        @endforeach
                                        <td></td>
                                    </tr>
                                </tfoot>
                            @endif
                        </table>
                    </div>
                </div>
            </div>

            <div x-show="activeTab === 'chart'" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95">
                <div class="bg-slate-800 border border-slate-700 shadow-2xl sm:rounded-2xl p-4 sm:p-8">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-white font-black uppercase tracking-widest text-sm">Scoreverloop</h3>
                        <span class="text-[10px] text-slate-500 font-bold uppercase">Stand per ronde</span>
                    </div>
                    <div class="relative w-full" style="height: 400px;">
                        <canvas id="scoreChart"></canvas>
                    </div>
                </div>
            </div>

            <div x-show="activeTab === 'rules'" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95">
                <div class="bg-slate-800 border border-slate-700 shadow-2xl sm:rounded-2xl overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-900 text-[10px] uppercase tracking-widest text-slate-500 border-b border-slate-700">
                                    <th class="p-4 w-px whitespace-nowrap">Contract</th>
                                    <th class="p-4 text-blue-400 whitespace-nowrap">Winst</th>
                                    <th class="p-4 text-red-400 whitespace-nowrap">Verlies</th>
                                </tr>
                            </thead>
                            <tbody class="text-xs sm:text-sm font-mono">
                                <tr class="border-b border-slate-700/50 hover:bg-slate-700/20">
                                    <td class="p-4 font-bold text-blue-400 whitespace-nowrap">Samen 8</td>
                                    <td class="p-4 text-white whitespace-nowrap">+8, +11...</td>
                                    <td class="p-4 text-red-400/80 whitespace-nowrap">-11, -14...</td>
                                </tr>
                                <tr class="border-b border-slate-700/50 hover:bg-slate-700/20">
                                    <td class="p-4 font-bold text-yellow-500 whitespace-nowrap">Alleen 5</td>
                                    <td class="p-4 text-white whitespace-nowrap">+3, +4...</td>
                                    <td class="p-4 text-red-400/80">-4, -5...</td>
                                </tr>
                                <tr class="border-b border-slate-700/50 hover:bg-slate-700/20">
                                    <td class="p-4 font-bold text-blue-400 whitespace-nowrap">Samen 9</td>
                                    <td class="p-4 text-white whitespace-nowrap">+11, +14...</td>
                                    <td class="p-4 text-red-400/80">-14, -17...</td>
                                </tr>
                                <tr class="border-b border-slate-700/50 hover:bg-slate-700/20">
                                    <td class="p-4 font-bold text-yellow-500 whitespace-nowrap">Alleen 6</td>
                                    <td class="p-4 text-white whitespace-nowrap">+4, +5...</td>
                                    <td class="p-4 text-red-400/80">-5, -6...</td>
                                </tr>
                                <tr class="border-b border-slate-700/50 hover:bg-slate-700/20">
                                    <td class="p-4 font-bold text-blue-400 whitespace-nowrap">Samen 10</td>
                                    <td class="p-4 text-white whitespace-nowrap">+14, +17...</td>
                                    <td class="p-4 text-red-400/80">-17, -20...</td>
                                </tr>
                                <tr class="border-b border-slate-700/50 hover:bg-slate-700/20">
                                    <td class="p-4 font-bold text-yellow-500 whitespace-nowrap">Alleen 7</td>
                                    <td class="p-4 text-white whitespace-nowrap">+5, +6</td>
                                    <td class="p-4 text-red-400/80">-6, -7...</td>
                                </tr>
                                <tr class="border-b border-slate-700/50 hover:bg-slate-700/20">
                                    <td class="p-4 font-bold text-blue-400 whitespace-nowrap">Samen 11</td>
                                    <td class="p-4 text-white whitespace-nowrap">+17, +20...</td>
                                    <td class="p-4 text-red-400/80">-20, -23...</td>
                                </tr>
                                <tr class="border-b border-slate-700/50 hover:bg-slate-700/20">
                                    <td class="p-4 font-bold text-red-500 whitespace-nowrap">Kleine Miserie</td>
                                    <td class="p-4 text-white whitespace-nowrap">+6</td>
                                    <td class="p-4 text-red-400/80">-6</td>
                                </tr>
                                <tr class="border-b border-slate-700/50 hover:bg-slate-700/20">
                                    <td class="p-4 font-bold text-blue-400 whitespace-nowrap">Samen 12</td>
                                    <td class="p-4 text-white whitespace-nowrap">+20, +30</td>
                                    <td class="p-4 text-red-400/80">-23, -26...</td>
                                </tr>
                                <tr class="border-b border-slate-700/50 hover:bg-slate-700/20">
                                    <td class="p-4 font-bold text-yellow-500 whitespace-nowrap">Alleen 8</td>
                                    <td class="p-4 text-white whitespace-nowrap">+7</td>
                                    <td class="p-4 text-red-400/80">-8, -9...</td>
                                </tr>
                                <tr class="border-b border-slate-700/50 hover:bg-slate-700/20">
                                    <td class="p-4 font-bold text-emerald-400 whitespace-nowrap">Piccolo</td>
                                    <td class="p-4 text-white whitespace-nowrap">+8</td>
                                    <td class="p-4 text-red-400/80">-8</td>
                                </tr>
                                <tr class="border-b border-slate-700/50 hover:bg-slate-700/20">
                                    <td class="p-4 font-bold text-blue-400 whitespace-nowrap">Samen 13</td>
                                    <td class="p-4 text-white whitespace-nowrap">+30</td>
                                    <td class="p-4 text-red-400/80">-26, -29...</td>
                                </tr>
                                <tr class="border-b border-slate-700/50 hover:bg-slate-700/20">
                                    <td class="p-4 font-bold text-purple-400 whitespace-nowrap">Abondance 9</td>
                                    <td class="p-4 text-white whitespace-nowrap">+10, +15...</td>
                                    <td class="p-4 text-red-400/80">-10</td>
                                </tr>
                                <tr class="border-b border-slate-700/50 hover:bg-slate-700/20">
                                    <td class="p-4 font-bold text-orange-400 whitespace-nowrap">Troel</td>
                                    <td class="p-4 text-white whitespace-nowrap">+16 (+30)</td>
                                    <td class="p-4 text-red-400/80">-16</td>
                                </tr>
                                <tr class="border-b border-slate-700/50 hover:bg-slate-700/20">
                                    <td class="p-4 font-bold text-red-500 whitespace-nowrap">Grote Miserie</td>
                                    <td class="p-4 text-white whitespace-nowrap">+12</td>
                                    <td class="p-4 text-red-400/80">-12</td>
                                </tr>
                                <tr class="border-b border-slate-700/50 hover:bg-slate-700/20">
                                    <td class="p-4 font-bold text-purple-400 whitespace-nowrap">Abondance 10</td>
                                    <td class="p-4 text-white whitespace-nowrap">+15, +20...</td>
                                    <td class="p-4 text-red-400/80">-15</td>
                                </tr>
                                <tr class="border-b border-slate-700/50 hover:bg-slate-700/20">
                                    <td class="p-4 font-bold text-purple-400 whitespace-nowrap">Abondance 11</td>
                                    <td class="p-4 text-white whitespace-nowrap">+20, +30</td>
                                    <td class="p-4 text-red-400/80">-20</td>
                                </tr>
                                <tr class="border-b border-slate-700/50 hover:bg-slate-700/20">
                                    <td class="p-4 font-bold text-red-500 whitespace-nowrap">Open Miserie</td>
                                    <td class="p-4 text-white whitespace-nowrap">+24</td>
                                    <td class="p-4 text-red-400/80">-24</td>
                                </tr>
                                <tr class="border-b border-slate-700/50 hover:bg-slate-700/20">
                                    <td class="p-4 font-bold text-purple-400 whitespace-nowrap">Abondance 12</td>
                                    <td class="p-4 text-white whitespace-nowrap">+30</td>
                                    <td class="p-4 text-red-400/80">-30</td>
                                </tr>
                                <tr class="border-b border-slate-700/50 hover:bg-slate-700/20">
                                    <td class="p-4 font-bold text-indigo-400 whitespace-nowrap">Solo Slim</td>
                                    <td class="p-4 text-white whitespace-nowrap">+60</td>
                                    <td class="p-4 text-red-400/80">-60</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <div class="fixed bottom-0 left-0 w-full bg-slate-900/90 backdrop-blur-md border-t border-slate-700 p-4 pb-6 sm:pb-4 z-50">
        <div class="max-w-7xl mx-auto flex items-center justify-center gap-3">
            @if($game->rounds()->exists())
                <form action="{{ route('rounds.destroyLast', $game->id) }}" method="POST" onsubmit="return confirm('Laatste ronde verwijderen?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-3 bg-slate-800 hover:bg-red-600/20 text-red-500 border border-red-500/30 rounded-xl text-[10px] font-black transition-all uppercase tracking-widest">
                        Undo
                    </button>
                </form>
            @endif

            <a href="{{ route('rounds.create', $game->id) }}" class="flex-1 max-w-xs px-6 py-3 bg-blue-600 hover:bg-blue-500 text-white rounded-xl text-center text-xs font-black transition-all uppercase tracking-widest shadow-lg shadow-blue-600/20">
                Nieuwe Ronde
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        window.onload = function() {
            // Enkel scrollen als we op de tabel-tab zitten
            if(window.location.hash === '#bottom-marker') {
                window.scrollTo({
                    top: document.body.scrollHeight,
                    behavior: 'smooth'
                });
            }
        };

        document.addEventListener('DOMContentLoaded', function () {
            const ctx = document.getElementById('scoreChart').getContext('2d');
            const data = @json($chartData);
            const playerCount = {{ $game->player_count }};
            const playerNames = [
                "{{ $game->player_1 }}", "{{ $game->player_2 }}", 
                "{{ $game->player_3 }}", "{{ $game->player_4 }}"
                @if($game->player_count == 5), "{{ $game->player_5 }}" @endif
            ];
            
            const colors = ['#3b82f6', '#ef4444', '#10b981', '#f59e0b', '#8b5cf6'];

            const datasets = [];
            for (let i = 1; i <= playerCount; i++) {
                datasets.push({
                    label: playerNames[i-1],
                    data: data.map(d => d.scores[i]),
                    borderColor: colors[i-1],
                    backgroundColor: colors[i-1],
                    tension: 0.3,
                    borderWidth: 3,
                    pointRadius: 4,
                    hoverRadius: 6
                });
            }

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: data.map(d => 'R' + d.round),
                    datasets: datasets
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    scales: {
                        y: {
                            grid: { color: '#334155' },
                            ticks: { color: '#94a3b8', font: { family: 'monospace' } }
                        },
                        x: {
                            grid: { display: false },
                            ticks: { color: '#94a3b8', font: { family: 'monospace' } }
                        }
                    },
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { color: '#f8fafc', padding: 20, font: { weight: 'bold', size: 12 } }
                        }
                    }
                }
            });
        });
    </script>
</x-app-layout>