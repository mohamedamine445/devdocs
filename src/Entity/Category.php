<?php // Ouverture du fichier PHP

namespace App\Entity; // Espace de noms des entités

use App\Repository\CategoryRepository; // Repository associé
use Doctrine\Common\Collections\ArrayCollection; // Collection concrète
use Doctrine\Common\Collections\Collection; // Interface de collection
use Doctrine\DBAL\Types\Types; // Types Doctrine
use Doctrine\ORM\Mapping as ORM; // Attributs de mapping
use Symfony\Component\Validator\Constraints as Assert; // Contraintes de validation

#[ORM\Entity(repositoryClass: CategoryRepository::class)] // Déclare l'entité
class Category // Catégorie de tutoriels (PHP, DevOps…)
{ // Début de la classe
    #[ORM\Id] // Clé primaire
    #[ORM\GeneratedValue] // Auto-incrément
    #[ORM\Column] // Colonne en base
    private ?int $id = null; // Identifiant

    #[ORM\Column(length: 100)] // Colonne nom
    #[Assert\NotBlank(message: 'Le nom est obligatoire.')] // Champ obligatoire
    private ?string $name = null; // Nom de la catégorie

    #[ORM\Column(type: Types::TEXT)] // Colonne texte
    #[Assert\NotBlank(message: 'La description est obligatoire.')] // Champ obligatoire
    private ?string $description = null; // Description

    /** @var Collection<int, Tutorial> */ // Type de la collection
    #[ORM\OneToMany(targetEntity: Tutorial::class, mappedBy: 'category')] // Une catégorie → plusieurs tutoriels
    private Collection $tutorials; // Tutoriels de la catégorie

    public function __construct() { $this->tutorials = new ArrayCollection(); } // Initialise la collection

    public function getId(): ?int { return $this->id; } // Getter id

    public function getName(): ?string { return $this->name; } // Getter nom

    public function setName(string $name): static { $this->name = $name; return $this; } // Setter nom

    public function getDescription(): ?string { return $this->description; } // Getter description

    public function setDescription(string $description): static { $this->description = $description; return $this; } // Setter description

    /** @return Collection<int, Tutorial> */ // Type de retour
    public function getTutorials(): Collection { return $this->tutorials; } // Getter tutoriels

    public function __toString(): string { return (string) $this->name; } // Affichage dans les listes déroulantes
} // Fin de la classe
