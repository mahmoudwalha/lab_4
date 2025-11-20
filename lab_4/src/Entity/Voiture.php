<?php

namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Voiture
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $serie = null;

    #[ORM\Column(type: 'date')]
    private ?\DateTimeInterface $dateMiseEnMarche = null;

    #[ORM\Column(length: 255)]
    private ?string $modele = null;

    #[ORM\Column(type: 'float')]
    private ?float $prixJour = null;

    #[ORM\OneToMany(mappedBy: 'voiture', targetEntity: Location::class)]
    private Collection $locations;

    public function __construct()
    {
        $this->locations = new ArrayCollection();
    }

    // --- getters & setters ---
    public function getId(): ?int { return $this->id; }
    public function getSerie(): ?string { return $this->serie; }
    public function setSerie(string $serie): self { $this->serie = $serie; return $this; }

    public function getDateMiseEnMarche(): ?\DateTimeInterface { return $this->dateMiseEnMarche; }
    public function setDateMiseEnMarche(\DateTimeInterface $date): self { $this->dateMiseEnMarche = $date; return $this; }

    public function getModele(): ?string { return $this->modele; }
    public function setModele(string $modele): self { $this->modele = $modele; return $this; }

    public function getPrixJour(): ?float { return $this->prixJour; }
    public function setPrixJour(float $prixJour): self { $this->prixJour = $prixJour; return $this; }

    public function getLocations(): Collection { return $this->locations; }
}
