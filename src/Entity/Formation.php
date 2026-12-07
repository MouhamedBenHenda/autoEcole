<?php

namespace App\Entity;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use App\Repository\FormationRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Formation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    #[ORM\Column(length: 10)]
    private ?string $permisType = null;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2)]
    private ?string $price = null;

    #[ORM\Column]
    private ?int $duration = null;
#[ORM\ManyToOne(targetEntity: User::class)]
#[ORM\JoinColumn(nullable: false)]
private ?User $user = null;
    // Relation OneToMany avec Seance
    #[ORM\OneToMany(mappedBy: 'formation', targetEntity: Seance::class)]
    private Collection $seances;

    public function __construct()
    {
        $this->seances = new ArrayCollection();
            $this->inscriptions = new ArrayCollection();

    }
      // Relation OneToMany avec Seance
#[ORM\OneToMany(mappedBy: 'formation', targetEntity: Inscription::class)]
private Collection $inscriptions; 
    
#[ORM\ManyToOne(targetEntity: Moniteur::class, inversedBy: 'formations')]
#[ORM\JoinColumn(nullable: false)]
private ?Moniteur $moniteur = null;

    // GETTERS

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getPermisType(): ?string
    {
        return $this->permisType;
    }

    public function getPrice(): ?string
    {
        return $this->price;
    }

    public function getDuration(): ?int
    {
        return $this->duration;
    }


    // SETTERS

    public function setName(string $name): static
    {
        $this->name = $name;
        return $this;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;
        return $this;
    }

    public function setPermisType(string $permisType): static
    {
        $this->permisType = $permisType;
        return $this;
    }

    public function setPrice(string $price): static
    {
        $this->price = $price;
        return $this;
    }

    public function setDuration(int $duration): static
    {
        $this->duration = $duration;
        return $this;
    }
    public function getUser(): ?User
{
    return $this->user;
}

public function setUser(?User $user): static
{
    $this->user = $user;
    return $this;
}
public function getMoniteur(): ?Moniteur
{
    return $this->moniteur;
}

public function setMoniteur(?Moniteur $moniteur): static
{
    $this->moniteur = $moniteur;
    return $this;
}
public function addInscription(Inscription $inscription): static
{
    if (!$this->inscriptions->contains($inscription)) {
        $this->inscriptions->add($inscription);
        $inscription->setFormation($this);
    }

    return $this;
}

public function removeInscription(Inscription $inscription): static
{
    if ($this->inscriptions->removeElement($inscription)) {
        if ($inscription->getFormation() === $this) {
            $inscription->setFormation(null);
        }
    }

    return $this;
}
}
