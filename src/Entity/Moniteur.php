<?php

namespace App\Entity;

use App\Repository\MoniteurRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

#[ORM\Entity]
class Moniteur
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column(length: 255)]
    private ?string $prenom = null;

    #[ORM\Column(length: 255, unique: true)]
    private ?string $email = null;

    #[ORM\Column(length: 20)]
    private ?string $telephone = null;

    #[ORM\Column(length: 255)]
    private ?string $specialite = null;

    // Relation avec User
    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'moniteurs')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $user = null;

    // Relation avec Formation
    #[ORM\OneToMany(mappedBy: 'moniteur', targetEntity: Formation::class)]
    private Collection $formations;

    // Relation avec Seance
    #[ORM\OneToMany(mappedBy: 'moniteur', targetEntity: Seance::class)]
    private Collection $seances;
#[ORM\OneToMany(mappedBy: 'moniteur', targetEntity: Vehicule::class)]
private Collection $vehicules;
    public function __construct()
    {
        $this->formations = new ArrayCollection();
        $this->seances = new ArrayCollection();
        $this->vehicules = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;
        return $this;
    }

    public function getPrenom(): ?string
    {
        return $this->prenom;
    }

    public function setPrenom(string $prenom): static
    {
        $this->prenom = $prenom;
        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;
        return $this;
    }

    public function getTelephone(): ?string
    {
        return $this->telephone;
    }

    public function setTelephone(string $telephone): static
    {
        $this->telephone = $telephone;
        return $this;
    }

    public function getSpecialite(): ?string
    {
        return $this->specialite;
    }

    public function setSpecialite(string $specialite): static
    {
        $this->specialite = $specialite;
        return $this;
    }

    // Relation User

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;
        return $this;
    }

    // Relation Formation

    public function getFormations(): Collection
    {
        return $this->formations;
    }

    public function addFormation(Formation $formation): static
    {
        if (!$this->formations->contains($formation)) {
            $this->formations->add($formation);
            $formation->setMoniteur($this);
        }

        return $this;
    }

    public function removeFormation(Formation $formation): static
    {
        if ($this->formations->removeElement($formation)) {
            // Ne pas mettre le moniteur à null si la relation
            // Formation -> Moniteur est obligatoire.
        }

        return $this;
    }

    // Relation Seance

    public function getSeances(): Collection
    {
        return $this->seances;
    }

    public function addSeance(Seance $seance): static
    {
        if (!$this->seances->contains($seance)) {
            $this->seances->add($seance);
            $seance->setMoniteur($this);
        }

        return $this;
    }

    public function removeSeance(Seance $seance): static
    {
        if ($this->seances->removeElement($seance)) {
            // Ne pas mettre le moniteur à null car cette relation
            // est obligatoire dans l'entité Seance.
        }

        return $this;
    }
    /**
 * @return Collection<int, Vehicule>
 */
public function getVehicules(): Collection
{
    return $this->vehicules;
}

public function addVehicule(Vehicule $vehicule): static
{
    if (!$this->vehicules->contains($vehicule)) {
        $this->vehicules->add($vehicule);
        $vehicule->setMoniteur($this);
    }

    return $this;
}

public function removeVehicule(Vehicule $vehicule): static
{
    $this->vehicules->removeElement($vehicule);

    return $this;
}
}
