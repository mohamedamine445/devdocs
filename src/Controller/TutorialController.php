<?php // Ouverture du fichier PHP

namespace App\Controller; // Espace de noms des contrôleurs

use App\Entity\Comment; // Entité Comment
use App\Entity\Tutorial; // Entité Tutorial
use App\Entity\User; // Entité User
use App\Form\CommentType; // Formulaire de commentaire
use App\Form\TutorialType; // Formulaire de tutoriel
use App\Security\Voter\TutorialVoter; // Voter des tutoriels
use App\Service\MailerService; // Service d'e-mails
use Doctrine\ORM\EntityManagerInterface; // Gestionnaire d'entités
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController; // Contrôleur de base
use Symfony\Component\HttpFoundation\Request; // Requête HTTP
use Symfony\Component\HttpFoundation\Response; // Réponse HTTP
use Symfony\Component\Routing\Attribute\Route; // Attribut de route
use Symfony\Component\Security\Http\Attribute\IsGranted; // Contrôle d'accès par attribut
use Symfony\Component\String\Slugger\SluggerInterface; // Génération de slug

#[Route('/tutoriel')] // Préfixe des routes
class TutorialController extends AbstractController // Gestion des tutoriels
{ // Début de la classe
    #[Route('/nouveau', name: 'app_tutorial_new', methods: ['GET', 'POST'])] // Création
    #[IsGranted('ROLE_USER')] // Réservé aux membres connectés
    public function new(Request $request, EntityManagerInterface $em, SluggerInterface $slugger, MailerService $mailer): Response // Action création
    { // Début
        $tutorial = new Tutorial(); // Nouveau tutoriel
        $form = $this->createForm(TutorialType::class, $tutorial); // Formulaire
        $form->handleRequest($request); // Lit la requête

        if ($form->isSubmitted() && $form->isValid()) { // Formulaire valide
            /** @var User $user */ // Type de l'utilisateur
            $user = $this->getUser(); // Utilisateur connecté
            $tutorial->setAuthor($user); // L'auteur est l'utilisateur connecté
            $tutorial->setSlug(strtolower($slugger->slug((string) $tutorial->getTitle())).'-'.substr(uniqid(), -5)); // Slug unique
            $em->persist($tutorial); // Prépare l'insertion
            $em->flush(); // Enregistre en base
            $mailer->sendNewTutorialToAdmin($tutorial); // Notifie l'administrateur
            $this->addFlash('success', 'Tutoriel publié avec succès !'); // Message de confirmation
            return $this->redirectToRoute('app_tutorial_show', ['slug' => $tutorial->getSlug()]); // Redirige vers le détail
        } // Fin du if

        return $this->render('tutorial/form.html.twig', ['form' => $form, 'title' => 'Rédiger un tutoriel']); // Affiche le formulaire
    } // Fin

    #[Route('/{slug}', name: 'app_tutorial_show', methods: ['GET', 'POST'])] // Détail + commentaires
    public function show(Tutorial $tutorial, Request $request, EntityManagerInterface $em): Response // Action détail
    { // Début
        $comment = new Comment(); // Nouveau commentaire
        $form = $this->createForm(CommentType::class, $comment); // Formulaire de commentaire
        $form->handleRequest($request); // Lit la requête

        if ($form->isSubmitted()) { // Formulaire envoyé
            $this->denyAccessUnlessGranted('ROLE_USER'); // Seuls les membres peuvent commenter
            if ($form->isValid()) { // Données valides
                /** @var User $user */ // Type de l'utilisateur
                $user = $this->getUser(); // Utilisateur connecté
                $comment->setAuthor($user); // Auteur du commentaire
                $tutorial->addComment($comment); // Lie au tutoriel
                $em->persist($comment); // Prépare l'insertion
                $em->flush(); // Enregistre en base
                $this->addFlash('success', 'Commentaire ajouté.'); // Message de confirmation
                return $this->redirectToRoute('app_tutorial_show', ['slug' => $tutorial->getSlug(), '_fragment' => 'comments']); // Recharge la page
            } // Fin du if
        } // Fin du if

        return $this->render('tutorial/show.html.twig', ['tutorial' => $tutorial, 'commentForm' => $form]); // Affiche le détail
    } // Fin

    #[Route('/{slug}/modifier', name: 'app_tutorial_edit', methods: ['GET', 'POST'])] // Modification
    #[IsGranted(TutorialVoter::EDIT, subject: 'tutorial')] // Le Voter vérifie que l'utilisateur est l'auteur
    public function edit(Tutorial $tutorial, Request $request, EntityManagerInterface $em): Response // Action modification
    { // Début
        $form = $this->createForm(TutorialType::class, $tutorial); // Formulaire pré-rempli
        $form->handleRequest($request); // Lit la requête

        if ($form->isSubmitted() && $form->isValid()) { // Formulaire valide
            $em->flush(); // Enregistre les modifications
            $this->addFlash('success', 'Tutoriel mis à jour.'); // Message de confirmation
            return $this->redirectToRoute('app_tutorial_show', ['slug' => $tutorial->getSlug()]); // Redirige vers le détail
        } // Fin du if

        return $this->render('tutorial/form.html.twig', ['form' => $form, 'title' => 'Modifier le tutoriel']); // Affiche le formulaire
    } // Fin

    #[Route('/{slug}/supprimer', name: 'app_tutorial_delete', methods: ['POST'])] // Suppression
    #[IsGranted(TutorialVoter::DELETE, subject: 'tutorial')] // Le Voter vérifie que l'utilisateur est l'auteur
    public function delete(Tutorial $tutorial, Request $request, EntityManagerInterface $em): Response // Action suppression
    { // Début
        if ($this->isCsrfTokenValid('delete'.$tutorial->getId(), $request->getPayload()->getString('_token'))) { // Vérifie le jeton CSRF
            $em->remove($tutorial); // Supprime le tutoriel (et ses commentaires)
            $em->flush(); // Applique en base
            $this->addFlash('success', 'Tutoriel supprimé.'); // Message de confirmation
        } // Fin du if

        return $this->redirectToRoute('app_home'); // Retour à l'accueil
    } // Fin
} // Fin de la classe
