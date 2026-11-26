<?php // Ouverture du fichier PHP

namespace App\Form; // Espace de noms des formulaires

use App\Entity\Comment; // Entité liée
use Symfony\Component\Form\AbstractType; // Classe de base des formulaires
use Symfony\Component\Form\Extension\Core\Type\TextareaType; // Zone de texte
use Symfony\Component\Form\FormBuilderInterface; // Constructeur de formulaire
use Symfony\Component\OptionsResolver\OptionsResolver; // Résolveur d'options

class CommentType extends AbstractType // Formulaire d'ajout de commentaire
{ // Début de la classe
    public function buildForm(FormBuilderInterface $builder, array $options): void // Construit les champs
    { // Début
        $builder->add('content', TextareaType::class, ['label' => 'Votre commentaire', 'attr' => ['rows' => 4]]); // Champ commentaire
    } // Fin

    public function configureOptions(OptionsResolver $resolver): void { $resolver->setDefaults(['data_class' => Comment::class]); } // Lie le formulaire à Comment
} // Fin de la classe
