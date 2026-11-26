<?php // Ouverture du fichier PHP

namespace App\DataFixtures; // Espace de noms des fixtures

use App\Entity\Category; // Entité Category
use App\Entity\Comment; // Entité Comment
use App\Entity\Tag; // Entité Tag
use App\Entity\Tutorial; // Entité Tutorial
use App\Entity\User; // Entité User
use Doctrine\Bundle\FixturesBundle\Fixture; // Classe de base des fixtures
use Doctrine\Persistence\ObjectManager; // Gestionnaire d'entités
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface; // Service de hachage
use Symfony\Component\String\Slugger\SluggerInterface; // Service de génération de slug

class AppFixtures extends Fixture // Jeu de données de démonstration
{ // Début de la classe
    public function __construct( // Injection des dépendances
        private UserPasswordHasherInterface $hasher, // Pour hacher les mots de passe
        private SluggerInterface $slugger, // Pour générer les slugs
    ) {} // Fin du constructeur

    public function load(ObjectManager $manager): void // Point d'entrée des fixtures
    { // Début
        $users = []; // Tableau des utilisateurs créés
        foreach ([['alice@devdocs.local', 'AliceDev'], ['karim@devdocs.local', 'KarimOps'], ['sara@devdocs.local', 'SaraFront'], ['yanis@devdocs.local', 'YanisSec']] as [$email, $pseudo]) { // 4 utilisateurs
            $user = (new User())->setEmail($email)->setPseudonyme($pseudo); // Crée l'utilisateur
            $user->setPassword($this->hasher->hashPassword($user, 'password')); // Mot de passe haché « password »
            $manager->persist($user); // Prépare l'insertion
            $users[] = $user; // Mémorise l'utilisateur
        } // Fin de la boucle

        $categories = []; // Tableau des catégories
        foreach ([ // Liste des 5 catégories
            'PHP' => 'Le langage serveur qui propulse Symfony, Laravel et une grande partie du web.', // Catégorie PHP
            'DevOps' => 'Conteneurs, CI/CD, déploiement et supervision des applications.', // Catégorie DevOps
            'Frontend' => 'HTML, CSS, JavaScript et frameworks pour construire des interfaces.', // Catégorie Frontend
            'Base de données' => 'Modélisation, SQL, ORM et optimisation des requêtes.', // Catégorie BDD
            'Sécurité' => 'Bonnes pratiques pour protéger vos applications et vos utilisateurs.', // Catégorie Sécurité
        ] as $name => $description) { // Parcourt les catégories
            $category = (new Category())->setName($name)->setDescription($description); // Crée la catégorie
            $manager->persist($category); // Prépare l'insertion
            $categories[$name] = $category; // Mémorise par nom
        } // Fin de la boucle

        $tags = []; // Tableau des tags
        foreach (['Débutant', 'Intermédiaire', 'Avancé', 'Performance', 'Sécurité', 'Symfony', 'Docker', 'JavaScript', 'SQL', 'Bonnes pratiques'] as $name) { // 10 tags
            $tag = (new Tag())->setName($name); // Crée le tag
            $manager->persist($tag); // Prépare l'insertion
            $tags[$name] = $tag; // Mémorise par nom
        } // Fin de la boucle

        $tutorials = [ // 15 tutoriels réalistes : [titre, catégorie, tags, sujet]
            ['Créer son premier projet Symfony 7.4', 'PHP', ['Débutant', 'Symfony'], 'installer la CLI Symfony, créer un projet webapp et lancer le serveur local'], // Tuto 1
            ['Maîtriser les relations Doctrine', 'Base de données', ['Intermédiaire', 'Symfony', 'SQL'], 'déclarer des relations ManyToOne, OneToMany et ManyToMany avec les attributs PHP'], // Tuto 2
            ['Sécuriser une application avec les Voters', 'Sécurité', ['Avancé', 'Symfony', 'Sécurité'], 'écrire un Voter personnalisé pour contrôler finement les droits sur une ressource'], // Tuto 3
            ['Dockeriser une application PHP', 'DevOps', ['Intermédiaire', 'Docker'], 'écrire un Dockerfile multi-étapes et un fichier compose avec PHP-FPM, Nginx et MySQL'], // Tuto 4
            ['Les bases de Flexbox et Grid', 'Frontend', ['Débutant', 'Bonnes pratiques'], 'construire des mises en page responsives avec Flexbox et CSS Grid'], // Tuto 5
            ['Optimiser ses requêtes SQL', 'Base de données', ['Avancé', 'SQL', 'Performance'], 'analyser un plan d\'exécution avec EXPLAIN et choisir les bons index'], // Tuto 6
            ['Comprendre les promesses en JavaScript', 'Frontend', ['Intermédiaire', 'JavaScript'], 'enchaîner des appels asynchrones avec Promise, async et await'], // Tuto 7
            ['Mettre en place une CI avec GitHub Actions', 'DevOps', ['Intermédiaire', 'Bonnes pratiques'], 'lancer automatiquement les tests et l\'analyse statique à chaque push'], // Tuto 8
            ['Hacher correctement les mots de passe', 'Sécurité', ['Débutant', 'Sécurité'], 'utiliser password_hash, Argon2 et le PasswordHasher de Symfony'], // Tuto 9
            ['Les formulaires Symfony de A à Z', 'PHP', ['Débutant', 'Symfony'], 'créer un FormType, le valider avec les contraintes Assert et l\'afficher avec Twig'], // Tuto 10
            ['Mettre en cache avec Redis', 'DevOps', ['Avancé', 'Performance'], 'utiliser Redis comme cache applicatif et stockage de sessions'], // Tuto 11
            ['Se protéger des injections SQL et XSS', 'Sécurité', ['Intermédiaire', 'Sécurité', 'SQL'], 'utiliser les requêtes préparées et l\'échappement automatique de Twig'], // Tuto 12
            ['Envoyer des e-mails avec Symfony Mailer', 'PHP', ['Intermédiaire', 'Symfony'], 'configurer le Mailer, créer des TemplatedEmail et tester avec Mailpit'], // Tuto 13
            ['Débuter avec les Web Components', 'Frontend', ['Avancé', 'JavaScript'], 'créer des éléments HTML personnalisés réutilisables avec le Shadow DOM'], // Tuto 14
            ['Concevoir un bon schéma relationnel', 'Base de données', ['Débutant', 'SQL', 'Bonnes pratiques'], 'normaliser ses tables et choisir les bonnes clés primaires et étrangères'], // Tuto 15
        ]; // Fin de la liste

        $created = []; // Tutoriels créés
        foreach ($tutorials as $i => [$title, $cat, $tagNames, $topic]) { // Parcourt les tutoriels
            $tutorial = new Tutorial(); // Nouveau tutoriel
            $tutorial->setTitle($title); // Titre
            $tutorial->setSlug(strtolower($this->slugger->slug($title))); // Slug à partir du titre
            $tutorial->setContent($this->buildContent($title, $topic)); // Contenu HTML réaliste
            $tutorial->setCreatedAt(new \DateTimeImmutable(sprintf('-%d days -%d hours', 30 - 2 * $i, $i))); // Dates étalées dans le temps
            $tutorial->setAuthor($users[$i % count($users)]); // Auteur en rotation
            $tutorial->setCategory($categories[$cat]); // Catégorie
            foreach ($tagNames as $tagName) { $tutorial->addTag($tags[$tagName]); } // Ajoute les tags
            $manager->persist($tutorial); // Prépare l'insertion
            $created[] = $tutorial; // Mémorise le tutoriel
        } // Fin de la boucle

        $messages = [ // Commentaires réalistes
            'Merci pour ce tutoriel, tout est très clair !', // Commentaire 1
            'J\'ai suivi les étapes et ça fonctionne du premier coup.', // Commentaire 2
            'Petite remarque : il manque la commande pour vider le cache.', // Commentaire 3
            'Super explication, j\'aurais aimé un exemple de plus en fin d\'article.', // Commentaire 4
            'Est-ce que cette méthode marche aussi avec la version précédente ?', // Commentaire 5
            'Exactement ce que je cherchais pour mon projet de fin d\'études.', // Commentaire 6
            'Attention, sur Windows il faut adapter les chemins.', // Commentaire 7
            'Bien vu pour les bonnes pratiques, c\'est souvent oublié.', // Commentaire 8
            'Je partage avec mon équipe, merci !', // Commentaire 9
            'Vivement la suite sur les sujets avancés.', // Commentaire 10
        ]; // Fin de la liste
        for ($i = 0; $i < 32; ++$i) { // 32 commentaires
            $tutorial = $created[$i % count($created)]; // Tutoriel cible en rotation
            $comment = (new Comment())->setContent($messages[$i % count($messages)]); // Contenu du commentaire
            $comment->setAuthor($users[($i + 1) % count($users)]); // Auteur différent en rotation
            $comment->setCreatedAt($tutorial->getCreatedAt()->modify(sprintf('+%d hours', 3 + $i))); // Après la publication du tutoriel
            $tutorial->addComment($comment); // Lie au tutoriel
            $manager->persist($comment); // Prépare l'insertion
        } // Fin de la boucle

        $manager->flush(); // Écrit tout en base
    } // Fin de load()

    private function buildContent(string $title, string $topic): string // Génère un contenu HTML
    { // Début
        return "<p>Dans ce tutoriel « {$title} », nous allons apprendre à {$topic}. C'est une compétence indispensable pour tout développeur web moderne.</p>" // Introduction
            . "<h2>Prérequis</h2><p>Une installation récente de PHP 8.2+, Composer et un éditeur de code. Des connaissances de base en programmation suffisent.</p>" // Prérequis
            . "<h2>Mise en pratique</h2><p>Nous procédons pas à pas : d'abord la configuration, puis l'écriture du code, et enfin les tests pour vérifier que tout fonctionne.</p>" // Pratique
            . "<h2>Conclusion</h2><p>Vous savez maintenant {$topic}. N'hésitez pas à laisser un commentaire si vous avez des questions !</p>"; // Conclusion
    } // Fin
} // Fin de la classe
