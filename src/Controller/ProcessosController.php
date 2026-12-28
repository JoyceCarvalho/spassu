<?php

namespace App\Controller;

use App\Entity\Processo;

use App\Repository\ProcessoRepository;
use App\Repository\ProcessoParteRepository;
use App\Repository\MovimentacaoRepository;
use App\Repository\FavoritoRepository;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class ProcessosController extends AbstractController
{
    #[Route('/', name: 'processos')]
    public function index(
        Request $request,
        ProcessoRepository $processos,
        ProcessoParteRepository $processoPartes,
        MovimentacaoRepository $movimentacoes,
        FavoritoRepository $favoritos,
    ): Response {
        $numero = trim((string) $request->query->get('numero', ''));
        $parte = trim((string) $request->query->get('parte', ''));
        $situacao = (string) $request->query->get('situacao', 'Todas');

        $lista = $processos->buscarParaConsulta($numero ?: null, $parte ?: null, $situacao);
        $listaTodos = $processos->buscarParaConsulta(null, null, 'Todas');
        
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
                'quando_iso' => $mov->getDataMovimentacao()->format('Y-m-d H:i:s'),
                'descricao' => $mov->getDescricao(),
            ];
        }

        $mapaSituacao = [
            'Em andamento' => 'andamento',
            'Aguardando ato' => 'aguardando',
            'Baixado' => 'baixado',
        ];

        $idsFavoritos = $favoritos->idsProcessosFavoritos();

        $itens = $this->montarItens($lista, $partesPorProcesso, $movsPorProcesso, $mapaSituacao, $idsFavoritos);
        $itensTodos = $this->montarItens($listaTodos, $partesPorProcesso, $movsPorProcesso, $mapaSituacao, $idsFavoritos);

        $estado = $itens === [] ? 'vazio' : 'resultados';

        $atalho = (string) $request->query->get('estado', '');
        if (in_array($atalho, ['carregando', 'vazio', 'erro'], true)) {
            $estado = $atalho;
        }

        return $this->render('processos/index.html.twig', [
            'estado' => $estado,
            'processos' => $itens,
            'processosTodos' => $itensTodos,
            'filtros' => compact('numero', 'parte', 'situacao'),
            'totais' => [
                'encontrados' => count($itens),
                'andamento' => count(array_filter($itens, fn ($i) => $i['situacao'] === 'andamento')),
                'aguardando' => count(array_filter($itens, fn ($i) => $i['situacao'] === 'aguardando')),
                'baixado' => count(array_filter($itens, fn ($i) => $i['situacao'] === 'baixado')),
            ],
        ]);
    }

    private function montarItens(
        array $lista, 
        array $partesPorProcesso, 
        array $movsPorProcesso, 
        array $mapaSituacao, 
        array $idsFavoritos
    ): array {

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
                'quando_iso' => $ultima['quando_iso'] ?? '',
                'distribuicao' => $processo->getDataDistribuicao()->format('d/m/Y'),
                'favorito' => in_array($id, $idsFavoritos, true),
                'movimentacoes' => $movsPorProcesso[$id] ?? [],
            ];
        }

        return $itens;
    }
}
