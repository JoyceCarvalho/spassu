<?php

namespace App\Entity;

use App\Repository\PoloRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PoloRepository::class)]
class Polo
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $cod_polo = null;

    #[ORM\Column(length: 50)]
    private ?string $descricao = null;


    public function getCodPolo(): ?int
    {
        return $this->cod_polo;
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
