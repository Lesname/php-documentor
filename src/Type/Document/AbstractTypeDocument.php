<?php

declare(strict_types=1);

namespace LesDocumentor\Type\Document;

use Override;

/**
 * @psalm-immutable
 */
abstract class AbstractTypeDocument implements TypeDocument
{
    /**
     * @psalm-pure
     */
    public function __construct(
        protected ?string $reference = null,
        protected ?string $description = null,
    ) {
    }

    /**
     * @psalm-mutation-free
     *
     * @psalm-suppress LessSpecificReturnStatement
     * @psalm-suppress MoreSpecificReturnType
     */
    #[Override]
    public function withReference(string $reference): static
    {
        // @phpstan-ignore-next-line
        return clone($this, ['reference' => $reference]);
    }

    /**
     * @psalm-mutation-free
     */
    #[Override]
    public function getReference(): ?string
    {
        return $this->reference;
    }

    /**
     * @psalm-mutation-free
     *
     * @psalm-suppress LessSpecificReturnStatement
     * @psalm-suppress MoreSpecificReturnType
     */
    #[Override]
    public function withDescription(string $description): static
    {
        // @phpstan-ignore-next-line
        return clone($this, ['description' => $description]);
    }

    /**
     * @psalm-mutation-free
     */
    #[Override]
    public function getDescription(): ?string
    {
        return $this->description;
    }
}
