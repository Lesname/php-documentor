<?php

declare(strict_types=1);

namespace LesDocumentor\Type\Document;

use NoDiscard;

/**
 * @psalm-immutable
 */
final class UnionTypeDocument extends AbstractTypeDocument
{
    /** @var array<TypeDocument> */
    public array $subTypes;

    /**
     * @param array<TypeDocument> $subTypes
     *
     * @psalm-mutation-free
     */
    public function __construct(
        array $subTypes,
        ?string $reference = null,
        ?string $description = null,
    ) {
        parent::__construct($reference, $description);

        $normalizedSubTypes = [];

        foreach ($subTypes as $subType) {
            if ($subType instanceof UnionTypeDocument) {
                $normalizedSubTypes = [...$normalizedSubTypes, ...$subType->subTypes];
            } else {
                $normalizedSubTypes[] = $subType;
            }
        }

        $this->subTypes = $normalizedSubTypes;
    }

    #[NoDiscard]
    public function containsNull(): bool
    {
        return array_any($this->subTypes, fn($subType) => $subType instanceof NullTypeDocument);
    }

    /**
     * @psalm-pure
     */
    #[NoDiscard]
    public static function nullable(TypeDocument $document, TypeDocument ...$orDocument): self
    {
        return new self(
            [
                $document,
                ...$orDocument,
                new NullTypeDocument(),
            ],
        );
    }
}
