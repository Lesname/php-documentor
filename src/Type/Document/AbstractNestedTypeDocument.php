<?php

declare(strict_types=1);

namespace LesDocumentor\Type\Document;

use Override;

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
     * @psalm-mutation-free
     */
    #[Override]
    public function getMaxDepth(): ?int
    {
        return $this->maxDepth;
    }

    /**
     * @psalm-mutation-free
     *
     * @psalm-suppress LessSpecificReturnStatement
     * @psalm-suppress MoreSpecificReturnType
     */
    #[Override]
    public function withMaxDepth(int $maxDepth): static
    {
        // @phpstan-ignore-next-line
        return clone($this, ['maxDepth' => $maxDepth]);
    }
}
