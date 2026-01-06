<x-app-layout>
    <x-slot name="header" class="bg-slate-800">
        <h2 class="font-semibold text-xl text-white leading-tight ">
            {{ __('Wiezen Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                <div class="p-6 bg-slate-800 border border-slate-700 shadow sm:rounded-2xl" x-data="{ players: 4 }">
                    <h3 class="text-lg font-bold text-white mb-4 italic">Nieuw Spel Starten</h3>
                    
                    <form action="{{ route('games.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <div class="mb-6 bg-slate-900/50 p-4 rounded-xl border border-slate-700">
                            <x-input-label value="Aantal spelers" />
                            <div class="flex gap-6 mt-2">
                                <label class="flex items-center text-white cursor-pointer group">
                                    <input type="radio" name="player_count" value="4" x-model.number="players" 
                                        class="w-4 h-4 text-blue-600 bg-slate-900 border-slate-700 focus:ring-blue-500 focus:ring-offset-slate-800">
                                    <span class="ml-2 group-hover:text-blue-400 transition-colors">4 Spelers</span>
                                </label>
                                <label class="flex items-center text-white cursor-pointer group">
                                    <input type="radio" name="player_count" value="5" x-model.number="players" 
                                        class="w-4 h-4 text-blue-600 bg-slate-900 border-slate-700 focus:ring-blue-500 focus:ring-offset-slate-800">
                                    <span class="ml-2 group-hover:text-blue-400 transition-colors">5 Spelers</span>
                                </label>
                            </div>

                            <div x-show="players === 5" x-cloak x-transition class="mt-4 pt-4 border-t border-slate-700">
                                <label class="flex items-center cursor-pointer group">
                                    <input type="checkbox" name="dealer_participation" value="1" checked
                                        class="w-4 h-4 text-orange-600 bg-slate-900 border-slate-700 rounded focus:ring-orange-500 focus:ring-offset-slate-800">
                                    <span class="ml-2 text-sm text-slate-300 group-hover:text-white transition-colors">Deler scoort mee</span>
                                </label>
                                <p class="mt-1 text-[10px] text-slate-500">Indien aan: de deler wint/verliest mee met de spelende groep.</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-4">
                            <div>
                                <x-input-label for="player_1" value="Speler 1 (Deler)" />
                                <x-text-input id="player_1" name="player_1" value="Seba" type="text" class="mt-1 block w-full" placeholder="Naam speler 1" required />
                            </div>
                            <div>
                                <x-input-label for="player_2" value="Speler 2" />
                                <x-text-input id="player_2" name="player_2" value="Aurelie" type="text" class="mt-1 block w-full" placeholder="Naam speler 2" required />
                            </div>
                            <div>
                                <x-input-label for="player_3" value="Speler 3" />
                                <x-text-input id="player_3" name="player_3" value="Luk" type="text" class="mt-1 block w-full" placeholder="Naam speler 3" required />
                            </div>
                            <div>
                                <x-input-label for="player_4" value="Speler 4" />
                                <x-text-input id="player_4" name="player_4" value="Helga" type="text" class="mt-1 block w-full" placeholder="Naam speler 4" required />
                            </div>
                            <div x-show="players === 5" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform -translate-y-2">
                                <x-input-label for="player_5" value="Speler 5" />
                                <x-text-input id="player_5" name="player_5" value="Jaryd" class="mt-1 block w-full" />
                            </div>
                        </div>

                        <div class="pt-4">
                            <x-primary-button>
                                Start Nieuw Spel
                            </x-primary-button>
                        </div>
                    </form>
                </div>

                <div class="p-6 bg-slate-800 border border-slate-700 shadow sm:rounded-2xl">
                    <h3 class="text-lg font-bold text-white mb-4 italic">Vorige Spellen</h3>
                    
                    @if($games->isEmpty())
                        <div class="text-slate-400 py-10 text-center border-2 border-dashed border-slate-700 rounded-xl">
                            Nog geen spellen geregistreerd. <br>Vul de namen links in om te beginnen!
                        </div>
                    @else
                        <ul class="space-y-3">
                            @foreach($games as $game)
                                <li class="bg-slate-900 p-4 rounded-xl border border-slate-700 flex justify-between items-center group hover:border-blue-500 transition-colors">
                                    <div>
                                        <p class="text-white font-semibold italic">
                                            {{ $game->name }}
                                        </p>
                                        <p class="text-xs text-slate-500">{{ $game->created_at->format('d/m/Y H:i') }}</p>
                                    </div>

                                    <div class="flex items-center gap-4">
                                        <a href="{{ route('games.show', $game->id) }}" class="text-blue-500 hover:text-blue-400 font-bold text-sm">
                                            Openen &rarr;
                                        </a>
                                        
                                        <form action="{{ route('games.destroy', $game->id) }}" method="POST" 
                                            onsubmit="return confirm('Ben je zeker dat je dit spel volledig wilt verwijderen? Dit kan niet ongedaan worden gemaakt.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-slate-500 hover:text-red-500 transition-colors p-1 flex items-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>

            </div>
        </div>
    </div>
</x-app-layout>