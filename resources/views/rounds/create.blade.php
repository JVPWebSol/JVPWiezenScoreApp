<x-app-layout>
    <div class="py-12" x-data="{ 
        gameType: 'gewoon', 
        slagen: '',
        activePlayers: [],
        allPlayers: [
            @foreach(range(1, $game->player_count) as $i)
                { id: {{ $i }}, name: '{{ $game->{'player_'.$i} }}' },
            @endforeach
        ],
        isMiserie() {
            return ['small_misery', 'large_misery', 'open_misery'].includes(this.gameType);
        }
    }">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            @if ($errors->any())
                <div class="max-w-2xl mx-auto mb-4 p-4 bg-red-900/50 border border-red-500 text-red-200 rounded-xl">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form action="{{ route('rounds.store', $game->id) }}" method="POST" class="space-y-6">
                @csrf
                <input type="hidden" name="dealer_index" value="{{ $nextDealer }}">

                <div class="bg-slate-800 p-4 rounded-xl border border-slate-700 text-center">
                    <span class="text-slate-400 uppercase text-xs tracking-widest">Deler van deze ronde:</span>
                    <div class="text-yellow-500 font-bold text-lg">{{ $game->{'player_' . $nextDealer} }}</div>
                </div>

                <div class="bg-slate-800 p-6 rounded-2xl border border-slate-700 shadow-xl">
                    <label class="block text-blue-400 font-bold mb-4 uppercase text-sm italic">1. Kies het contract</label>
                    <select name="type" x-model="gameType" class="w-full bg-slate-900 border-slate-700 text-white rounded-xl focus:ring-blue-500 py-3">
                        <optgroup label="Samen">
                            <option value="gewoon">Samen 8</option>
                            <option value="accept_9">Samen 9</option>
                            <option value="accept_10">Samen 10</option>
                            <option value="accept_11">Samen 11</option>
                            <option value="accept_12">Samen 12</option>
                            <option value="accept_13">Samen 13</option>
                        </optgroup>
                        <optgroup label="Solo">
                            <option value="solo_5">Solo 5</option>
                            <option value="solo_6">Solo 6</option>
                            <option value="solo_7">Solo 7</option>
                            <option value="solo_8">Solo 8</option>
                        </optgroup>
                        <optgroup label="Miserie">
                            <option value="small_misery">Kleine Miserie</option>
                            <option value="large_misery">Grote Miserie</option>
                            <option value="open_misery">Open Miserie</option>
                        </optgroup>
                        <optgroup label="Speciaal">
                            <option value="trull">Trull</option>
                            <option value="piccolo">Piccolo</option>
                            <option value="abondance_9">Abondance 9</option>
                            <option value="abondance_10">Abondance 10</option>
                            <option value="abondance_11">Abondance 11</option>
                            <option value="abondance_12">Abondance 12</option>
                            <option value="grand_slam">Solo Slim</option>
                        </optgroup>
                    </select>
                </div>

                <div class="bg-slate-800 p-6 rounded-2xl border border-slate-700 shadow-xl">
                    <label class="block text-blue-400 font-bold mb-4 uppercase text-sm italic">2. Wie gaat er aan?</label>
                    <div class="grid grid-cols-2 gap-3">
                        <template x-for="player in allPlayers" :key="player.id">
                            <label 
                                class="flex items-center p-3 rounded-xl border transition-all" 
                                :class="{
                                    'opacity-30 cursor-not-allowed bg-slate-950 border-slate-800': {{ $game->player_count }} == 5 && player.id == {{ $nextDealer }},
                                    'bg-slate-900 border-slate-700 cursor-pointer': !({{ $game->player_count }} == 5 && player.id == {{ $nextDealer }}),
                                    'border-blue-500 bg-blue-500/10': activePlayers.includes(player.id.toString())
                                }"
                            >
                                <input 
                                    type="checkbox" 
                                    name="active_players[]" 
                                    :value="player.id" 
                                    x-model="activePlayers" 
                                    :disabled="{{ $game->player_count }} == 5 && player.id == {{ $nextDealer }}"
                                    class="rounded bg-slate-800 border-slate-600 text-blue-600 focus:ring-blue-500 mr-3 disabled:opacity-0"
                                >
                                <div class="flex flex-col">
                                    <span class="text-white font-medium" x-text="player.name"></span>
                                    <template x-if="player.id == {{ $nextDealer }}">
                                        <span class="text-[9px] text-yellow-500 font-bold uppercase tracking-tighter">Deler</span>
                                    </template>
                                </div>
                            </label>
                        </template>
                    </div>
                </div>

                <div class="bg-slate-800 p-6 rounded-2xl border border-slate-700 shadow-xl" x-show="!isMiserie()">
                    <label class="block text-blue-400 font-bold mb-2 uppercase text-sm italic">3. Aantal slagen gehaald</label>
                    <input placeholder="?" type="number" name="slagen" x-model="slagen" min="0" max="13" :required="!isMiserie() && gameType !== 'pas'" class="w-full bg-slate-900 border-slate-700 text-white rounded-xl focus:ring-blue-500 py-3 text-2xl text-center font-black">
                </div>

                <div class="bg-slate-800 p-6 rounded-2xl border border-slate-700 shadow-xl" x-show="isMiserie()" x-cloak>
                    <label class="block text-blue-400 font-bold mb-4 uppercase text-sm italic">3. Resultaat per speler</label>
                    <div class="space-y-3">
                        <template x-for="playerId in activePlayers" :key="playerId">
                            <div class="flex items-center justify-between p-3 bg-slate-900 rounded-xl border border-slate-700">
                                <span class="text-white font-bold" x-text="allPlayers.find(p => p.id == playerId).name"></span>
                                <div class="flex bg-slate-800 p-1 rounded-lg border border-slate-700">
                                    <label class="px-4 py-1 rounded-md cursor-pointer has-[:checked]:bg-green-600 has-[:checked]:text-white text-slate-500 transition-all">
                                        <input type="radio" :name="'result_' + playerId" value="win" class="hidden" checked>
                                        <span class="text-[10px] font-black uppercase">Win</span>
                                    </label>
                                    <label class="px-4 py-1 rounded-md cursor-pointer has-[:checked]:bg-red-600 has-[:checked]:text-white text-slate-500 transition-all">
                                        <input type="radio" :name="'result_' + playerId" value="lose" class="hidden">
                                        <span class="text-[10px] font-black uppercase">Zak</span>
                                    </label>
                                </div>
                            </div>
                        </template>
                        <div x-show="activePlayers.length === 0" class="text-slate-500 text-sm italic text-center py-4">
                            Selecteer eerst de spelers die miserie gaan...
                        </div>
                    </div>
                </div>

                <div class="flex justify-between items-center pt-4">
                    <a href="{{ route('games.show', $game->id) }}" class="text-slate-500 hover:text-white transition-colors">Annuleren</a>
                    <x-primary-button class="px-10 py-4 shadow-lg shadow-blue-600/20 uppercase tracking-widest text-xs">Ronde Opslaan</x-primary-button>
                    
                </div>
            </form>
            <div class="mt-4">
                <form action="{{ route('rounds.store', $game->id) }}" method="POST">
                    @csrf
                    <input type="hidden" name="type" value="pas">
                    <input type="hidden" name="dealer_index" value="{{ $request->dealer_index ?? $game->rounds->last()?->dealer_index }}">
                    
                    <button type="submit" class="w-full text-[10px] py-3 bg-slate-700 hover:bg-orange-600 text-slate-300 hover:text-white uppercase rounded-xl font-black tracking-[0.2em] transition-all border border-slate-600">
                        Rondje pas
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>