<?php // Ouverture du fichier PHP

namespace App\Repository; // Espace de noms des repositories

use App\Entity\Category; // Entité gérée
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository; // Repository de base
use Doctrine\Persistence\ManagerRegistry; // Registre Doctrine

/** @extends ServiceEntityRepository<Category> */ // Type générique
class CategoryRepository extends ServiceEntityRepository // Repository de l'entité Category
{ // Début de la classe
    public function __construct(ManagerRegistry $registry) { parent::__construct($registry, Category::class); } // Lie le repository à l'entité
} // Fin de la classe
