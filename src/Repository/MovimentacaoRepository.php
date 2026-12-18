<?php

namespace App\Repository;

use App\Entity\Movimentacao;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Movimentacao>
 */
class MovimentacaoRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Movimentacao::class);
    }

    public function buscarProcessoIds(array $ids): array
    {
        return $this->createQueryBuilder('m')
        ->innerJoin('m.cod_tipo_mov', 'tipo')->addSelect('tipo')
        ->andWhere('IDENTITY(m.processo_id) IN (:ids)')
        ->setParameter('ids', $ids)
        ->orderBy('m.data_movimentacao', 'DESC')
        ->getQuery()
        ->getResult();
    }
}
