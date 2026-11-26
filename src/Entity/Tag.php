<?php // Ouverture du fichier PHP

namespace App\Entity; // Espace de noms des entités

use App\Repository\TagRepository; // Repository associé
use Doctrine\Common\Collections\ArrayCollection; // Collection concrète
use Doctrine\Common\Collections\Collection; // Interface de collection
use Doctrine\ORM\Mapping as ORM; // Attributs de mapping
use Symfony\Component\Validator\Constraints as Assert; // Contraintes de validation

#[ORM\Entity(repositoryClass: TagRepository::class)] // Déclare l'entité
class Tag // Mot-clé (Débutant, Sécurité…)
{ // Début de la classe
    #[ORM\Id] // Clé primaire
    #[ORM\GeneratedValue] // Auto-incrément
    #[ORM\Column] // Colonne en base
    private ?int $id = null; // Identifiant

    #[ORM\Column(length: 50, unique: true)] // Colonne nom unique
    #[Assert\NotBlank(message: 'Le nom du tag est obligatoire.')] // Champ obligatoire
    private ?string $name = null; // Nom du tag

    /** @var Collection<int, Tutorial> */ // Type de la collection
    #[ORM\ManyToMany(targetEntity: Tutorial::class, mappedBy: 'tags')] // Côté inverse du ManyToMany
    private Collection $tutorials; // Tutoriels portant ce tag

    public function __construct() { $this->tutorials = new ArrayCollection(); } // Initialise la collection

    public function getId(): ?int { return $this->id; } // Getter id

    public function getName(): ?string { return $this->name; } // Getter nom

    public function setName(string $name): static { $this->name = $name; return $this; } // Setter nom

    /** @return Collection<int, Tutorial> */ // Type de retour
    public function getTutorials(): Collection { return $this->tutorials; } // Getter tutoriels

    public function __toString(): string { return (string) $this->name; } // Affichage texte
} // Fin de la classe
