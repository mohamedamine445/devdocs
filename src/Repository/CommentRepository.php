<?php // Ouverture du fichier PHP

namespace App\Repository; // Espace de noms des repositories

use App\Entity\Comment; // Entité gérée
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository; // Repository de base
use Doctrine\Persistence\ManagerRegistry; // Registre Doctrine

/** @extends ServiceEntityRepository<Comment> */ // Type générique
class CommentRepository extends ServiceEntityRepository // Repository de l'entité Comment
{ // Début de la classe
    public function __construct(ManagerRegistry $registry) { parent::__construct($registry, Comment::class); } // Lie le repository à l'entité
} // Fin de la classe
