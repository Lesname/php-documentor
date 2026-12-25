<?php

declare(strict_types=1);

namespace LesDocumentor\Type\Document;

use Override;
use NoDiscard;

/**
 * @psalm-immutable
 */
abstract class AbstractNestedTypeDocument extends AbstractTypeDocument implements NestedTypeDocument
{
    protected ?int $maxDepth;

    /**
     * @psalm-pure
     */
    public function __construct(?string $reference = null, ?string $description = null)
    {
        parent::__construct($reference, $description);

        $this->maxDepth = null;
    }

    /**
     * @psalm-capabilities read-props
     */
    #[Override]
    #[NoDiscard]
    public function getMaxDepth(): ?int
    {
        return $this->maxDepth;
    }

    /**
     * @psalm-capabilities read-props
     */
    #[Override]
    #[NoDiscard]
    public function withMaxDepth(int $maxDepth): static
    {
        return clone($this, ['maxDepth' => $maxDepth]);
    }
}
