<?php // Ouverture du fichier PHP

namespace App\Form; // Espace de noms des formulaires

use App\Entity\Category; // Entité Category
use App\Entity\Tag; // Entité Tag
use App\Entity\Tutorial; // Entité liée
use Symfony\Bridge\Doctrine\Form\Type\EntityType; // Champ de sélection d'entité
use Symfony\Component\Form\AbstractType; // Classe de base des formulaires
use Symfony\Component\Form\Extension\Core\Type\TextareaType; // Zone de texte
use Symfony\Component\Form\Extension\Core\Type\TextType; // Champ texte
use Symfony\Component\Form\FormBuilderInterface; // Constructeur de formulaire
use Symfony\Component\OptionsResolver\OptionsResolver; // Résolveur d'options

class TutorialType extends AbstractType // Formulaire de création/édition de tutoriel
{ // Début de la classe
    public function buildForm(FormBuilderInterface $builder, array $options): void // Construit les champs
    { // Début
        $builder // Ajout des champs
            ->add('title', TextType::class, ['label' => 'Titre']) // Champ titre
            ->add('category', EntityType::class, ['class' => Category::class, 'choice_label' => 'name', 'label' => 'Catégorie', 'placeholder' => '— Choisir une catégorie —']) // Sélection de la catégorie
            ->add('tags', EntityType::class, ['class' => Tag::class, 'choice_label' => 'name', 'multiple' => true, 'expanded' => true, 'label' => 'Tags']) // Cases à cocher des tags
            ->add('content', TextareaType::class, ['label' => 'Contenu (HTML autorisé, 50 caractères minimum)', 'attr' => ['rows' => 12]]); // Zone de contenu
    } // Fin

    public function configureOptions(OptionsResolver $resolver): void { $resolver->setDefaults(['data_class' => Tutorial::class]); } // Lie le formulaire à Tutorial
} // Fin de la classe
