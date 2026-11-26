<?php // Ouverture du fichier PHP

namespace App\Repository; // Espace de noms des repositories

use App\Entity\Category; // Entité Category
use App\Entity\Tag; // Entité Tag
use App\Entity\Tutorial; // Entité gérée
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository; // Repository de base
use Doctrine\ORM\QueryBuilder; // Constructeur de requêtes
use Doctrine\Persistence\ManagerRegistry; // Registre Doctrine

/** @extends ServiceEntityRepository<Tutorial> */ // Type générique
class TutorialRepository extends ServiceEntityRepository // Repository des tutoriels
{ // Début de la classe
    public function __construct(ManagerRegistry $registry) { parent::__construct($registry, Tutorial::class); } // Lie le repository à l'entité

    private function baseQuery(): QueryBuilder // Requête commune avec jointures (évite le N+1)
    { // Début
        return $this->createQueryBuilder('t') // Alias t pour Tutorial
            ->addSelect('a', 'c', 'tg') // Charge auteur, catégorie et tags
            ->join('t.author', 'a') // Jointure auteur
            ->join('t.category', 'c') // Jointure catégorie
            ->leftJoin('t.tags', 'tg') // Jointure tags
            ->orderBy('t.createdAt', 'DESC'); // Plus récents d'abord
    } // Fin

    /** @return Tutorial[] */ // Type de retour
    public function findLatest(int $limit = 6): array // Derniers tutoriels publiés
    { // Début
        $ids = $this->createQueryBuilder('t')->select('t.id')->orderBy('t.createdAt', 'DESC')->setMaxResults($limit)->getQuery()->getSingleColumnResult(); // IDs des N plus récents
        return $this->baseQuery()->where('t.id IN (:ids)')->setParameter('ids', $ids)->getQuery()->getResult(); // Tutoriels complets
    } // Fin

    /** @return Tutorial[] */ // Type de retour
    public function findAllOrdered(): array { return $this->baseQuery()->getQuery()->getResult(); } // Tous les tutoriels

    /** @return Tutorial[] */ // Type de retour
    public function findByCategory(Category $category): array // Tutoriels d'une catégorie
    { // Début
        return $this->baseQuery()->where('t.category = :cat')->setParameter('cat', $category)->getQuery()->getResult(); // Filtre catégorie
    } // Fin

    /** @return Tutorial[] */ // Type de retour
    public function findByTag(Tag $tag): array // Tutoriels portant un tag
    { // Début
        $ids = $this->createQueryBuilder('t')->select('t.id')->join('t.tags', 'f')->where('f = :tag')->setParameter('tag', $tag)->getQuery()->getSingleColumnResult(); // IDs filtrés
        return $this->baseQuery()->where('t.id IN (:ids)')->setParameter('ids', $ids ?: [0])->getQuery()->getResult(); // Tutoriels avec tous leurs tags
    } // Fin
} // Fin de la classe
