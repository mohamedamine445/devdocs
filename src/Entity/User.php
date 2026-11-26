<?php // Ouverture du fichier PHP

namespace App\Entity; // Espace de noms des entités

use App\Repository\UserRepository; // Repository associé à l'entité User
use Doctrine\Common\Collections\ArrayCollection; // Collection Doctrine concrète
use Doctrine\Common\Collections\Collection; // Interface de collection Doctrine
use Doctrine\ORM\Mapping as ORM; // Attributs de mapping Doctrine
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity; // Contrainte d'unicité en base
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface; // Interface mot de passe
use Symfony\Component\Security\Core\User\UserInterface; // Interface utilisateur du SecurityBundle
use Symfony\Component\Validator\Constraints as Assert; // Contraintes de validation

#[ORM\Entity(repositoryClass: UserRepository::class)] // Déclare l'entité et son repository
#[ORM\Table(name: '`user`')] // Nom de table échappé (mot réservé SQL)
#[UniqueEntity(fields: ['email'], message: 'Cet e-mail est déjà utilisé.')] // E-mail unique
#[UniqueEntity(fields: ['pseudonyme'], message: 'Ce pseudonyme est déjà pris.')] // Pseudo unique
class User implements UserInterface, PasswordAuthenticatedUserInterface // Classe utilisateur
{ // Début de la classe
    #[ORM\Id] // Clé primaire
    #[ORM\GeneratedValue] // Valeur auto-incrémentée
    #[ORM\Column] // Colonne en base
    private ?int $id = null; // Identifiant

    #[ORM\Column(length: 180, unique: true)] // Colonne e-mail unique
    #[Assert\NotBlank(message: "L'e-mail est obligatoire.")] // Champ obligatoire
    #[Assert\Email(message: "Le format de l'e-mail est invalide.")] // Format e-mail vérifié
    private ?string $email = null; // Adresse e-mail

    /** @var list<string> */ // Type du tableau de rôles
    #[ORM\Column] // Colonne JSON des rôles
    private array $roles = []; // Rôles de l'utilisateur

    #[ORM\Column] // Colonne mot de passe
    private ?string $password = null; // Mot de passe haché

    #[ORM\Column(length: 50, unique: true)] // Colonne pseudonyme unique
    #[Assert\NotBlank(message: 'Le pseudonyme est obligatoire.')] // Champ obligatoire
    #[Assert\Length(min: 3, max: 50)] // Longueur entre 3 et 50
    private ?string $pseudonyme = null; // Pseudonyme affiché

    /** @var Collection<int, Tutorial> */ // Type de la collection
    #[ORM\OneToMany(targetEntity: Tutorial::class, mappedBy: 'author', orphanRemoval: true)] // Tutoriels écrits
    private Collection $tutorials; // Liste des tutoriels

    /** @var Collection<int, Comment> */ // Type de la collection
    #[ORM\OneToMany(targetEntity: Comment::class, mappedBy: 'author', orphanRemoval: true)] // Commentaires écrits
    private Collection $comments; // Liste des commentaires

    public function __construct() // Constructeur
    { // Début
        $this->tutorials = new ArrayCollection(); // Initialise les tutoriels
        $this->comments = new ArrayCollection(); // Initialise les commentaires
    } // Fin

    public function getId(): ?int { return $this->id; } // Getter id

    public function getEmail(): ?string { return $this->email; } // Getter e-mail

    public function setEmail(string $email): static { $this->email = $email; return $this; } // Setter e-mail

    public function getUserIdentifier(): string { return (string) $this->email; } // Identifiant de connexion

    public function getRoles(): array // Retourne les rôles
    { // Début
        $roles = $this->roles; // Rôles stockés
        $roles[] = 'ROLE_USER'; // Garantit ROLE_USER
        return array_values(array_unique($roles)); // Supprime les doublons
    } // Fin

    /** @param list<string> $roles */ // Type du paramètre
    public function setRoles(array $roles): static { $this->roles = $roles; return $this; } // Setter rôles

    public function getPassword(): ?string { return $this->password; } // Getter mot de passe

    public function setPassword(string $password): static { $this->password = $password; return $this; } // Setter mot de passe

    public function eraseCredentials(): void {} // Rien de sensible à effacer

    public function getPseudonyme(): ?string { return $this->pseudonyme; } // Getter pseudonyme

    public function setPseudonyme(string $pseudonyme): static { $this->pseudonyme = $pseudonyme; return $this; } // Setter pseudonyme

    /** @return Collection<int, Tutorial> */ // Type de retour
    public function getTutorials(): Collection { return $this->tutorials; } // Getter tutoriels

    /** @return Collection<int, Comment> */ // Type de retour
    public function getComments(): Collection { return $this->comments; } // Getter commentaires

    public function __toString(): string { return (string) $this->pseudonyme; } // Affichage texte
} // Fin de la classe
