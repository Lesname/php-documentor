<?php

declare(strict_types=1);

namespace LesDocumentor\Type\Document\Wrapper;

use Override;
use NoDiscard;
use LesDocumentor\Type\Document\Composite\Property;
use LesDocumentor\Type\Document\CompositeTypeDocument;
use LesDocumentor\Type\Document\TypeDocument;
use LesDocumentor\Type\Document\Composite\Key\ExactKey;

/**
 * @psalm-immutable
 */
final class ResultTypeDocumentWrapper implements TypeDocumentWrapper
{
    /**
     * @psalm-pure
     */
    #[Override]
    #[NoDiscard]
    public function wrap(TypeDocument $typeDocument): TypeDocument
    {
        return new CompositeTypeDocument([new Property(new ExactKey('result'), $typeDocument)]);
    }
}
