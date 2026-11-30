<?php

declare(strict_types=1);

namespace LesDocumentor\Type\Document;

/**
 * @psalm-immutable
 */
interface NestedTypeDocument extends TypeDocument
{
    /**
     * @psalm-capabilities read-props
     */
    public function getMaxDepth(): ?int;

    /**
     * @psalm-capabilities read-props
     */
    public function withMaxDepth(int $maxDepth): static;
}
