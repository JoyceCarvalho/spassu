<?php

namespace App\DataFixtures;

use App\Entity\Assunto;
use App\Entity\Classe;
use App\Entity\Movimentacao;
use App\Entity\Parte;
use App\Entity\Polo;
use App\Entity\Processo;
use App\Entity\ProcessoParte;
use App\Entity\Situacao;
use App\Entity\TipoMovimento;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $situacoes = $this->persistLookup($manager, Situacao::class, [
            'andamento' => 'Em andamento',
            'aguardando' => 'Aguardando ato',
            'baixado' => 'Baixado',
        ]);

        $polos = $this->persistLookup($manager, Polo::class, [
            'ativo' => 'Ativo',
            'passivo' => 'Passivo',
        ]);

        $classes = $this->persistLookup($manager, Classe::class, [
            'acp' => 'Ação Civil Pública',
            'cobranca' => 'Cobrança',
            'comum' => 'Procedimento Comum Cível',
            'execucao' => 'Execução de Título Extrajudicial',
            'alimentos' => 'Ação de Alimentos',
            'ms' => 'Mandado de Segurança',
            'habeas_data' => 'Habeas Data',
            'despejo' => 'Ação de Despejo',
            'embargos' => 'Embargos à Execução',
            'danos' => 'Indenização por Danos Morais',
            'consignacao' => 'Ação de Consignação em Pagamento',
            'cumprimento' => 'Cumprimento de Sentença',
        ]);

        $assuntos = $this->persistLookup($manager, Assunto::class, [
            'ambiente' => 'Proteção do meio ambiente urbano fictício',
            'contratos' => 'Inadimplemento contratual entre pessoas jurídicas fictícias',
            'consumo' => 'Vício de produto em relação de consumo fictícia',
            'titulo' => 'Cobrança de título extrajudicial fictício',
            'familia' => 'Alimentos entre partes fictícias',
            'servidor' => 'Ato administrativo de órgão fictício',
            'dados' => 'Acesso a dados cadastrais em autarquia fictícia',
            'locacao' => 'Despejo por falta de pagamento em locação fictícia',
            'embargos' => 'Excesso de execução em título fictício',
            'moral' => 'Dano moral decorrente de obra fictícia',
            'pagamento' => 'Consignação de aluguéis em contrato fictício',
            'sentenca' => 'Cumprimento de sentença condenatória fictícia',
        ]);

        $tiposMovimento = $this->persistLookup($manager, TipoMovimento::class, [
            'distribuicao' => 'Distribuição',
            'citacao' => 'Citação',
            'juntada' => 'Juntada de petição',
            'conclusao' => 'Conclusão ao juiz',
            'despacho' => 'Despacho',
            'audiencia' => 'Audiência designada',
            'intimacao' => 'Intimação',
            'decisao' => 'Decisão interlocutória',
            'vista' => 'Vista ao Ministério Público',
            'sentenca' => 'Sentença',
            'transito' => 'Trânsito em julgado',
            'baixa' => 'Baixa definitiva',
        ]);

        $partes = $this->persistPartes($manager, [
            'acacias' => ['Associação Recanto das Acácias', 'PJ', '90.000.001/0001-91', 'N'],
            'porto_aurora' => ['Município de Porto Aurora', 'PJ', '90.000.002/0001-72', 'N'],
            'vale_sereno' => ['Cooperativa Vale Sereno', 'PJ', '90.000.003/0001-53', 'N'],
            'porto_claro' => ['Mercado Porto Claro Ltda.', 'PJ', '90.000.004/0001-34', 'N'],
            'liora' => ['Liora Venn', 'PF', '900.000.001-91', 'N'],
            'pedra_azul' => ['Construtora Pedra Azul Ltda.', 'PJ', '90.000.005/0001-15', 'N'],
            'horizonte' => ['Instituto Horizonte Claro', 'PJ', '90.000.006/0001-04', 'N'],
            'rio_manso' => ['Transportes Rio Manso Ltda.', 'PJ', '90.000.007/0001-87', 'N'],
            'nara' => ['Nara Quelin', 'PF', '900.000.002-72', 'N'],
            'caio' => ['Caio Brumel', 'PF', '900.000.003-53', 'N'],
            'otto' => ['Otto Fendrel', 'PF', '900.000.004-34', 'N'],
            'monteclaro' => ['Estado de Monteclaro', 'PJ', '90.000.008/0001-68', 'N'],
            'iara' => ['Iara Solenne', 'PF', '900.000.005-15', 'N'],
            'aguas' => ['Autarquia Águas de Porto Aurora', 'PJ', '90.000.009/0001-49', 'N'],
            'lume' => ['Fundação Lume Educacional', 'PJ', '90.000.010/0001-20', 'N'],
            'davi' => ['Davi Corvane', 'PF', '900.000.006-04', 'N'],
            'clinica' => ['Clínica Aurora Bem-Estar', 'PJ', '90.000.011/0001-00', 'N'],
            'elisa' => ['Elisa Marven', 'PF', '900.000.007-87', 'N'],
            'teo' => ['Téo Alvren', 'PF', '900.000.008-68', 'N'],
        ]);

        foreach ($this->processos() as $dados) {
            $ultima = $dados['movimentacoes'][array_key_last($dados['movimentacoes'])];

            $processo = (new Processo())
                ->setNumeroProcesso($dados['numero'])
                ->setDataDistribuicao(new \DateTime($dados['distribuicao']))
                ->setDataUltimaMov(new \DateTime($ultima['quando']))
                ->setDescricao($dados['descricao'])
                ->setCodClasse($classes[$dados['classe']])
                ->setCodAssunto($assuntos[$dados['assunto']])
                ->setCodSituacao($situacoes[$dados['situacao']]);

            $manager->persist($processo);

            $vinculoAtivo = (new ProcessoParte())
                ->setProcessoId($processo)
                ->setParteId($partes[$dados['ativo']])
                ->setCodPolo($polos['ativo']);
            $manager->persist($vinculoAtivo);

            $vinculoPassivo = (new ProcessoParte())
                ->setProcessoId($processo)
                ->setParteId($partes[$dados['passivo']])
                ->setCodPolo($polos['passivo']);
            $manager->persist($vinculoPassivo);

            foreach ($dados['movimentacoes'] as $movimento) {
                $movimentacao = (new Movimentacao())
                    ->setProcessoId($processo)
                    ->setCodTipoMov($tiposMovimento[$movimento['tipo']])
                    ->setDataMovimentacao(new \DateTime($movimento['quando']))
                    ->setDescricao($movimento['descricao']);
                $manager->persist($movimentacao);
            }
        }

        $manager->flush();
    }

    /**
     * @param class-string $class
     * @param array<string, string> $itens
     *
     * @return array<string, object>
     */
    private function persistLookup(ObjectManager $manager, string $class, array $itens): array
    {
        $mapa = [];

        foreach ($itens as $chave => $descricao) {
            $entidade = (new $class())->setDescricao($descricao);
            $manager->persist($entidade);
            $mapa[$chave] = $entidade;
        }

        return $mapa;
    }

    /**
     * @param array<string, array{0: string, 1: string, 2: string, 3: string}> $itens
     *
     * @return array<string, Parte>
     */
    private function persistPartes(ObjectManager $manager, array $itens): array
    {
        $mapa = [];

        foreach ($itens as $chave => [$nome, $tipo, $documento, $advogado]) {
            $parte = (new Parte())
                ->setNome($nome)
                ->setTipo($tipo)
                ->setCpfCnpj($documento)
                ->setAdvogado($advogado);
            $manager->persist($parte);
            $mapa[$chave] = $parte;
        }

        return $mapa;
    }

    /**
     * @return list<array{
     *     numero: string,
     *     distribuicao: string,
     *     descricao: string,
     *     classe: string,
     *     assunto: string,
     *     situacao: string,
     *     ativo: string,
     *     passivo: string,
     *     movimentacoes: list<array{tipo: string, quando: string, descricao: string}>
     * }>
     */
    private function processos(): array
    {
        return [
            [
                'numero' => '0002101-18.2024.8.99.0001',
                'distribuicao' => '2024-01-10',
                'descricao' => 'Pedido fictício para recuperação de área verde no bairro Recanto das Acácias.',
                'classe' => 'acp',
                'assunto' => 'ambiente',
                'situacao' => 'andamento',
                'ativo' => 'acacias',
                'passivo' => 'porto_aurora',
                'movimentacoes' => [
                    ['tipo' => 'distribuicao', 'quando' => '2024-01-10 09:00:00', 'descricao' => 'Processo fictício distribuído à vara de origem.'],
                    ['tipo' => 'citacao', 'quando' => '2024-02-02 11:20:00', 'descricao' => 'Citação fictícia do município demandado.'],
                    ['tipo' => 'juntada', 'quando' => '2026-11-10 16:48:00', 'descricao' => 'Juntada fictícia de petição da parte autora.'],
                    ['tipo' => 'conclusao', 'quando' => '2026-11-14 09:15:00', 'descricao' => 'Autos fictícios conclusos para decisão.'],
                    ['tipo' => 'despacho', 'quando' => '2026-11-17 14:32:00', 'descricao' => 'Despacho fictício determinando nova manifestação.'],
                ],
            ],
            [
                'numero' => '0002102-03.2025.8.99.0001',
                'distribuicao' => '2025-03-18',
                'descricao' => 'Cobrança fictícia de fornecimento de insumos agrícolas.',
                'classe' => 'cobranca',
                'assunto' => 'contratos',
                'situacao' => 'andamento',
                'ativo' => 'vale_sereno',
                'passivo' => 'porto_claro',
                'movimentacoes' => [
                    ['tipo' => 'distribuicao', 'quando' => '2025-03-18 10:05:00', 'descricao' => 'Processo fictício distribuído.'],
                    ['tipo' => 'citacao', 'quando' => '2025-04-07 13:40:00', 'descricao' => 'Citação fictícia da parte ré.'],
                    ['tipo' => 'juntada', 'quando' => '2026-10-22 15:12:00', 'descricao' => 'Juntada fictícia de contestação.'],
                    ['tipo' => 'audiencia', 'quando' => '2026-11-08 11:12:00', 'descricao' => 'Audiência fictícia de conciliação designada.'],
                ],
            ],
            [
                'numero' => '0002103-88.2024.8.99.0002',
                'distribuicao' => '2024-06-04',
                'descricao' => 'Ação fictícia por atraso na entrega de unidade residencial.',
                'classe' => 'comum',
                'assunto' => 'consumo',
                'situacao' => 'andamento',
                'ativo' => 'liora',
                'passivo' => 'pedra_azul',
                'movimentacoes' => [
                    ['tipo' => 'distribuicao', 'quando' => '2024-06-04 09:30:00', 'descricao' => 'Processo fictício distribuído.'],
                    ['tipo' => 'citacao', 'quando' => '2024-07-01 16:00:00', 'descricao' => 'Citação fictícia da construtora.'],
                    ['tipo' => 'decisao', 'quando' => '2026-09-19 10:44:00', 'descricao' => 'Decisão fictícia sobre produção de prova pericial.'],
                    ['tipo' => 'intimacao', 'quando' => '2026-11-12 17:05:00', 'descricao' => 'Intimação fictícia para indicação de assistente técnico.'],
                ],
            ],
            [
                'numero' => '0002104-73.2023.8.99.0001',
                'distribuicao' => '2023-09-12',
                'descricao' => 'Execução fictícia de contrato de transporte de cargas.',
                'classe' => 'execucao',
                'assunto' => 'titulo',
                'situacao' => 'andamento',
                'ativo' => 'horizonte',
                'passivo' => 'rio_manso',
                'movimentacoes' => [
                    ['tipo' => 'distribuicao', 'quando' => '2023-09-12 08:50:00', 'descricao' => 'Execução fictícia distribuída.'],
                    ['tipo' => 'citacao', 'quando' => '2023-10-03 14:18:00', 'descricao' => 'Citação fictícia para pagamento.'],
                    ['tipo' => 'despacho', 'quando' => '2026-10-30 09:27:00', 'descricao' => 'Despacho fictício sobre pesquisa patrimonial.'],
                    ['tipo' => 'intimacao', 'quando' => '2026-11-19 13:55:00', 'descricao' => 'Intimação fictícia da parte exequente.'],
                ],
            ],
            [
                'numero' => '0002105-58.2026.8.99.0003',
                'distribuicao' => '2026-02-11',
                'descricao' => 'Pedido fictício de alimentos provisionais.',
                'classe' => 'alimentos',
                'assunto' => 'familia',
                'situacao' => 'andamento',
                'ativo' => 'nara',
                'passivo' => 'caio',
                'movimentacoes' => [
                    ['tipo' => 'distribuicao', 'quando' => '2026-02-11 09:10:00', 'descricao' => 'Processo fictício distribuído.'],
                    ['tipo' => 'vista', 'quando' => '2026-02-20 11:00:00', 'descricao' => 'Vista fictícia ao Ministério Público.'],
                    ['tipo' => 'citacao', 'quando' => '2026-03-16 15:33:00', 'descricao' => 'Citação fictícia da parte ré.'],
                    ['tipo' => 'audiencia', 'quando' => '2026-11-21 10:00:00', 'descricao' => 'Audiência fictícia de instrução designada.'],
                ],
            ],
            [
                'numero' => '0002106-43.2023.8.99.0001',
                'distribuicao' => '2023-11-27',
                'descricao' => 'Mandado de segurança fictício contra ato de órgão estadual.',
                'classe' => 'ms',
                'assunto' => 'servidor',
                'situacao' => 'aguardando',
                'ativo' => 'otto',
                'passivo' => 'monteclaro',
                'movimentacoes' => [
                    ['tipo' => 'distribuicao', 'quando' => '2023-11-27 09:45:00', 'descricao' => 'Processo fictício distribuído.'],
                    ['tipo' => 'decisao', 'quando' => '2023-12-05 16:22:00', 'descricao' => 'Decisão fictícia sobre pedido liminar.'],
                    ['tipo' => 'juntada', 'quando' => '2026-11-03 14:09:00', 'descricao' => 'Juntada fictícia de informações da autoridade.'],
                    ['tipo' => 'conclusao', 'quando' => '2026-11-16 10:21:00', 'descricao' => 'Autos fictícios conclusos, aguardando julgamento.'],
                ],
            ],
            [
                'numero' => '0002107-28.2025.8.99.0002',
                'distribuicao' => '2025-08-14',
                'descricao' => 'Pedido fictício de acesso a cadastro mantido por autarquia.',
                'classe' => 'habeas_data',
                'assunto' => 'dados',
                'situacao' => 'aguardando',
                'ativo' => 'iara',
                'passivo' => 'aguas',
                'movimentacoes' => [
                    ['tipo' => 'distribuicao', 'quando' => '2025-08-14 10:12:00', 'descricao' => 'Processo fictício distribuído.'],
                    ['tipo' => 'citacao', 'quando' => '2025-09-02 09:38:00', 'descricao' => 'Notificação fictícia da autoridade coatora.'],
                    ['tipo' => 'juntada', 'quando' => '2026-10-28 18:01:00', 'descricao' => 'Juntada fictícia das informações prestadas.'],
                    ['tipo' => 'conclusao', 'quando' => '2026-11-18 09:05:00', 'descricao' => 'Autos fictícios conclusos, aguardando despacho.'],
                ],
            ],
            [
                'numero' => '0002108-13.2024.8.99.0004',
                'distribuicao' => '2024-04-23',
                'descricao' => 'Ação fictícia de despejo de imóvel institucional.',
                'classe' => 'despejo',
                'assunto' => 'locacao',
                'situacao' => 'aguardando',
                'ativo' => 'lume',
                'passivo' => 'davi',
                'movimentacoes' => [
                    ['tipo' => 'distribuicao', 'quando' => '2024-04-23 08:40:00', 'descricao' => 'Processo fictício distribuído.'],
                    ['tipo' => 'citacao', 'quando' => '2024-05-15 12:16:00', 'descricao' => 'Citação fictícia do locatário.'],
                    ['tipo' => 'audiencia', 'quando' => '2026-10-09 14:50:00', 'descricao' => 'Audiência fictícia realizada.'],
                    ['tipo' => 'intimacao', 'quando' => '2026-11-13 16:27:00', 'descricao' => 'Intimação fictícia para alegações finais, aguardando prazo.'],
                ],
            ],
            [
                'numero' => '0002109-98.2022.8.99.0001',
                'distribuicao' => '2022-12-01',
                'descricao' => 'Embargos fictícios à execução promovida por cooperativa.',
                'classe' => 'embargos',
                'assunto' => 'embargos',
                'situacao' => 'aguardando',
                'ativo' => 'clinica',
                'passivo' => 'vale_sereno',
                'movimentacoes' => [
                    ['tipo' => 'distribuicao', 'quando' => '2022-12-01 09:00:00', 'descricao' => 'Embargos fictícios distribuídos por dependência.'],
                    ['tipo' => 'juntada', 'quando' => '2023-01-19 11:41:00', 'descricao' => 'Juntada fictícia de impugnação.'],
                    ['tipo' => 'despacho', 'quando' => '2026-11-06 10:18:00', 'descricao' => 'Despacho fictício abrindo prazo para memoriais.'],
                    ['tipo' => 'conclusao', 'quando' => '2026-11-20 15:46:00', 'descricao' => 'Autos fictícios conclusos, aguardando sentença.'],
                ],
            ],
            [
                'numero' => '0002110-83.2022.8.99.0001',
                'distribuicao' => '2022-05-09',
                'descricao' => 'Pedido fictício de indenização por danos de obra vizinha.',
                'classe' => 'danos',
                'assunto' => 'moral',
                'situacao' => 'baixado',
                'ativo' => 'elisa',
                'passivo' => 'pedra_azul',
                'movimentacoes' => [
                    ['tipo' => 'distribuicao', 'quando' => '2022-05-09 09:25:00', 'descricao' => 'Processo fictício distribuído.'],
                    ['tipo' => 'sentenca', 'quando' => '2026-08-14 17:10:00', 'descricao' => 'Sentença fictícia de parcial procedência.'],
                    ['tipo' => 'transito', 'quando' => '2026-11-05 17:25:00', 'descricao' => 'Trânsito em julgado fictício certificado.'],
                    ['tipo' => 'baixa', 'quando' => '2026-11-07 12:00:00', 'descricao' => 'Baixa definitiva fictícia dos autos.'],
                ],
            ],
            [
                'numero' => '0002111-68.2021.8.99.0002',
                'distribuicao' => '2021-10-18',
                'descricao' => 'Consignação fictícia de valores de contrato comercial.',
                'classe' => 'consignacao',
                'assunto' => 'pagamento',
                'situacao' => 'baixado',
                'ativo' => 'teo',
                'passivo' => 'porto_claro',
                'movimentacoes' => [
                    ['tipo' => 'distribuicao', 'quando' => '2021-10-18 10:00:00', 'descricao' => 'Processo fictício distribuído.'],
                    ['tipo' => 'sentenca', 'quando' => '2026-07-22 13:35:00', 'descricao' => 'Sentença fictícia declarando quitação.'],
                    ['tipo' => 'transito', 'quando' => '2026-09-30 09:48:00', 'descricao' => 'Trânsito em julgado fictício certificado.'],
                    ['tipo' => 'baixa', 'quando' => '2026-10-15 11:11:00', 'descricao' => 'Baixa definitiva fictícia dos autos.'],
                ],
            ],
            [
                'numero' => '0002112-53.2023.8.99.0003',
                'distribuicao' => '2023-02-06',
                'descricao' => 'Cumprimento fictício de sentença de obrigação de pagar.',
                'classe' => 'cumprimento',
                'assunto' => 'sentenca',
                'situacao' => 'baixado',
                'ativo' => 'horizonte',
                'passivo' => 'rio_manso',
                'movimentacoes' => [
                    ['tipo' => 'distribuicao', 'quando' => '2023-02-06 08:55:00', 'descricao' => 'Cumprimento fictício distribuído.'],
                    ['tipo' => 'intimacao', 'quando' => '2023-03-01 14:20:00', 'descricao' => 'Intimação fictícia para pagamento.'],
                    ['tipo' => 'despacho', 'quando' => '2026-06-18 16:02:00', 'descricao' => 'Despacho fictício homologando o pagamento.'],
                    ['tipo' => 'baixa', 'quando' => '2026-09-02 10:30:00', 'descricao' => 'Baixa definitiva fictícia após satisfação da obrigação.'],
                ],
            ],
        ];
    }
}
