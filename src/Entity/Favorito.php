<?php

namespace App\Entity;

use App\Repository\FavoritoRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: FavoritoRepository::class)]
#[ORM\UniqueConstraint(name: 'uniq_favorito_processo', columns: ['processo_id'])]
class Favorito
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?\DateTime $criado_em = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(name: 'processo_id', referencedColumnName: 'id', nullable: false, onDelete: 'CASCADE')]
    private ?Processo $processo_id = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCriadoEm(): ?\DateTime
    {
        return $this->criado_em;
    }

    public function setCriadoEm(\DateTime $criado_em): static
    {
        $this->criado_em = $criado_em;

        return $this;
    }

    public function getProcessoId(): ?Processo
    {
        return $this->processo_id;
    }

    public function setProcessoId(?Processo $processo_id): static
    {
        $this->processo_id = $processo_id;

        return $this;
    }
}
