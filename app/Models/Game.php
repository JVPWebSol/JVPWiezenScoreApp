<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    protected $fillable = ['name', 'player_count', 'user_id', 'player_1', 'player_2', 'player_3', 'player_4', 'player_5', 'dealer_index', 'dealer_scores','dealer_participation'];
    protected $casts = [
        'id' => 'integer',
        'user_id' => 'integer',
        'player_count' => 'integer',
        'dealer_index' => 'integer',
        'dealer_participation' => 'boolean',
        'dealer_scores' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function rounds() {
        return $this->hasMany(Round::class);
    }

    public function getPlayerTotals()
    {
        // We selecteren de som van elke score-kolom in één query
        return $this->rounds()
            ->selectRaw('SUM(score_1) as s1, SUM(score_2) as s2, SUM(score_3) as s3, SUM(score_4) as s4, SUM(score_5) as s5')
            ->first();
    }
}


