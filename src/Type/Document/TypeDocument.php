<?php

declare(strict_types=1);

namespace LesDocumentor\Type\Document;

/**
 * @psalm-immutable
 */
interface TypeDocument
{
    /**
     * @psalm-capabilities read-props
     */
    public function withReference(string $reference): static;

    /**
     * @psalm-capabilities read-props
     */
    public function getReference(): ?string;

    /**
     * @psalm-capabilities read-props
     */
    public function withDescription(string $description): static;

    /**
     * @psalm-capabilities read-props
     */
    public function getDescription(): ?string;
}
