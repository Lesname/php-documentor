<?php

declare(strict_types=1);

namespace LesDocumentor\Type\Document;

/**
 * @psalm-immutable
 */
interface NestedTypeDocument extends TypeDocument
{
    /**
     * @psalm-pure
     */
    public function getMaxDepth(): ?int;

    /**
     * @psalm-pure
     */
    public function withMaxDepth(int $maxDepth): static;
}
