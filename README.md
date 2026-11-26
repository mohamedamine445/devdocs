# DevDocs — Plateforme collaborative de tutoriels techniques

Application **Symfony 7.4 LTS** permettant à des développeurs de s'inscrire, publier des tutoriels classés par catégories et tags, et les commenter.
Template graphique : **Clean Blog** (Start Bootstrap, licence MIT) intégré avec **Bootstrap 5.3** via AssetMapper / Importmap.

## Fonctionnalités

- 5 entités Doctrine : `User`, `Tutorial`, `Category`, `Tag` (ManyToMany), `Comment`
- Fixtures : 4 utilisateurs, 5 catégories, 10 tags, 15 tutoriels, 32 commentaires
- Accueil avec les 6 derniers tutoriels (Cards + Badges), filtrage par catégorie et par tag
- Page détail avec commentaires triés du plus récent au plus ancien
- Inscription (mot de passe haché), connexion, déconnexion
- Formulaires thémés Bootstrap 5 (`config/packages/twig.yaml`) et validés avec `#[Assert]`
- `TutorialVoter` : seul l'auteur peut modifier ou supprimer son tutoriel
- E-mails HTML (Mailer) : bienvenue à l'inscription + notification à l'administrateur à chaque nouveau tutoriel

## Prérequis

- PHP 8.2+ avec les extensions `pdo_mysql`, `intl`, `mbstring`, `xml`
- Composer 2
- MySQL 8 (ou MariaDB)
- Symfony CLI (recommandé)
- [Mailpit](https://mailpit.axllent.org/) pour capturer les e-mails en local

## Installation pas à pas

### 1. Cloner le projet

```bash
git clone https://github.com/<votre-compte>/devdocs.git
cd devdocs
```

### 2. Installer les dépendances

```bash
composer install
```

### 3. Configurer les variables d'environnement

Créez un fichier `.env.local` à la racine (il n'est pas versionné) :

```dotenv
DATABASE_URL="mysql://devdocs:devdocs@127.0.0.1:3306/devdocs?serverVersion=8.4&charset=utf8mb4"
MAILER_DSN=smtp://127.0.0.1:1025
ADMIN_EMAIL=admin@devdocs.local
```

Adaptez l'utilisateur / mot de passe MySQL. Pour créer l'utilisateur ci-dessus :

```bash
sudo mysql -e "CREATE USER IF NOT EXISTS 'devdocs'@'localhost' IDENTIFIED BY 'devdocs'; GRANT ALL PRIVILEGES ON devdocs.* TO 'devdocs'@'localhost'; FLUSH PRIVILEGES;"
```

### 4. Créer la base et exécuter les migrations

```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate -n
```

### 5. Charger les données de test

```bash
php bin/console doctrine:fixtures:load -n
```

### 6. Lancer Mailpit (capture des e-mails)

```bash
mailpit
```

Interface web : http://localhost:8025 (SMTP sur le port 1025).

### 7. Lancer le serveur

```bash
symfony server:start
```

ou, sans Symfony CLI : `php -S 127.0.0.1:8000 -t public`

Ouvrez http://127.0.0.1:8000

## Comptes de test

| E-mail | Mot de passe | Pseudonyme |
|---|---|---|
| alice@devdocs.local | password | AliceDev |
| karim@devdocs.local | password | KarimOps |
| sara@devdocs.local | password | SaraFront |
| yanis@devdocs.local | password | YanisSec |

## Structure

```
assets/            # app.js, styles (clean-blog.css, app.css), images et JS du template
config/packages/   # security.yaml, twig.yaml (thème Bootstrap 5), messenger.yaml (mails synchrones)
src/Controller/    # HomeController, TutorialController, SecurityController
src/Entity/        # User, Tutorial, Category, Tag, Comment
src/Form/          # RegistrationFormType, TutorialType, CommentType
src/Security/Voter # TutorialVoter
src/Service/       # MailerService
templates/         # base.html.twig, _partials/, home/, tutorial/, security/, emails/
```

## Auteurs

Binôme : _à compléter_
