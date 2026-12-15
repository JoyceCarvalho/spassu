<?php

namespace App\Entity;

use App\Repository\MovimentacaoRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: MovimentacaoRepository::class)]
class Movimentacao
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?\DateTime $data_movimentacao = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $descricao = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(name: 'processo_id', referencedColumnName: 'id', nullable: false)]
    private ?Processo $processo_id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(name: 'cod_tipo_mov', referencedColumnName: 'cod_tipo_mov', nullable: false)]
    private ?TipoMovimento $cod_tipo_mov = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDataMovimentacao(): ?\DateTime
    {
        return $this->data_movimentacao;
    }

    public function setDataMovimentacao(\DateTime $data_movimentacao): static
    {
        $this->data_movimentacao = $data_movimentacao;

        return $this;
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

    public function getProcessoId(): ?Processo
    {
        return $this->processo_id;
    }

    public function setProcessoId(?Processo $processo_id): static
    {
        $this->processo_id = $processo_id;

        return $this;
    }

    public function getCodTipoMov(): ?TipoMovimento
    {
        return $this->cod_tipo_mov;
    }

    public function setCodTipoMov(?TipoMovimento $cod_tipo_mov): static
    {
        $this->cod_tipo_mov = $cod_tipo_mov;

        return $this;
    }
}
