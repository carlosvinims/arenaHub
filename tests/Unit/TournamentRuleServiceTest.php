<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\TournamentRuleService;

class TournamentRuleServiceTest extends TestCase
{
    public function test_idade_maior_que_16(): void
    {
        $elegibleAge = new TournamentRuleService();

        $resultado = $elegibleAge->isElegibleAge('1999/10/06');

        $this->assertTrue($resultado);
    }

    public function test_idade_menor_que_16(): void
    {
        $elegibleAge = new TournamentRuleService();

        $resultado = $elegibleAge->isElegibleAge('2015/05/12');

        $this->assertFalse($resultado);
    }

    public function test_verificar_distribuicao_de_premiacao(): void
    {
        $torneio = new TournamentRuleService();

        $resultado = $torneio->calculatePrizeDistribution(50.00, 8);

        $this->assertEquals(400.00, $resultado['gross_total']);
        $this->assertEquals(40.00, $resultado['platform_fee']);
        $this->assertEquals(360.00, $resultado['net_prize_pool']);
        $this->assertEquals(252.00, $resultado['first_place']);
        $this->assertEquals(108.00, $resultado['second_place']);
    }

    public function test_verificar_calculo_de_atualizacao_de_ranking(): void
    {
        $ranking = new TournamentRuleService();

        $vencedor = $ranking->calculateUpdateRanking(0, true);

        $perdedor = $ranking->calculateUpdateRanking(0, false);

        $this->assertEquals(25, $vencedor);
        $this->assertEquals(0, $perdedor);
    }
    
}