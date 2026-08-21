<?php

declare(strict_types=1);

namespace LesDocumentor\Type;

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
    public function canDocument(mixed $input): bool;

    /**
     * @throws UnexpectedInput
     *
     * @psalm-impure
     */
    public function document(mixed $input): TypeDocument;
}
