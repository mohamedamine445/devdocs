<?php // Ouverture du fichier PHP

namespace App\Security\Voter; // Espace de noms des voters

use App\Entity\Tutorial; // Entité protégée
use App\Entity\User; // Entité utilisateur
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface; // Jeton d'authentification
use Symfony\Component\Security\Core\Authorization\Voter\Vote; // Objet de vote (raisons)
use Symfony\Component\Security\Core\Authorization\Voter\Voter; // Classe de base des voters

/** @extends Voter<string, Tutorial> */ // Types génériques
final class TutorialVoter extends Voter // Contrôle d'accès fin aux tutoriels
{ // Début de la classe
    public const EDIT = 'TUTORIAL_EDIT'; // Permission de modification
    public const DELETE = 'TUTORIAL_DELETE'; // Permission de suppression

    protected function supports(string $attribute, mixed $subject): bool // Le voter est-il concerné ?
    { // Début
        return in_array($attribute, [self::EDIT, self::DELETE], true) && $subject instanceof Tutorial; // Seulement nos attributs sur un Tutorial
    } // Fin

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token, ?Vote $vote = null): bool // Décision
    { // Début
        $user = $token->getUser(); // Utilisateur connecté
        if (!$user instanceof User) { return false; } // Anonyme : refusé

        return $subject->getAuthor() === $user; // Autorisé seulement si l'utilisateur est l'auteur
    } // Fin
} // Fin de la classe
