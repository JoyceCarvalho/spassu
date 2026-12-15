<?php

namespace App\Entity;

use App\Repository\SituacaoRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SituacaoRepository::class)]
class Situacao
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $cod_sit = null;

    #[ORM\Column(length: 50)]
    private ?string $descricao = null;

    public function getCodSit(): ?int
    {
        return $this->cod_sit;
    }

    public function getDescricao(): ?string
    {
        return $this->descricao;
    }

    public function setDescricao(?string $descricao): static
    {
        $this->descricao = $descricao;

        return $this;
    }

}
