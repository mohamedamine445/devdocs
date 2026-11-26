<?php // Ouverture du fichier PHP

namespace App\Controller; // Espace de noms des contrôleurs

use App\Entity\Category; // Entité Category
use App\Entity\Tag; // Entité Tag
use App\Repository\CategoryRepository; // Repository des catégories
use App\Repository\TagRepository; // Repository des tags
use App\Repository\TutorialRepository; // Repository des tutoriels
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController; // Contrôleur de base
use Symfony\Component\HttpFoundation\Response; // Réponse HTTP
use Symfony\Component\Routing\Attribute\Route; // Attribut de route

class HomeController extends AbstractController // Navigation publique
{ // Début de la classe
    #[Route('/', name: 'app_home')] // Page d'accueil
    public function index(TutorialRepository $tutorials, CategoryRepository $categories, TagRepository $tags): Response // Action accueil
    { // Début
        return $this->render('home/index.html.twig', [ // Rendu de la vue
            'tutorials' => $tutorials->findLatest(6), // 6 derniers tutoriels
            'categories' => $categories->findBy([], ['name' => 'ASC']), // Catégories pour le filtre
            'tags' => $tags->findBy([], ['name' => 'ASC']), // Tags pour le filtre
        ]); // Fin du rendu
    } // Fin

    #[Route('/tutoriels', name: 'app_tutorial_index')] // Liste complète
    public function all(TutorialRepository $tutorials): Response // Action liste
    { // Début
        return $this->render('tutorial/list.html.twig', ['tutorials' => $tutorials->findAllOrdered(), 'heading' => 'Tous les tutoriels', 'subheading' => null]); // Tous les tutoriels
    } // Fin

    #[Route('/categorie/{id}', name: 'app_category_show', requirements: ['id' => '\d+'])] // Filtre par catégorie
    public function category(Category $category, TutorialRepository $tutorials): Response // Action catégorie
    { // Début
        return $this->render('tutorial/list.html.twig', ['tutorials' => $tutorials->findByCategory($category), 'heading' => 'Catégorie : '.$category->getName(), 'subheading' => $category->getDescription()]); // Tutoriels de la catégorie
    } // Fin

    #[Route('/tag/{id}', name: 'app_tag_show', requirements: ['id' => '\d+'])] // Filtre par tag
    public function tag(Tag $tag, TutorialRepository $tutorials): Response // Action tag
    { // Début
        return $this->render('tutorial/list.html.twig', ['tutorials' => $tutorials->findByTag($tag), 'heading' => 'Tag : #'.$tag->getName(), 'subheading' => null]); // Tutoriels portant le tag
    } // Fin
} // Fin de la classe
