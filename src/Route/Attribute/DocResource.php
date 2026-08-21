<?php

declare(strict_types=1);

namespace LesDocumentor\Route\Attribute;

use Attribute;

/**
 * @psalm-immutable
 */
#[Attribute(Attribute::TARGET_CLASS | Attribute::TARGET_METHOD)]
final class DocResource
{
    /**
     * @param class-string $resource
     *
     * @psalm-mutation-free
     */
    public function __construct(public readonly string $resource)
    {}
}
