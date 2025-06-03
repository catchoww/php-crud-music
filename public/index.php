<?php

declare(strict_types=1);

require_once '../vendor/autoload.php';

use Database\MyPdo;
use Entity\Collection\ArtistCollection;
use Html\webPage;

$artists = ArtistCollection::findAll();
date_default_timezone_set('Europe/Paris');
$page = new webPage('Liste des artistes');
$page->appendCssUrl("../src/css/style.css");


// Contenu HTML généré
$titre = "<h1>Liste des artistes</h1>";

$content = "\n<ul>";
foreach ($artists as $artist) {
    $id = $page->escapeString((string)$artist->getId());
    $name = $page->escapeString($artist->getName());
    $content .= "<li><a href='artiste.php?artistId={$id}'>$name</a></li>\n";
}
$content .= "</ul>";



// date de dernière modification
$lastModified = date("d/m/Y - H:i:s", filemtime(__FILE__));
$content .= "<footer>Dernière modification : $lastModified</footer>";

// Intégration dans page
$page->appendContent($titre);
$page->appendContent($content);


// Affichage final
echo $page->toHTML();