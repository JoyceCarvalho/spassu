<?php

namespace App\Repository;

use App\Entity\Processo;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use App\Entity\ProcessoParte;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Processo>
 */
class ProcessoRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Processo::class);
    }

    public function buscarParaConsulta(?string $numero, ?string $parte, ?string $situacao): array
    {
        $qb = $this->createQueryBuilder('p')
            ->innerJoin('p.cod_classe', 'c')->addSelect('c')
            ->innerJoin('p.cod_situacao', 's')->addSelect('s')
            ->orderBy('p.data_ultima_mov', 'DESC');

            if ($numero) {
                $qb->andWhere('p.numero_processo LIKE :numero')
                    ->setParameter('numero', '%'.$numero.'%');
            }

            if ($situacao && $situacao !== 'Todas') {
                $qb->andWhere('s.descricao = :situacao')
                    ->setParameter('situacao', $situacao);
            }

            if ($parte) {
                $qb->innerJoin(ProcessoParte::class, 'pp', 'WITH', 'pp.processo_id = p')
                    ->innerJoin('pp.parte_id', 'parte')
                    ->andWhere('LOWER(parte.nome) LIKE :parte')
                    ->setParameter('parte', '%'.mb_strtolower($parte).'%');
            }

        return $qb->getQuery()->getResult();
    }
}
