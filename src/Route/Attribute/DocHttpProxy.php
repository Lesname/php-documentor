<?php

declare(strict_types=1);

namespace LesDocumentor\Route\Attribute;

use Attribute;

/**
 * @psalm-immutable
 */
#[Attribute(Attribute::TARGET_CLASS)]
final class DocHttpProxy
{
    /**
     * @param class-string $class
     * @param string $method
     *
     * @psalm-mutation-free
     */
    public function __construct(
        public readonly string $class,
        public readonly string $method,
    ) {}
}
