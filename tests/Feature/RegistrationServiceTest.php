<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use DomainException;

use App\Models\User;
use App\Models\Team;
use App\Models\Tournament;
use App\Models\Registration;

use App\Services\RegistrationService;

class RegistrationServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_incricoes_valida(): void
    {
        $organizador = User::factory()->create([
            'gamertag' => 'T1',
        ]);

        $torneio = Tournament::factory()->create([
            'organizer_id' => $organizador->id,
            'status' => 'aberto',
            'max_teams' => 4,
        ]);

        $capitao = User::factory()->create([
            'gamertag' => 'GENG',
        ]);

        $equipe = Team::factory()->create([
            'captain_id' => $capitao->id,
            'gamertag' => 'GENG',
        ]);

        $service = app(RegistrationService::class);

        $service->registerTeam($torneio, $equipe);

        $this->assertDatabaseHas('registrations', [
            'tournament_id' => $torneio->id,
            'team_id' => $equipe->id,
            'status' => 'confirmada',
        ]);

        $this->assertEquals(3, $torneio->fresh()->availableSlots());
    }
}