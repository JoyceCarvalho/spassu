<?php

namespace App\Tests\Controller;

use App\Repository\ProcessoRepository;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class FavoritosControllerTest extends WebTestCase
{
    public function testPaginaDeFavoritosAbre(): void
    {
        $client = static::createClient();
        $client->request('GET', '/favoritos');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('h1', 'Meus favoritos');

    }

    public function testAlternarFavoritoExigeTokenCsrf(): void
    {
        $client = static::createClient();
        $processo = static::getContainer()->get(ProcessoRepository::class)
            ->findOneBy(['numero_processo' => '0002101-18.2024.8.99.0001']);

        $client->request('POST', '/favoritos/'.$processo->getId().'/alternar');

        $this->assertResponseStatusCodeSame(403);

    }

    public function testAlternarFavoritoComTokenValido(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/');
        $processos = json_decode($crawler->filter('#processos-todos')->text(), true, 512, JSON_THROW_ON_ERROR);
        $alvo = $processos[0];

        $client->request('POST', $alvo['favorito_url'], ['_token' => $alvo['csrf']]);

        $this->assertResponseIsSuccessful();
        $this->assertJson($client->getResponse()->getContent());

        $client->request('GET', '/favoritos');
        $this->assertSelectorTextContains('body', $alvo['numero']);
        
    }
}