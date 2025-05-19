<?php

declare(strict_types=1);

namespace Entity\Collection;

use Database\MyPdo;
use Entity\Artist;
use PDO;

class ArtistCollection
{
    /**
     * @return Artist[]
     */
    public static function findAll(): array
    {
        $pdo = MyPdo::getInstance();
        $sql = 'SELECT * FROM artist ORDER BY name ASC';
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_CLASS, Artist::class);
    }


}
