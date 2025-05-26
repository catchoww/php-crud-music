<?php

declare(strict_types=1);

namespace Entity\Exception;

use OutOfBoundsException;

/**
 * Exception levée lorsqu'une entity n'a pas été trouvée.
 */
class EntityNotFoundException extends OutOfBoundsException
{
    public function __construct(string $message = 'Entité introuvable', int $code = 0, ?\Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}

