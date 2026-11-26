<?php // Ouverture du fichier PHP

namespace App\Service; // Espace de noms des services

use App\Entity\Tutorial; // Entité Tutorial
use App\Entity\User; // Entité User
use Symfony\Bridge\Twig\Mime\TemplatedEmail; // E-mail rendu avec Twig
use Symfony\Component\DependencyInjection\Attribute\Autowire; // Injection de paramètres
use Symfony\Component\Mailer\MailerInterface; // Service d'envoi
use Symfony\Component\Mime\Address; // Adresse e-mail avec nom

class MailerService // Centralise l'envoi des e-mails
{ // Début de la classe
    public function __construct( // Injection des dépendances
        private MailerInterface $mailer, // Mailer Symfony
        #[Autowire(env: 'ADMIN_EMAIL')] private string $adminEmail, // Adresse de l'administrateur
    ) {} // Fin du constructeur

    public function sendWelcome(User $user): void // E-mail de bienvenue
    { // Début
        $email = (new TemplatedEmail()) // Nouvel e-mail
            ->from(new Address('no-reply@devdocs.local', 'DevDocs')) // Expéditeur
            ->to(new Address((string) $user->getEmail(), (string) $user->getPseudonyme())) // Destinataire : le nouvel inscrit
            ->subject('Bienvenue sur DevDocs !') // Sujet
            ->htmlTemplate('emails/welcome.html.twig') // Gabarit HTML
            ->context(['user' => $user]); // Variables du gabarit
        $this->mailer->send($email); // Envoi
    } // Fin

    public function sendNewTutorialToAdmin(Tutorial $tutorial): void // Notification d'administration
    { // Début
        $email = (new TemplatedEmail()) // Nouvel e-mail
            ->from(new Address('no-reply@devdocs.local', 'DevDocs')) // Expéditeur
            ->to($this->adminEmail) // Destinataire : l'administrateur
            ->subject('Nouveau tutoriel publié : '.$tutorial->getTitle()) // Sujet
            ->htmlTemplate('emails/new_tutorial.html.twig') // Gabarit HTML
            ->context(['tutorial' => $tutorial]); // Variables du gabarit
        $this->mailer->send($email); // Envoi
    } // Fin
} // Fin de la classe
