<?php // Ouverture du fichier PHP

namespace App\Entity; // Espace de noms des entités

use App\Repository\TutorialRepository; // Repository associé
use Doctrine\Common\Collections\ArrayCollection; // Collection concrète
use Doctrine\Common\Collections\Collection; // Interface de collection
use Doctrine\DBAL\Types\Types; // Types Doctrine
use Doctrine\ORM\Mapping as ORM; // Attributs de mapping
use Symfony\Component\Validator\Constraints as Assert; // Contraintes de validation

#[ORM\Entity(repositoryClass: TutorialRepository::class)] // Déclare l'entité
class Tutorial // Tutoriel technique
{ // Début de la classe
    #[ORM\Id] // Clé primaire
    #[ORM\GeneratedValue] // Auto-incrément
    #[ORM\Column] // Colonne en base
    private ?int $id = null; // Identifiant

    #[ORM\Column(length: 255)] // Colonne titre
    #[Assert\NotBlank(message: 'Le titre est obligatoire.')] // Champ obligatoire
    #[Assert\Length(min: 5, max: 255, minMessage: 'Le titre doit faire au moins {{ limit }} caractères.')] // Longueur du titre
    private ?string $title = null; // Titre

    #[ORM\Column(length: 255, unique: true)] // Colonne slug unique
    private ?string $slug = null; // Slug pour l'URL (généré automatiquement)

    #[ORM\Column(type: Types::TEXT)] // Colonne texte long
    #[Assert\NotBlank(message: 'Le contenu est obligatoire.')] // Champ obligatoire
    #[Assert\Length(min: 50, minMessage: 'Le contenu doit faire au moins {{ limit }} caractères.')] // Au moins 50 caractères
    private ?string $content = null; // Contenu (HTML)

    #[ORM\Column] // Colonne date
    private ?\DateTimeImmutable $createdAt = null; // Date de création

    #[ORM\ManyToOne(inversedBy: 'tutorials')] // Plusieurs tutoriels → un auteur
    #[ORM\JoinColumn(nullable: false)] // Auteur obligatoire
    private ?User $author = null; // Auteur

    #[ORM\ManyToOne(inversedBy: 'tutorials')] // Plusieurs tutoriels → une catégorie
    #[ORM\JoinColumn(nullable: false)] // Catégorie obligatoire en base
    #[Assert\NotNull(message: 'Choisissez une catégorie.')] // Catégorie obligatoire dans le formulaire
    private ?Category $category = null; // Catégorie

    /** @var Collection<int, Tag> */ // Type de la collection
    #[ORM\ManyToMany(targetEntity: Tag::class, inversedBy: 'tutorials')] // Côté propriétaire du ManyToMany
    #[Assert\Count(min: 1, minMessage: 'Choisissez au moins un tag.')] // Au moins un tag
    private Collection $tags; // Tags

    /** @var Collection<int, Comment> */ // Type de la collection
    #[ORM\OneToMany(targetEntity: Comment::class, mappedBy: 'tutorial', orphanRemoval: true)] // Un tutoriel → plusieurs commentaires
    #[ORM\OrderBy(['createdAt' => 'DESC'])] // Du plus récent au plus ancien
    private Collection $comments; // Commentaires

    public function __construct() // Constructeur
    { // Début
        $this->tags = new ArrayCollection(); // Initialise les tags
        $this->comments = new ArrayCollection(); // Initialise les commentaires
        $this->createdAt = new \DateTimeImmutable(); // Date de création par défaut
    } // Fin

    public function getId(): ?int { return $this->id; } // Getter id

    public function getTitle(): ?string { return $this->title; } // Getter titre

    public function setTitle(string $title): static { $this->title = $title; return $this; } // Setter titre

    public function getSlug(): ?string { return $this->slug; } // Getter slug

    public function setSlug(string $slug): static { $this->slug = $slug; return $this; } // Setter slug

    public function getContent(): ?string { return $this->content; } // Getter contenu

    public function setContent(string $content): static { $this->content = $content; return $this; } // Setter contenu

    public function getCreatedAt(): ?\DateTimeImmutable { return $this->createdAt; } // Getter date

    public function setCreatedAt(\DateTimeImmutable $createdAt): static { $this->createdAt = $createdAt; return $this; } // Setter date

    public function getAuthor(): ?User { return $this->author; } // Getter auteur

    public function setAuthor(?User $author): static { $this->author = $author; return $this; } // Setter auteur

    public function getCategory(): ?Category { return $this->category; } // Getter catégorie

    public function setCategory(?Category $category): static { $this->category = $category; return $this; } // Setter catégorie

    /** @return Collection<int, Tag> */ // Type de retour
    public function getTags(): Collection { return $this->tags; } // Getter tags

    public function addTag(Tag $tag): static // Ajoute un tag
    { // Début
        if (!$this->tags->contains($tag)) { $this->tags->add($tag); } // Évite les doublons
        return $this; // Interface fluide
    } // Fin

    public function removeTag(Tag $tag): static { $this->tags->removeElement($tag); return $this; } // Retire un tag

    /** @return Collection<int, Comment> */ // Type de retour
    public function getComments(): Collection { return $this->comments; } // Getter commentaires

    public function addComment(Comment $comment): static // Ajoute un commentaire
    { // Début
        if (!$this->comments->contains($comment)) { $this->comments->add($comment); $comment->setTutorial($this); } // Lie les deux côtés
        return $this; // Interface fluide
    } // Fin
} // Fin de la classe
