<?php // Ouverture du fichier PHP

declare(strict_types=1); // Typage strict

namespace DoctrineMigrations; // Espace de noms des migrations

use Doctrine\DBAL\Schema\Schema; // Schéma Doctrine
use Doctrine\Migrations\AbstractMigration; // Classe de base des migrations

final class Version20261126100000 extends AbstractMigration // Migration initiale DevDocs
{ // Début de la classe
    public function getDescription(): string { return "Création des tables user, tutorial, category, tag, tutorial_tag et comment"; } // Description

    public function up(Schema $schema): void // Application de la migration
    { // Début
        $this->addSql('CREATE TABLE comment (id INT AUTO_INCREMENT NOT NULL, content LONGTEXT NOT NULL, created_at DATETIME NOT NULL, author_id INT NOT NULL, tutorial_id INT NOT NULL, INDEX IDX_9474526CF675F31B (author_id), INDEX IDX_9474526C89366B7B (tutorial_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4'); // Crée la table comment
        $this->addSql('CREATE TABLE `user` (id INT AUTO_INCREMENT NOT NULL, email VARCHAR(180) NOT NULL, roles JSON NOT NULL, password VARCHAR(255) NOT NULL, pseudonyme VARCHAR(50) NOT NULL, UNIQUE INDEX UNIQ_8D93D649E7927C74 (email), UNIQUE INDEX UNIQ_8D93D6491FE3BDAF (pseudonyme), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4'); // Crée la table `user`
        $this->addSql('CREATE TABLE tutorial (id INT AUTO_INCREMENT NOT NULL, title VARCHAR(255) NOT NULL, slug VARCHAR(255) NOT NULL, content LONGTEXT NOT NULL, created_at DATETIME NOT NULL, author_id INT NOT NULL, category_id INT NOT NULL, UNIQUE INDEX UNIQ_C66BFFE9989D9B62 (slug), INDEX IDX_C66BFFE9F675F31B (author_id), INDEX IDX_C66BFFE912469DE2 (category_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4'); // Crée la table tutorial
        $this->addSql('CREATE TABLE tutorial_tag (tutorial_id INT NOT NULL, tag_id INT NOT NULL, INDEX IDX_AF0341CF89366B7B (tutorial_id), INDEX IDX_AF0341CFBAD26311 (tag_id), PRIMARY KEY (tutorial_id, tag_id)) DEFAULT CHARACTER SET utf8mb4'); // Crée la table tutorial_tag
        $this->addSql('CREATE TABLE category (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(100) NOT NULL, description LONGTEXT NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4'); // Crée la table category
        $this->addSql('CREATE TABLE tag (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(50) NOT NULL, UNIQUE INDEX UNIQ_389B7835E237E06 (name), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4'); // Crée la table tag
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 (queue_name, available_at, delivered_at, id), PRIMARY KEY (id))'); // Crée la table messenger_messages
        $this->addSql('ALTER TABLE comment ADD CONSTRAINT FK_9474526CF675F31B FOREIGN KEY (author_id) REFERENCES `user` (id)'); // Ajoute une clé étrangère
        $this->addSql('ALTER TABLE comment ADD CONSTRAINT FK_9474526C89366B7B FOREIGN KEY (tutorial_id) REFERENCES tutorial (id)'); // Ajoute une clé étrangère
        $this->addSql('ALTER TABLE tutorial ADD CONSTRAINT FK_C66BFFE9F675F31B FOREIGN KEY (author_id) REFERENCES `user` (id)'); // Ajoute une clé étrangère
        $this->addSql('ALTER TABLE tutorial ADD CONSTRAINT FK_C66BFFE912469DE2 FOREIGN KEY (category_id) REFERENCES category (id)'); // Ajoute une clé étrangère
        $this->addSql('ALTER TABLE tutorial_tag ADD CONSTRAINT FK_AF0341CF89366B7B FOREIGN KEY (tutorial_id) REFERENCES tutorial (id) ON DELETE CASCADE'); // Ajoute une clé étrangère
        $this->addSql('ALTER TABLE tutorial_tag ADD CONSTRAINT FK_AF0341CFBAD26311 FOREIGN KEY (tag_id) REFERENCES tag (id) ON DELETE CASCADE'); // Ajoute une clé étrangère
    } // Fin

    public function down(Schema $schema): void // Annulation de la migration
    { // Début
        $this->addSql("SET FOREIGN_KEY_CHECKS = 0"); // Désactive les contrôles de clés étrangères
        $this->addSql("DROP TABLE tutorial_tag"); // Supprime la table tutorial_tag
        $this->addSql("DROP TABLE comment"); // Supprime la table comment
        $this->addSql("DROP TABLE tutorial"); // Supprime la table tutorial
        $this->addSql("DROP TABLE tag"); // Supprime la table tag
        $this->addSql("DROP TABLE category"); // Supprime la table category
        $this->addSql("DROP TABLE `user`"); // Supprime la table `user`
        $this->addSql("DROP TABLE messenger_messages"); // Supprime la table messenger_messages
        $this->addSql("SET FOREIGN_KEY_CHECKS = 1"); // Réactive les contrôles
    } // Fin
} // Fin de la classe
