<?php

declare(strict_types=1);

namespace LesDocumentor\Route\Input;

use NoDiscard;
use LesDocumentor\Type\Document\TypeDocument;

/**
 * @psalm-mutable
 */
interface RouteInputDocumentor
{
    /**
     * @param array<mixed> $route
     *
     * @psalm-impure
     */
    #[NoDiscard]
    public function document(array $route): TypeDocument;
}
