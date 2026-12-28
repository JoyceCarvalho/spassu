<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class ProcessosControllerTest extends WebTestCase
{
    public function testListaOsDozeProcessosDasSeeds(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('h1', 'Consulta de processos');
        $this->assertSelectorTextContains('[data-consulta-target="contador"]', '12 processos');
        $this->assertGreaterThanOrEqual(12, $crawler->filter('[data-consulta-target="tabela"] tr')->count());

    }

    public function testFiltraPorNumeroDoProcesso(): void
    {
        $client = static::createClient();
        $client->request('GET', '/', ['numero' => '0002101-18.2024.8.99.0001']);

        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('body', '0002101-18.2024.8.99.0001');
        $this->assertSelectorTextContains('[data-consulta-target="contador"]', '1 processo');
        
    }

    public function testFiltraPorParte(): void
    {
        $client = static::createClient();
        $client->request('GET', '/', ['parte' => 'Liora Venn']);
        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('body', 'Liora Venn');
        $this->assertSelectorTextContains('body', 'Construtora Pedra Azul Ltda.');

    }

    public function testFiltraPorSituacaoBaixado(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/', ['situacao' => 'Baixado']);
        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('[data-consulta-target="contador"]', '3 processos');
        $this->assertSame(3, $crawler->filter('[data-consulta-target="tabela"] tr')->count());

    }

    public function testBuscaSemResultadoMostraEstadoVazio(): void
    {
        $client = static::createClient();
        $client->request('GET', '/', ['numero' => '0000000-00.0000.0.00.0000']);
        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('[data-consulta-target="vazio"]:not([hidden])');

    }

    public function testPaginaEmbutesDetalhesEMovimentacoes(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/');
        $json = $crawler->filter('#processos-todos')->text();
        $processos = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
        $this->assertCount(12, $processos);
        $this->assertNotEmpty($processos[0]['movimentacoes']);
        $this->assertArrayHasKey('classe', $processos[0]);
        $this->assertArrayHasKey('parte_a', $processos[0]);
        $this->assertArrayHasKey('distribuicao', $processos[0]);

    }
}