# Projet PHP - Développement d'une application Web de consultation et modification de morceaux de musique
## 📝 Description

Ce projet a pour but de consulter et modifier des musiques via une interface web. 
## 🗂 Structure du projet

- `src/` : Contient le code source principal, notamment la classe `WebPage.php` responsable de la génération HTML.
- `public/` : Contient les points d’entrée du site, notamment `pageweb.php`, qui affiche une page HTML.
- `tests/` : Contient les tests PHPUnit pour vérifier la structure HTML et le fonctionnement de la classe `WebPage`.
- `autoload.php` : Sert à charger automatiquement les classes PHP utilisées dans le projet.
- `phpunit.xml` : Fichier de configuration pour exécuter PHPUnit avec les bonnes options.
 
 

- `.idea/` : Répertoire de configuration de l’éditeur (souvent généré par PhpStorm).
- `.gitignore` : Spécifie les fichiers à exclure du suivi Git.
- `README.md` : Ce fichier, contenant la documentation du projet.





## 🚀 Mise en route

### Prérequis

- PHP (version 7.4 ou supérieure recommandée)
- Serveur web local (ex : `php -S`)
- Navigateur web

### Lancer le serveur

Dans le terminal, placez-vous dans le dossier `public` du projet et exécutez :

```bash
php -S localhost:8000

