<?php

declare(strict_types=1);

namespace LesDocumentor\Type\Document;

/**
 * @psalm-immutable
 */
interface TypeDocument
{
    /**
     * @psalm-pure
     */
    public function withReference(string $reference): static;

    /**
     * @psalm-pure
     */
    public function getReference(): ?string;

    /**
     * @psalm-pure
     */
    public function withDescription(string $description): static;

    /**
     * @psalm-pure
     */
    public function getDescription(): ?string;
}
