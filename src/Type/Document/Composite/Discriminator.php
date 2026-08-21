<?php

declare(strict_types=1);

namespace LesDocumentor\Type\Document\Composite;

use LesDocumentor\Type\Document\TypeDocument;

/**
 * @psalm-immutable
 */
final class Discriminator
{
    /**
     * @param array<string, TypeDocument> $mapping
     *
     * @psalm-mutation-free
     */
    public function __construct(
        public readonly string $field,
        public readonly string $property,
        public readonly array $mapping,
    ) {}
}
