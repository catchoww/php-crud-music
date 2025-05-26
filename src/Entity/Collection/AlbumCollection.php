<?php

declare(strict_types=1);

namespace Entity\Collection;

use Database\MyPdo;
use Entity\Album;
use PDO;

class AlbumCollection
{
    /**
     * @return Artist[]
     */
    public static function findByArtistId(int $artistId): array
    {
        $pdo = MyPdo::getInstance();
        $sql = <<<SQL
            SELECT * FROM album 
            WHERE artistId = :artistId
            ORDER BY year DESC, name ASC
            SQL;
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_CLASS, Artist::class);
    }
}
