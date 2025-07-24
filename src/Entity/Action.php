<?php

namespace App\Entity;

use App\Repository\ActionRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ActionRepository::class)]
class Action
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\OneToOne(inversedBy: 'action', cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: false)]
    private ?IdentifiantAction $idAction = null;

    #[ORM\Column]
    private ?int $Qte = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getIdAction(): ?IdentifiantAction
    {
        return $this->idAction;
    }

    public function setIdAction(IdentifiantAction $idAction): static
    {
        $this->idAction = $idAction;

        return $this;
    }

    public function getQte(): ?int
    {
        return $this->Qte;
    }

    public function setQte(int $Qte): static
    {
        $this->Qte = $Qte;

        return $this;
    }
}
