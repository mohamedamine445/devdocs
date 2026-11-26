<?php // Ouverture du fichier PHP

namespace App\Repository; // Espace de noms des repositories

use App\Entity\User; // Entité gérée
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository; // Repository de base
use Doctrine\Persistence\ManagerRegistry; // Registre Doctrine

/** @extends ServiceEntityRepository<User> */ // Type générique
class UserRepository extends ServiceEntityRepository // Repository de l'entité User
{ // Début de la classe
    public function __construct(ManagerRegistry $registry) { parent::__construct($registry, User::class); } // Lie le repository à l'entité
} // Fin de la classe
