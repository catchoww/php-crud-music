<?php

declare(strict_types=1);

require_once '../vendor/autoload.php';

use Database\MyPdo;
use Entity\Collection\ArtistCollection;
use Html\webPage;

$artists = ArtistCollection::findAll();

$page = new webPage('Liste des artistes');



// Génération du contenu HTML
$content = '<ul>';
foreach ($artists as $artist) {
    $id = $page->escapeString((string)$artist->getId());
    $name = $page->escapeString($artist->getName());
    $content .= "<li ><a href='artiste.php?artistId={$id}' </a>$name</li>";
}

$content .= '</ul>';

// Ajout du contenu à la page
$page->appendContent($content);

// Affichage de la page
echo $page->toHTML();
