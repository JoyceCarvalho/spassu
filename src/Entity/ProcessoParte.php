<?php

namespace App\Entity;

use App\Repository\ProcessoParteRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProcessoParteRepository::class)]
class ProcessoParte
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(name: 'processo_id', referencedColumnName: 'id', nullable: false)]
    private ?Processo $processo_id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(name: 'parte_id', referencedColumnName: 'id', nullable: false)]
    private ?Parte $parte_id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(name: 'cod_polo', referencedColumnName: 'cod_polo', nullable: false)]
    private ?Polo $cod_polo = null;

    public function getId(): ?int
    {
        return $this->id;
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

    public function getParteId(): ?Parte
    {
        return $this->parte_id;
    }

    public function setParteId(?Parte $parte_id): static
    {
        $this->parte_id = $parte_id;

        return $this;
    }

    public function getCodPolo(): ?Polo
    {
        return $this->cod_polo;
    }

    public function setCodPolo(?Polo $cod_polo): static
    {
        $this->cod_polo = $cod_polo;

        return $this;
    }
}
