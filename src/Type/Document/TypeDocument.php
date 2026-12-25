<?php

declare(strict_types=1);

namespace LesDocumentor\Type\Document;

use NoDiscard;

/**
 * @psalm-immutable
 */
interface TypeDocument
{
    /**
     * @psalm-capabilities read-props
     */
    #[NoDiscard]
    public function withReference(string $reference): static;

    /**
     * @psalm-capabilities read-props
     */
    #[NoDiscard]
    public function getReference(): ?string;

    /**
     * @psalm-capabilities read-props
     */
    #[NoDiscard]
    public function withDescription(string $description): static;

    /**
     * @psalm-capabilities read-props
     */
    #[NoDiscard]
    public function getDescription(): ?string;
}
