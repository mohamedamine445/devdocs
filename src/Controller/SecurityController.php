<?php // Ouverture du fichier PHP

namespace App\Controller; // Espace de noms des contrôleurs

use App\Entity\User; // Entité User
use App\Form\RegistrationFormType; // Formulaire d'inscription
use App\Service\MailerService; // Service d'e-mails
use Doctrine\ORM\EntityManagerInterface; // Gestionnaire d'entités
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController; // Contrôleur de base
use Symfony\Component\HttpFoundation\Request; // Requête HTTP
use Symfony\Component\HttpFoundation\Response; // Réponse HTTP
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface; // Service de hachage
use Symfony\Component\Routing\Attribute\Route; // Attribut de route
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils; // Erreurs de connexion
use Symfony\Component\Security\Http\Attribute\IsGranted; // Contrôle d'accès par attribut

class SecurityController extends AbstractController // Inscription, connexion, profil
{ // Début de la classe
    #[Route('/inscription', name: 'app_register')] // Page d'inscription
    public function register(Request $request, UserPasswordHasherInterface $hasher, EntityManagerInterface $em, MailerService $mailer): Response // Action inscription
    { // Début
        if ($this->getUser()) { return $this->redirectToRoute('app_home'); } // Déjà connecté
        $user = new User(); // Nouvel utilisateur
        $form = $this->createForm(RegistrationFormType::class, $user); // Formulaire
        $form->handleRequest($request); // Lit la requête

        if ($form->isSubmitted() && $form->isValid()) { // Formulaire valide
            $user->setPassword($hasher->hashPassword($user, $form->get('plainPassword')->getData())); // Hache le mot de passe
            $em->persist($user); // Prépare l'insertion
            $em->flush(); // Enregistre en base
            $mailer->sendWelcome($user); // E-mail de bienvenue
            $this->addFlash('success', 'Compte créé ! Un e-mail de bienvenue vous a été envoyé. Vous pouvez vous connecter.'); // Confirmation
            return $this->redirectToRoute('app_login'); // Redirige vers la connexion
        } // Fin du if

        return $this->render('security/register.html.twig', ['form' => $form]); // Affiche le formulaire
    } // Fin

    #[Route('/connexion', name: 'app_login')] // Page de connexion
    public function login(AuthenticationUtils $authUtils): Response // Action connexion
    { // Début
        if ($this->getUser()) { return $this->redirectToRoute('app_home'); } // Déjà connecté
        return $this->render('security/login.html.twig', [ // Rendu de la vue
            'last_username' => $authUtils->getLastUsername(), // Dernier e-mail saisi
            'error' => $authUtils->getLastAuthenticationError(), // Erreur éventuelle
        ]); // Fin du rendu
    } // Fin

    #[Route('/deconnexion', name: 'app_logout')] // Déconnexion
    public function logout(): void // Action interceptée par le pare-feu
    { // Début
        throw new \LogicException('Intercepté par la clé logout du pare-feu.'); // Jamais exécuté
    } // Fin

    #[Route('/profil', name: 'app_profile')] // Profil du membre
    #[IsGranted('ROLE_USER')] // Réservé aux membres connectés
    public function profile(): Response // Action profil
    { // Début
        return $this->render('security/profile.html.twig'); // Affiche le profil (app.user dans la vue)
    } // Fin
} // Fin de la classe
