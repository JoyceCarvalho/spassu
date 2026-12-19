<?php

namespace App\Repository;

use App\Entity\ProcessoParte;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ProcessoParte>
 */
class ProcessoParteRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ProcessoParte::class);
    }

    public function buscarProcessoIds(array $ids): array
    {
        return $this->createQueryBuilder('pp')
            ->innerJoin('pp.parte_id', 'parte')->addSelect('parte')
            ->innerJoin('pp.cod_polo', 'polo')->addSelect('polo')
            ->andWhere('IDENTITY(pp.processo_id) IN (:ids)')
            ->setParameter('ids', $ids)
            ->getQuery()
            ->getResult();
    }
}
