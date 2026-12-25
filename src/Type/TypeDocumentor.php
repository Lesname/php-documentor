<?php

declare(strict_types=1);

namespace LesDocumentor\Type;

use NoDiscard;
use LesDocumentor\Type\Document\TypeDocument;
use LesDocumentor\Type\Exception\UnexpectedInput;

/**
 * @psalm-mutable
 */
interface TypeDocumentor
{
    /**
     * @psalm-impure
     */
    #[NoDiscard]
    public function canDocument(mixed $input): bool;

    /**
     * @throws UnexpectedInput
     *
     * @psalm-impure
     */
    #[NoDiscard]
    public function document(mixed $input): TypeDocument;
}
