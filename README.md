# ClubsIIT

ClubsIIT est une plateforme universitaire en PHP pour gerer des clubs, evenements et adhesions.

## Fonctionnalites
- Inscription et connexion securisees (PHP + PDO)
- Gestion des clubs et des evenements
- Adhesion aux clubs et inscription aux evenements
- Profil utilisateur (edition + mot de passe)
- Interface responsive avec CSS personnalise

## Prerequis
- PHP 8+ (ou XAMPP)
- MySQL/MariaDB

## Installation (XAMPP)
1. Copier le projet dans le dossier `htdocs` de XAMPP.
2. Creer une base de donnees MySQL `clubs_platform`.
3. Importer le schema SQL (tables attendues : `users`, `clubs`, `events`, `club_members`, `event_participants`).
4. Verifier les informations de connexion dans `config/connexion.php`.
5. Ouvrir : `http://localhost/projet/auth/login.php`.

## Installation (PHP integre)
1. Creer la base de donnees `clubs_platform` et importer le schema SQL.
2. Depuis la racine du projet, lancer :
	```bash
	php -S localhost:8000
	```
3. Ouvrir : `http://localhost:8000/auth/login.php`.

## Configuration
Les variables d'environnement sont supportees (voir `config/connexion.php`) :
- `DB_HOST` (defaut: `localhost`)
- `DB_NAME` (defaut: `clubs_platform`)
- `DB_USER` (defaut: `root`)
- `DB_PASS` (defaut: vide)

## Bonnes pratiques
- Utiliser un environnement local (XAMPP ou PHP integre)
- Ne pas commiter de secrets ou fichiers locaux

## Ameliorations possibles
- Notifications flash cote serveur
- Systemes de roles plus fins
- Tests unitaires PHP
