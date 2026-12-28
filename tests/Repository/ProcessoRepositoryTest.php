<?php

namespace App\Tests\Repository;

use App\Repository\ProcessoRepository;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

final class ProcessoRepositoryTest extends KernelTestCase
{
    public function testBuscaPorSituacaoEmAndamento(): void
    {
        self::bootKernel();
        $repositorio = static::getContainer()->get(ProcessoRepository::class);

        $resultado = $repositorio->buscarParaConsulta(null, null, 'Em andamento');

        $this->assertCount(5, $resultado);
        
    }
}