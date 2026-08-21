<?php

declare(strict_types=1);

namespace LesDocumentor\Type\Document\Wrapper;

use LesDocumentor\Type\Document\TypeDocument;

/**
 * @psalm-immutable
 */
interface TypeDocumentWrapper
{
    /**
     * @psalm-mutation-free
     */
    public function wrap(TypeDocument $typeDocument): TypeDocument;
}
