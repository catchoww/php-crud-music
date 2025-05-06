<?php

declare(strict_types=1);

require_once '../vendor/autoload.php';
require_once '../src/html/webPage.php'; // Assure-toi que le chemin vers WebPage est correct

use Database\MyPdo;

// Configuration de la connexion à la base de données
MyPDO::setConfiguration('mysql:host=mysql;dbname=cutron01_music;charset=utf8', 'web', 'web');

// Préparation et exécution de la requête SQL
$stmt = MyPDO::getInstance()->prepare(
    <<<'SQL'
    SELECT id, name
    FROM artist
    ORDER BY name
SQL
);
$stmt->execute();

// Création de la page Web avec la classe WebPage
$page = new \Html\webPage('Liste des artistes');

// Génération du contenu HTML
$content = '';
while (($ligne = $stmt->fetch()) !== false) {
    $name = $page->escapestring($ligne['name'], ENT_QUOTES | ENT_HTML5);
    $content .= "<p>$name</p>\n";
}

// Ajout du contenu à la page
$page->appendContent($content);

// Affichage de la page
echo $page->toHTML();
