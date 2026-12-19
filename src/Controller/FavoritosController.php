<?php

namespace App\Controller;

use App\Entity\Favorito;
use App\Entity\Processo;
use App\Repository\FavoritoRepository;
use App\Repository\ProcessoRepository;
use App\Repository\ProcessoParteRepository;
use App\Repository\MovimentacaoRepository;

use Doctrine\ORM\EntityManagerInterface;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class FavoritosController extends AbstractController
{
    #[Route('/favoritos', name: 'favoritos')]
    public function index(
        Request $request,
        FavoritoRepository $favoritos,
        ProcessoRepository $processo,
        ProcessoParteRepository $processoPartes,
        MovimentacaoRepository $movimentacoes,
    ): Response {
        $lista = [];
        foreach ($favoritos->listarComProcessos() as $favorito) {
            $lista[] = $favorito->getProcessoId();
        }

        $ids = array_map(fn (Processo $p) => $p->getId(), $lista);
        $partesPorProcesso = [];
        foreach ($ids ? $processoPartes->buscarProcessoIds($ids) : [] as $vinculo) {
            $id = $vinculo->getProcessoId()->getId();
            $polo = $vinculo->getCodPolo()->getDescricao();
            $partesPorProcesso[$id][$polo] = $vinculo->getParteId()->getNome();
        }

        $movsPorProcesso = [];
        foreach ($ids ? $movimentacoes->buscarProcessoIds($ids) : [] as $mov) {
            $id = $mov->getProcessoId()->getId();
            $movsPorProcesso[$id][] = [
                'tipo' => $mov->getCodTipoMov()->getDescricao(),
                'quando' => $mov->getDataMovimentacao()->format('d/m/Y H:i'),
                'descricao' => $mov->getDescricao(),
            ];
        }

        $mapaSituacao = [
            'Em andamento' => 'andamento',
            'Aguardando ato' => 'aguardando',
            'Baixado' => 'baixado',
        ];

        $itens = [];
        foreach ($lista as $processo) {
            $id = $processo->getId();
            $ultima = $movsPorProcesso[$id][0] ?? null;
            $chave = $mapaSituacao[$processo->getCodSituacao()->getDescricao()] ?? 'andamento';
            $itens[] = [
                'id' => $id,
                'numero' => $processo->getNumeroProcesso(),
                'parte_a' => $partesPorProcesso[$id]['Ativo'] ?? '',
                'parte_b' => $partesPorProcesso[$id]['Passivo'] ?? '',
                'classe' => $processo->getCodClasse()->getDescricao(),
                'situacao' => $chave,
                'movimento' => $ultima['tipo'] ?? '',
                'quando' => $ultima['quando'] ?? '',
                'distribuicao' => $processo->getDataDistribuicao()->format('d/m/Y'),
                'favorito' => true,
                'movimentacoes' => $movsPorProcesso[$id] ?? [],
            ];
        }
        
        $estado = $itens === [] ? 'vazio' : 'resultados';

        return $this->render('favoritos/index.html.twig', [
            'controller_name' => 'FavoritosController',
            'estado' => $estado,
            'processos' => $itens,	
        ]);
    }

    #[Route('/favoritos/{id}/alternar', name: 'favoritos_alternar', methods: ['POST'])]
    public function alternar(
        int $id,
        Request $request,
        ProcessoRepository $processo,
        FavoritoRepository $favorito,
        EntityManagerInterface $em,
    ): Response
    {
        if (!$this->isCsrfTokenValid('favorito_'.$id, (string) $request->request->get('_token'))) {
            return $this->json(['error' => 'Token inválido'], 403);
        }

        $processo = $processo->find($id);
        if (!$processo instanceof Processo) {
            return $this->json(['error' => 'Processo não encontrado'], 404);
        }
        
        $existente = $favorito->buscarPorProcesso($processo);
        if ($existente) {
            $em->remove($existente);
            $agoraFavorito = false;
        } else {
            $novo = (new Favorito())
                ->setProcessoId($processo)
                ->setCriadoEm(new \DateTime());
            $em->persist($novo);
            $agoraFavorito = true;
        }

        $em->flush();
        
        return $this->json([
            'id' => $id, 
            'favorito' => $agoraFavorito
        ]);
    }
}
