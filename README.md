# Projet PHP - Développement d'une application Web de consultation et modification de morceaux de musique
## 📝 Description

Ce projet a pour but de consulter et modifier des musiques via une interface web. 
## 🗂 Structure du projet

- `src/` : Contient le code source principal, notamment la classe `index.php` responsable de la génération HTML.
- `public/` : Contient les points d’entrée du site, notamment `index.php`, qui affiche une page HTML.
 

- `.idea/` : Répertoire de configuration de l’éditeur (souvent généré par PhpStorm).
- `.gitignore` : Spécifie les fichiers à exclure du suivi Git.
- `README.md` : Ce fichier, contenant la documentation du projet.





## 🚀 Mise en route

### Prérequis

- PHP (version 7.4 ou supérieure recommandée)
- Serveur web local (ex : `php -S`)
- Navigateur web
- Lancer cette commande :
```bash
  composer install
```

### Lancer le serveur

Dans le terminal, placez-vous dans la racine du projet et exécutez :

```bash
  composer run-script start:linux
```
## Styles de codage

### PHP CS Fixer

Plusieurs commandes sont disponibles pour vérifier la correction des fichiers:
-     php vendor/bin/php-cs-fixer fix --dry-run 
Qui vérifie juste la présence ou non d'erreurs
-     php vendor/bin/php-cs-fixer fix --dry-run --diff
Qui montre ce qui serait a changer
-     php vendor/bin/php-cs-fixer fix
Qui modifie automatiquement.

### Configuration de la BD
1. **Créer le fichier `.mypdo.ini` à la racine du projet**

   À la racine de votre projet, créez un fichier nommé `.mypdo.ini`. Ce fichier contiendra les informations nécessaires pour se connecter à la base de données.

2. **Structure du fichier `.mypdo.ini`**

   Le fichier doit suivre cette structure de base :

   ```ini
   [database]
   dsn = "mysql:host=mysql;dbname=cutron01_music;charset=utf8mb4"
   username = "web"
   password = "web"
