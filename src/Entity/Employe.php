<?php

namespace App\Entity;

use App\Repository\EmployeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity; // permet de dire que le champ email doit être unique//
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface; //permet de dire qu'un utilisateur peut s'authentifier avec un mot de passe//
use Symfony\Component\Security\Core\User\UserInterface; //permet de dire que cette entité est un utilisateur//



#[ORM\Entity(repositoryClass: EmployeRepository::class)]

#[UniqueEntity(fields: ['email'], message: 'Cet email est déjà utilisé.')]// permet de dire que le champs email doit être unique//
// implements UserInterface, PasswordAuthenticatedUserInterface  permet de dire que cette entité est un utilisateur qui peut s'authentifier avec un mot de passe//
class Employe implements UserInterface, PasswordAuthenticatedUserInterface   
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Assert\NotBlank]
    private ?string $nom = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Assert\NotBlank]
    private ?string $prenom = null;

    #[ORM\Column(length: 255, unique: true)] // va me permettre de rendre l'émail unique dans la base de données//
    #[Assert\NotBlank]
    #[Assert\Email]
    private ?string $email = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $statut = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $dateArrivee = null;
    
    #[ORM\Column(type: Types::JSON)]
    private array $roles = [];  // va me permettre de stocker les rôles de l'utilisateur en base de données sous forme de tableau JSON//

    #[ORM\Column(length: 255)]
    private ?string $password = null;// va me permettre de stocker le mot de passe haché de l'utilisater en base de données//

    #[ORM\ManyToMany(targetEntity: Projet::class, mappedBy: 'employes')]
    private Collection $projets;

    public function __construct()
    {
        $this->projets = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(?string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getPrenom(): ?string
    {
        return $this->prenom;
    }

    public function setPrenom(?string $prenom): static
    {
        $this->prenom = $prenom;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function getStatut(): ?string
    {
        return $this->statut;
    }

    public function setStatut(?string $statut): static
    {
        $this->statut = $statut;

        return $this;
    }

    public function getDateArrivee(): ?\DateTimeInterface
    { 
        return $this->dateArrivee;
    }

    public function setDateArrivee(?\DateTimeInterface $dateArrivee): static
    {
        $this->dateArrivee = $dateArrivee;

        return $this;
    }

    /**
     * @return Collection<int, Projet>
     */
    public function getProjets(): Collection
    {
        return $this->projets;
    }

    public function addProjet(Projet $projet): static
    {
        if (!$this->projets->contains($projet)) {
            $this->projets->add($projet);
            $projet->addEmploye($this);
        }

        return $this;
    }

    public function removeProjet(Projet $projet): static
    {
        if ($this->projets->removeElement($projet)) {
            $projet->removeEmploye($this);
        }

        return $this;
    }
    public function getUserIdentifier(): string
    {
        return (string) $this->email;
    }

    /**
     * @return list<string>
     */
    public function getRoles(): array
    {
        $roles = $this->roles;
        $roles[] = 'ROLE_USER';
        return array_values(array_unique($roles));
    }

    /**
     * @param list<string> $roles
     */
    public function setRoles(array $roles): static
    {
        $this->roles = $roles;
        return $this;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;
        return $this;
    }

    public function eraseCredentials(): void
    {
        // rien pour l’instant
    }
    public function isChefDeProjet(): bool
    {
        return in_array('ROLE_ADMIN', $this->getRoles(), true);
    }

    public function getRoleLabel(): string
    {
        return $this->isChefDeProjet() ? 'Chef de projet' : 'Collaborateur';
    }
}