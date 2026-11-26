<?php // Ouverture du fichier PHP

namespace App\Entity; // Espace de noms des entités

use App\Repository\CommentRepository; // Repository associé
use Doctrine\DBAL\Types\Types; // Types Doctrine
use Doctrine\ORM\Mapping as ORM; // Attributs de mapping
use Symfony\Component\Validator\Constraints as Assert; // Contraintes de validation

#[ORM\Entity(repositoryClass: CommentRepository::class)] // Déclare l'entité
class Comment // Commentaire sur un tutoriel
{ // Début de la classe
    #[ORM\Id] // Clé primaire
    #[ORM\GeneratedValue] // Auto-incrément
    #[ORM\Column] // Colonne en base
    private ?int $id = null; // Identifiant

    #[ORM\Column(type: Types::TEXT)] // Colonne texte
    #[Assert\NotBlank(message: 'Le commentaire ne peut pas être vide.')] // Champ obligatoire
    #[Assert\Length(min: 3, max: 2000)] // Longueur raisonnable
    private ?string $content = null; // Contenu du commentaire

    #[ORM\Column] // Colonne date
    private ?\DateTimeImmutable $createdAt = null; // Date de publication

    #[ORM\ManyToOne(inversedBy: 'comments')] // Plusieurs commentaires → un auteur
    #[ORM\JoinColumn(nullable: false)] // Auteur obligatoire
    private ?User $author = null; // Auteur du commentaire

    #[ORM\ManyToOne(inversedBy: 'comments')] // Plusieurs commentaires → un tutoriel
    #[ORM\JoinColumn(nullable: false)] // Tutoriel obligatoire
    private ?Tutorial $tutorial = null; // Tutoriel commenté

    public function __construct() { $this->createdAt = new \DateTimeImmutable(); } // Date par défaut

    public function getId(): ?int { return $this->id; } // Getter id

    public function getContent(): ?string { return $this->content; } // Getter contenu

    public function setContent(string $content): static { $this->content = $content; return $this; } // Setter contenu

    public function getCreatedAt(): ?\DateTimeImmutable { return $this->createdAt; } // Getter date

    public function setCreatedAt(\DateTimeImmutable $createdAt): static { $this->createdAt = $createdAt; return $this; } // Setter date

    public function getAuthor(): ?User { return $this->author; } // Getter auteur

    public function setAuthor(?User $author): static { $this->author = $author; return $this; } // Setter auteur

    public function getTutorial(): ?Tutorial { return $this->tutorial; } // Getter tutoriel

    public function setTutorial(?Tutorial $tutorial): static { $this->tutorial = $tutorial; return $this; } // Setter tutoriel
} // Fin de la classe
