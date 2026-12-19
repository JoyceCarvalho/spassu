<?php

namespace App\Repository;

use App\Entity\Favorito;
use App\Entity\Processo;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Favorito>
 */
class FavoritoRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Favorito::class);
    }

    public function idsProcessosFavoritos(): array
    {
        $linhas = $this->createQueryBuilder('f')
            ->select('IDENTITY(f.processo_id) AS id')
            ->getQuery()
            ->getScalarResult();

        return array_map('intval', array_column($linhas, 'id'));
    }

    public function buscarPorProcesso(Processo $processo): ?Favorito
    {
        return $this->findOneBy(['processo_id' => $processo]);
    }

    public function listarComProcessos(): array
    {
        return $this->createQueryBuilder('f')
            ->innerJoin('f.processo_id', 'p')->addSelect('p')
            ->innerJoin('p.cod_classe', 'c')->addSelect('c')
            ->innerJoin('p.cod_situacao', 's')->addSelect('s')
            ->orderBy('f.criado_em', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
