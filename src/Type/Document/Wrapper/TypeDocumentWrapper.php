<?php

declare(strict_types=1);

namespace LesDocumentor\Type\Document\Wrapper;

use NoDiscard;
use LesDocumentor\Type\Document\TypeDocument;

/**
 * @psalm-immutable
 */
interface TypeDocumentWrapper
{
    /**
     * @psalm-mutation-free
     */
    #[NoDiscard]
    public function wrap(TypeDocument $typeDocument): TypeDocument;
}
