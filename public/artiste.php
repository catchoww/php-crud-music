<?php

declare(strict_types=1);

require_once '../vendor/autoload.php';

use Database\MyPdo;



if (!isset($_GET['artistId']) || !ctype_digit($_GET['artistId'])) {
    header('Location: index.php', true, 302);
    exit();
}

$artistId = (int) $_GET['artistId'];

// Requête pour récupérer le nom de l’artiste
$stmt = MyPDO::getInstance()->prepare(
    'SELECT name FROM artist WHERE id = :id'
);
$stmt->bindParam(':id', $artistId, PDO::PARAM_INT);
$stmt->execute();

$artist = $stmt->fetch(PDO::FETCH_ASSOC);

// Si l'artiste n'existe pas → 404
if (!$artist) {
    http_response_code(404);
    exit();
}

$artistName = $artist['name'];

// Création de la page avec titre personnalisé
$page = new \Html\webPage("Albums de $artistName");
$content = "<h1>Albums de $artistName</h1>";

// Requête pour récupérer les albums
$stmt = MyPDO::getInstance()->prepare(
    <<<SQL
    SELECT al.name, al.year
    FROM album al 
    JOIN artist ar ON al.artistId = ar.id
    WHERE al.artistId = :id
    ORDER BY al.year DESC, al.name
SQL
);
$stmt->bindParam(':id', $artistId, PDO::PARAM_INT);
$stmt->execute();

$albums = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Affichage des albums
if ($albums) {
    $content .= '<ul>';
    foreach ($albums as $album) {
        $title = $page->escapestring($album['name'], ENT_QUOTES | ENT_HTML5);
        $year = htmlspecialchars((string) $album['year'], ENT_QUOTES | ENT_HTML5);
        $content .= "<li>$title ($year)</li>";
    }
    $content .= '</ul>';
} else {
    $content .= "<p>Aucun album trouvé pour $artistName.</p>";
}
$page->appendCssUrl("../src/css/style.css");
$page->appendContent($content);
echo $page->toHTML();
