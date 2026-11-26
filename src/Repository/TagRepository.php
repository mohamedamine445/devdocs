<?php // Ouverture du fichier PHP

namespace App\Repository; // Espace de noms des repositories

use App\Entity\Tag; // Entité gérée
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository; // Repository de base
use Doctrine\Persistence\ManagerRegistry; // Registre Doctrine

/** @extends ServiceEntityRepository<Tag> */ // Type générique
class TagRepository extends ServiceEntityRepository // Repository de l'entité Tag
{ // Début de la classe
    public function __construct(ManagerRegistry $registry) { parent::__construct($registry, Tag::class); } // Lie le repository à l'entité
} // Fin de la classe
