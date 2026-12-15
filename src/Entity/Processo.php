<?php

namespace App\Entity;

use App\Repository\ProcessoRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProcessoRepository::class)]
class Processo
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 30)]
    private ?string $numero_processo = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $data_distribuicao = null;

    #[ORM\Column]
    private ?\DateTime $data_ultima_mov = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $descricao = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(name: 'cod_classe', referencedColumnName: 'cod_classe', nullable: false)]
    private ?Classe $cod_classe = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(name: 'cod_assunto', referencedColumnName: 'cod_assunto', nullable: false)]
    private ?Assunto $cod_assunto = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(name: 'cod_sit', referencedColumnName: 'cod_sit', nullable: false)]
    private ?Situacao $cod_situacao = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNumeroProcesso(): ?string
    {
        return $this->numero_processo;
    }

    public function setNumeroProcesso(string $numero_processo): static
    {
        $this->numero_processo = $numero_processo;

        return $this;
    }

    public function getDataDistribuicao(): ?\DateTime
    {
        return $this->data_distribuicao;
    }

    public function setDataDistribuicao(?\DateTime $data_distribuicao): static
    {
        $this->data_distribuicao = $data_distribuicao;

        return $this;
    }

    public function getDataUltimaMov(): ?\DateTime
    {
        return $this->data_ultima_mov;
    }

    public function setDataUltimaMov(\DateTime $data_ultima_mov): static
    {
        $this->data_ultima_mov = $data_ultima_mov;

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

    public function getCodClasse(): ?Classe
    {
        return $this->cod_classe;
    }

    public function setCodClasse(?Classe $cod_classe): static
    {
        $this->cod_classe = $cod_classe;

        return $this;
    }

    public function getCodAssunto(): ?Assunto
    {
        return $this->cod_assunto;
    }

    public function setCodAssunto(?Assunto $cod_assunto): static
    {
        $this->cod_assunto = $cod_assunto;

        return $this;
    }

    public function getCodSituacao(): ?Situacao
    {
        return $this->cod_situacao;
    }

    public function setCodSituacao(?Situacao $cod_situacao): static
    {
        $this->cod_situacao = $cod_situacao;

        return $this;
    }
}
