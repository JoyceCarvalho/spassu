<?php

namespace App\Entity;

use App\Repository\TipoMovimentoRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TipoMovimentoRepository::class)]
class TipoMovimento
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $cod_tipo_mov = null;

    #[ORM\Column(length: 200)]
    private ?string $descricao = null;

    public function getCodTipoMov(): ?int
    {
        return $this->cod_tipo_mov;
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
