<?php

declare(strict_types=1);

namespace LesDocumentor\Type\Document;

use NoDiscard;

/**
 * @psalm-immutable
 */
interface NestedTypeDocument extends TypeDocument
{
    /**
     * @psalm-capabilities read-props
     */
    #[NoDiscard]
    public function getMaxDepth(): ?int;

    /**
     * @psalm-capabilities read-props
     */
    #[NoDiscard]
    public function withMaxDepth(int $maxDepth): static;
}
