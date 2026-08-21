<?php

declare(strict_types=1);

namespace LesDocumentor\Type\Document\Wrapper\Attribute;

use Attribute;
use LesDocumentor\Type\Document\Wrapper\TypeDocumentWrapper;

/**
 * @psalm-immutable
 */
#[Attribute(Attribute::TARGET_CLASS)]
final class DocTypeWrapper
{
    /**
     * @param class-string<TypeDocumentWrapper> $typeWrapper
     *
     * @psalm-mutation-free
     */
    public function __construct(public readonly string $typeWrapper)
    {}
}
