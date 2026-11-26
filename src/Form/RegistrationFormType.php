<?php // Ouverture du fichier PHP

namespace App\Form; // Espace de noms des formulaires

use App\Entity\User; // Entité liée
use Symfony\Component\Form\AbstractType; // Classe de base des formulaires
use Symfony\Component\Form\Extension\Core\Type\EmailType; // Champ e-mail
use Symfony\Component\Form\Extension\Core\Type\PasswordType; // Champ mot de passe
use Symfony\Component\Form\Extension\Core\Type\RepeatedType; // Champ répété (confirmation)
use Symfony\Component\Form\Extension\Core\Type\TextType; // Champ texte
use Symfony\Component\Form\FormBuilderInterface; // Constructeur de formulaire
use Symfony\Component\OptionsResolver\OptionsResolver; // Résolveur d'options
use Symfony\Component\Validator\Constraints\Length; // Contrainte de longueur
use Symfony\Component\Validator\Constraints\NotBlank; // Contrainte non vide

class RegistrationFormType extends AbstractType // Formulaire d'inscription
{ // Début de la classe
    public function buildForm(FormBuilderInterface $builder, array $options): void // Construit les champs
    { // Début
        $builder // Ajout des champs
            ->add('pseudonyme', TextType::class, ['label' => 'Pseudonyme']) // Champ pseudonyme
            ->add('email', EmailType::class, ['label' => 'Adresse e-mail']) // Champ e-mail
            ->add('plainPassword', RepeatedType::class, [ // Mot de passe + confirmation
                'type' => PasswordType::class, // Champs de type mot de passe
                'mapped' => false, // Non lié à l'entité (haché dans le contrôleur)
                'first_options' => ['label' => 'Mot de passe'], // Premier champ
                'second_options' => ['label' => 'Confirmer le mot de passe'], // Second champ
                'invalid_message' => 'Les deux mots de passe doivent être identiques.', // Erreur si différents
                'constraints' => [ // Contraintes de validation
                    new NotBlank(message: 'Le mot de passe est obligatoire.'), // Obligatoire
                    new Length(min: 6, max: 4096, minMessage: 'Au moins {{ limit }} caractères.'), // Longueur minimale
                ], // Fin des contraintes
            ]); // Fin du champ
    } // Fin

    public function configureOptions(OptionsResolver $resolver): void { $resolver->setDefaults(['data_class' => User::class]); } // Lie le formulaire à User
} // Fin de la classe
