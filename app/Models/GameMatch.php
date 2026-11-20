<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['tournament_id', 'team_a_id', 'tema_b_id', 'score_a', 'score_b', 'winner_team_id', 'status'])]

class GameMatch extends Model
{
    protected $table = 'matches';

    public function tournament(): BelongsTo
    {
        return $this->belongsTo(Tournament::class);
    }

    public function teamA(): BelongsTo
    {
        return  $this->belongsTo(Team::class, 'team_a_id');
    }

     public function teamB(): BelongsTo
    {
        return  $this->belongsTo(Team::class, 'team_b_id');
    }

     public function winner(): BelongsTo
    {
        return  $this->belongsTo(Team::class, 'team_winner_id');
    }
}


