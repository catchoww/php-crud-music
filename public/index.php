<?php

declare(strict_types=1);

require_once '../vendor/autoload.php';

use Database\MyPdo;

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
$content = '<ul>';
while (($ligne = $stmt->fetch()) !== false) {
    $name = $page->escapestring($ligne['name'], ENT_QUOTES | ENT_HTML5);
    $content .= "<li ><a href='artiste.php?artistId={$ligne['id']}' </a>$name</li>";
}

$content .= '</ul>';

// Ajout du contenu à la page
$page->appendContent($content);

// Affichage de la page
echo $page->toHTML();
