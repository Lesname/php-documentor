<?php

declare(strict_types=1);

namespace LesDocumentor\Route;

use LesDocumentor\Route\Document\RouteDocument;

/**
 * @psalm-mutable
 */
interface RouteDocumentor
{
    /**
     * @param array<mixed> $route
     *
     * @psalm-impure
     */
    public function document(array $route): RouteDocument;
}
