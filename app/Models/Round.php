<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Round extends Model
{
    use HasFactory;

    protected $fillable = [
        'game_id',
        'type',
        'dealer_index',
        'score_1',
        'score_2',
        'score_3',
        'score_4',
        'score_5',
        'multiplier',
    ];

    protected $casts = [
        'id' => 'integer',
        'game_id' => 'integer',
        'dealer_index' => 'integer',
        'score_1' => 'integer',
        'score_2' => 'integer',
        'score_3' => 'integer',
        'score_4' => 'integer',
        'score_5' => 'integer',
        'multiplier' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Een ronde hoort altijd bij een spel
    public function game()
    {
        return $this->belongsTo(Game::class);
    }

    /**
 * Haal de leesbare naam van het speltype op.
 */
public function getFormattedTypeAttribute(): string
    {
        $types = [
            // Samen
            'gewoon'       => 'Samen 8',
            'accept_9'     => 'Samen 9',
            'accept_10'    => 'Samen 10',
            'accept_11'    => 'Samen 11',
            'accept_12'    => 'Samen 12',
            'accept_13'    => 'Samen 13',

            // Solo
            'solo_5'       => 'Solo 5',
            'solo_6'       => 'Solo 6',
            'solo_7'       => 'Solo 7',
            'solo_8'       => 'Solo 8',

            // Miserie
            'small_misery' => 'Kleine Miserie',
            'large_misery' => 'Grote Miserie',
            'open_misery'  => 'Open Miserie',

            // Speciaal
            'trull'        => 'Trull',
            'piccolo'      => 'Piccolo',
            'abondance_9'  => 'Abondance 9',
            'abondance_10' => 'Abondance 10',
            'abondance_11' => 'Abondance 11',
            'abondance_12' => 'Abondance 12',
            'grand_slam'   => 'Solo Slim',
            
            // Systeem
            'pas'          => 'Rondje Pas',
        ];

        return $types[$this->type] ?? ucfirst(str_replace('_', ' ', $this->type));
    }

    public function getShortTypeAttribute(): string
    {
        $shorts = [
            // Samen
            'gewoon'       => 'S8',
            'accept_9'     => 'S9',
            'accept_10'    => 'S10',
            'accept_11'    => 'S11',
            'accept_12'    => 'S12',
            'accept_13'    => 'S13',

            // Solo
            'solo_5'       => 'SL5',
            'solo_6'       => 'SL6',
            'solo_7'       => 'SL7',
            'solo_8'       => 'SL8',

            // Miserie
            'small_misery' => 'KM',
            'large_misery' => 'GM',
            'open_misery'  => 'OM',

            // Speciaal
            'trull'        => 'TR',
            'piccolo'      => 'PI',
            'abondance_9'  => 'A9',
            'abondance_10' => 'A10',
            'abondance_11' => 'A11',
            'abondance_12' => 'A12',
            'grand_slam'   => 'SS',
            
            // Systeem
            'pas'          => 'P',
        ];

        if (isset($shorts[$this->type])) {
            return $shorts[$this->type];
        }
        
        return strtoupper(substr($this->type, 0, 1));
    }
}