<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GameController extends Controller
{
    // Toon het overzicht van spellen op het dashboard
    public function index()
    {
        $games = Auth::user()->games()->orderBy('created_at', 'desc')->get();
        return view('dashboard', compact('games'));
    }

    // Sla een nieuw spel op
    public function store(Request $request)
    {
        // 1. Validatie (nu inclusief de dealer_participation)
        $validated = $request->validate([
            'player_count' => 'required|integer|in:4,5',
            'player_1' => 'required|string|max:255',
            'player_2' => 'required|string|max:255',
            'player_3' => 'required|string|max:255',
            'player_4' => 'required|string|max:255',
            'player_5' => 'nullable|required_if:player_count,5|string|max:255',
            'dealer_participation' => 'nullable|boolean',
        ]);

        // 2. Random Naam Generator (De JVP "Flavor")
        $adjectives = ['Dronken', 'Slappe', 'Zwoele', 'Vettige', 'Slimme', 'Valse', 'Rappe', 'Blauwe'];
        $animals = ['Bever', 'Papegaai', 'Wasbeer', 'Egel', 'Kalkoen', 'Marmot', 'Das', 'Otter'];
        $randomName = $adjectives[array_rand($adjectives)] . ' ' . $animals[array_rand($animals)];

        // 3. Spel aanmaken
        $game = auth()->user()->games()->create([
            'name'                 => $randomName,
            'player_count'         => $validated['player_count'],
            'dealer_participation' => $request->has('dealer_participation'), // Pikt de checkbox op
            'player_1'             => $validated['player_1'],
            'player_2'             => $validated['player_2'],
            'player_3'             => $validated['player_3'],
            'player_4'             => $validated['player_4'],
            'player_5'             => ($validated['player_count'] == 5) ? $validated['player_5'] : null,
        ]);

        return redirect()->route('games.show', $game->id);
    }

    // Toon het scoreblad van een specifiek spel
    public function show(Game $game)
    {
        // Check of het spel wel van de ingelogde gebruiker is (security!)
        if ($game->user_id !== Auth::id()) {
            abort(403);
        }

        // We laden ook de rondes in die bij dit spel horen
        $rounds = $game->rounds()->orderBy('created_at', 'asc')->get();

        $chartData = [];
        $currentTotals = array_fill(1, $game->player_count, 0);
        
        // Beginpunt (0 punten voor iedereen)
        $chartData[] = [
            'round' => 0,
            'scores' => $currentTotals
        ];

        foreach ($rounds as $index => $round) {
            foreach (range(1, $game->player_count) as $i) {
                $currentTotals[$i] += $round->{"score_$i"};
            }
            $chartData[] = [
                'round' => $index + 1,
                'scores' => $currentTotals
            ];
        }

        return view('games.show', compact('game', 'rounds', 'chartData'));
    }

    public function updateName(Request $request, Game $game)
    {
        // Check of de gebruiker de eigenaar is
        if ($game->user_id !== auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $game->update([
            'name' => $validated['name']
        ]);

        return response()->json(['success' => true]);
    }

    public function createRound(Game $game)
    {
        if ($game->user_id !== auth()->id()) {
            abort(403);
        }

        // Bepaal wie de volgende deler is
        $lastRound = $game->rounds()->latest()->first();
        $nextDealer = $lastRound ? ($lastRound->dealer_index % $game->player_count) + 1 : 1;

        return view('rounds.create', compact('game', 'nextDealer'));
    }

   public function storeRound(Request $request, Game $game)
    {
        // 1. Bepaal de multiplier op basis van de vorige ronde
        $lastRound = $game->rounds()->latest('id')->first();
        $multiplier = 1;
        
       if ($lastRound && $lastRound->type === 'pas') {
            // Als de vorige een pas was, verdubbelen we de multiplier van die pas-ronde
            $multiplier = $lastRound->multiplier * 2;
        } else {
            // Was de vorige een echt spel? Dan starten we terug bij 1
            $multiplier = 1;
        }

        // 2. Bepaal de VOLGENDE deler (Logica: (Huidige % Totaal) + 1)
        // We nemen de dealer van de vorige ronde, of 1 als er nog geen ronde is.
        if (!$lastRound) {
        // Allereerste ronde: speler 1 begint (Seba)
            $currentDealer = 1;
        } else {
            // Volgende ronde: neem de deler van de vorige en schuif eentje op
            $currentDealer = ($lastRound->dealer_index % $game->player_count) + 1;
        }

        // 3. Afhandeling van "Rondje Pas"
        if ($request->type === 'pas') {
            $game->rounds()->create([
                'type' => 'pas',
                'dealer_index' => $currentDealer, // Hier schuift hij door
                'multiplier' => $multiplier,
                'score_1' => 0, 'score_2' => 0, 'score_3' => 0, 'score_4' => 0, 'score_5' => 0,
            ]);
            return redirect()->route('games.show', $game->id . '#bottom-marker');
        }

        // 4. Normale ronde logica
        $type = $request->type;
        $slagen = (int)$request->slagen;
        $activePlayers = $request->input('active_players', []);
        $playerCount = $game->player_count;
        $numActive = count($activePlayers);

        // Validaties
        if (empty($activePlayers)) {
            return back()->withErrors(['active_players' => 'Selecteer minstens één speler.']);
        }

        // 1. Check of het aantal actieve spelers klopt bij het speltype
        if (in_array($type, ['solo', 'solo_slim', 'miserie', 'open_miserie']) && $numActive !== 1) {
            return back()->withErrors(['active_players' => 'Dit speltype vereist exact 1 speler.'])->withInput();
        }

        if (in_array($type, ['gewoon', 'dans_8', 'dans_9', 'dans_10', 'miserie_twee']) && $numActive !== 2) {
            return back()->withErrors(['active_players' => 'Dit speltype vereist exact 2 spelers.'])->withInput();
        }

        // 2. Slagen validatie (Enkel voor normale contracten, nie$reqt voor miserie)
        if (!str_contains($type, 'miserie')) {
            $minSlagen = 0;
            $maxSlagen = 13;

            // Specifieke minima op basis van type
            if ($type === 'gewoon') $minSlagen = 8;
            if ($type === 'dans_8') $minSlagen = 8;
            if ($type === 'dans_9') $minSlagen = 9;
            if ($type === 'dans_10') $minSlagen = 10;
            if ($type === 'solo_slim') $minSlagen = 13;

            if ($slagen < $minSlagen || $slagen > $maxSlagen) {
                return back()->withErrors(['slagen' => "Voor $type moet je tussen $minSlagen en $maxSlagen slagen opgeven."])->withInput();
            }
        }

        // 3. Miserie resultaten check
        if (str_contains($type, 'miserie')) {
            foreach ($activePlayers as $pIdx) {
                if (!$request->has("result_$pIdx")) {
                    return back()->withErrors(['active_players' => 'Geef voor elke miserie-speler aan of ze gewonnen of verloren hebben.'])->withInput();
                }
            }
        }

        $points = 0;

        // DE PUNTENTABEL (Switch)
        switch ($type) {
            case 'gewoon':
                if ($slagen >= 8) {
                    $table = [8 => 8, 9 => 11, 10 => 14, 11 => 17, 12 => 20, 13 => 30];
                    $points = $table[$slagen] ?? 30;
                } else {
                    $points = -(11 + (7 - $slagen) * 3);
                }
                break;
            case 'accept_9':
                $table = [9 => 11, 10 => 14, 11 => 17, 12 => 20, 13 => 30];
                $points = ($slagen >= 9) ? ($table[$slagen] ?? 30) : -(14 + (8 - $slagen) * 3);
                break;
            case 'accept_10':
                $table = [10 => 14, 11 => 17, 12 => 20, 13 => 30];
                $points = ($slagen >= 10) ? ($table[$slagen] ?? 30) : -(17 + (9 - $slagen) * 3);
                break;
            case 'accept_11':
                $table = [11 => 17, 12 => 20, 13 => 30];
                $points = ($slagen >= 11) ? ($table[$slagen] ?? 30) : -(20 + (10 - $slagen) * 3);
                break;
            case 'accept_12':
                $table = [12 => 20, 13 => 30];
                $points = ($slagen >= 12) ? ($table[$slagen] ?? 30) : -(23 + (11 - $slagen) * 3);
                break;
            case 'accept_13':
                $points = ($slagen == 13) ? 30 : -(26 + (12 - $slagen) * 3);
                break;
            case 'solo_5':
                $points = ($slagen >= 5) ? (3 + ($slagen - 5)) : -(4 + (4 - $slagen));
                break;
            case 'solo_6':
                $points = ($slagen >= 6) ? (4 + ($slagen - 6)) : -(5 + (5 - $slagen));
                break;
            case 'solo_7':
                $points = ($slagen >= 7) ? (5 + ($slagen - 7)) : -(6 + (6 - $slagen));
                break;
            case 'solo_8':
                $points = ($slagen >= 8) ? 7 : -(8 + (7 - $slagen));
                break;
            case 'trull':
                $points = ($slagen >= 8) ? ($slagen == 13 ? 30 : 16) : -16;
                break;
            case 'piccolo':
                $points = ($slagen == 1) ? 8 : -8;
                break;
            case 'abondance_9':
                $table = [9 => 10, 10 => 15, 11 => 20, 12 => 30, 13 => 30];
                $points = ($slagen >= 9) ? ($table[$slagen] ?? 30) : -10;
                break;
            case 'abondance_10':
                $points = ($slagen >= 10) ? 15 : -15;
                break;
            case 'abondance_11':
                $points = ($slagen >= 11) ? 20 : -20;
                break;
            case 'abondance_12':
                $points = ($slagen >= 12) ? 30 : -30;
                break;
            case 'grand_slam':
                $points = ($slagen == 13) ? 60 : -60;
                break;
            case 'small_misery':
                $points = 6;
                break;
            case 'large_misery':
                $points = 12;
                break;
            case 'open_misery':
                $points = 24;
                break;
        }

        // --- PAS DE MULTIPLIER TOE ---
        $points = $points * $multiplier;

       // 5. BEREKENING SCORES
        $scores = array_fill(1, 5, 0);
        $allPlayerIndexes = range(1, $game->player_count);
        $dealerIndex = (int)$request->dealer_index;     
        $dealerScoresWithActive = (bool) $game->dealer_participation;

        if (in_array($type, ['small_misery', 'large_misery', 'open_misery'])) {
            // --- MISERIE LOGICA ---
            foreach ($activePlayers as $pIdx) {
                $won = $request->input("result_$pIdx") === 'win';
                $val = $won ? abs($points) : -abs($points);

                if ($game->player_count === 5) {
                    if ($dealerScoresWithActive) {
                        // Optie 1: Deler betaalt/ontvangt mee met de andere niet-spelers
                        // De speler rekent af tegen 4 man (3 tegenstanders + 1 deler)
                        $opponentsIncludingDealer = array_diff($allPlayerIndexes, [$pIdx]);
                        foreach ($opponentsIncludingDealer as $oIdx) {
                            $scores[$pIdx] += $val;
                            $scores[$oIdx] -= $val;
                        }
                    } else {
                        // Optie 2: Deler doet niet mee
                        // De speler rekent af tegen enkel de 3 actieve tegenstanders
                        $opponentsExcludingDealer = array_diff($allPlayerIndexes, [$pIdx, $dealerIndex]);
                        foreach ($opponentsExcludingDealer as $oIdx) {
                            $scores[$pIdx] += $val;
                            $scores[$oIdx] -= $val;
                        }
                        $scores[$dealerIndex] = 0; // Voor de zekerheid op 0
                    }
                } else {
                    // Standaard 4 spelers miserie
                    $opponents = array_diff($allPlayerIndexes, $activePlayers);
                    foreach ($opponents as $oIdx) {
                        $scores[$pIdx] += $val;
                        $scores[$oIdx] -= $val;
                    }
                }
            }
        } else {
            // --- NORMALE CONTRACTEN LOGICA ---
            $opponents = array_diff($allPlayerIndexes, $activePlayers);

            if ($game->player_count === 5) {
                if ($dealerScoresWithActive) {
                    // OPTIE 1: Deler wint/verliest mee met de actieve spelers
                    $totalPot = $points * count($opponents); 
                    $perWinner = $totalPot / (count($activePlayers) + 1);

                    foreach ($allPlayerIndexes as $i) {
                        if (in_array($i, $activePlayers) || $i === $dealerIndex) {
                            $scores[$i] = $perWinner;
                        } else {
                            $scores[$i] = -$points;
                        }
                    }
                } else {
                    // OPTIE 2: Deler is 'dood'
                    $opponentsWithoutDealer = array_diff($opponents, [$dealerIndex]);
                    $totalPot = $points * count($opponentsWithoutDealer);
                    $perActive = $totalPot / count($activePlayers);

                    foreach ($allPlayerIndexes as $i) {
                        if ($i === $dealerIndex) {
                            $scores[$i] = 0;
                        } elseif (in_array($i, $activePlayers)) {
                            $scores[$i] = $perActive;
                        } else {
                            $scores[$i] = -$points;
                        }
                    }
                }
            } else {
                // STANDAARD 4 SPELERS NORMAAL
                $totalPot = $points * count($opponents);
                $perPlayer = $totalPot / count($activePlayers);
                foreach (range(1, $game->player_count) as $i) {
                    $scores[$i] = in_array($i, $activePlayers) ? $perPlayer : -$points;
                }
            }
        }

        // 6. OPSLAAN
        $roundData = [
            'type' => $type,
            'dealer_index' => $currentDealer, // Gebruik ook hier de berekende dealer
            'multiplier' => $multiplier,
        ];

        for ($i = 1; $i <= 5; $i++) {
            $roundData["score_$i"] = ($i <= $playerCount) ? $scores[$i] : null;
        }

        $game->rounds()->create($roundData);

        return redirect()->route('games.show', $game->id . '#bottom-marker');
    }

    public function destroyLastRound(Game $game)
    {
        // Veiligheidscheck: is de gebruiker eigenaar van het spel?
        if ($game->user_id !== auth()->id()) {
            abort(403);
        }

        // Zoek de laatste ronde van dit spel
        $lastRound = $game->rounds()->latest('id')->first();

        if ($lastRound) {
            $lastRound->delete();
            return back()->with('message', 'Laatste ronde is verwijderd.');
        }

        return back()->withErrors(['error' => 'Geen rondes gevonden om te verwijderen.']);
    }

    public function destroy(Game $game)
    {
        // Check of de ingelogde gebruiker de eigenaar is
        if ($game->user_id !== auth()->id()) {
            abort(403);
        }

        $game->delete(); // Dit wist ook automatisch de gerelateerde rounds als je 'onDelete cascade' hebt in je migratie

        return redirect()->route('dashboard')->with('success', 'Spel succesvol verwijderd.');
    }
}