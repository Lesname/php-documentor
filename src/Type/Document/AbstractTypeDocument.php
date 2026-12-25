<?php

declare(strict_types=1);

namespace LesDocumentor\Type\Document;

use Override;
use NoDiscard;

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
     * @psalm-capabilities read-props
     */
    #[Override]
    #[NoDiscard]
    public function withReference(string $reference): static
    {
        return clone($this, ['reference' => $reference]);
    }

    /**
     * @psalm-capabilities read-props
     */
    #[Override]
    #[NoDiscard]
    public function getReference(): ?string
    {
        return $this->reference;
    }

    /**
     * @psalm-capabilities read-props
     */
    #[Override]
    #[NoDiscard]
    public function withDescription(string $description): static
    {
        return clone($this, ['description' => $description]);
    }

    /**
     * @psalm-mutation-free
     */
    #[Override]
    #[NoDiscard]
    public function getDescription(): ?string
    {
        return $this->description;
    }
}
