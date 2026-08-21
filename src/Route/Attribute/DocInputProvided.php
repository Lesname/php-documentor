<?php

declare(strict_types=1);

namespace LesDocumentor\Route\Attribute;

use Attribute;

/**
 * Attribute to mark specified keys as internal provided
 *
 * @psalm-immutable
 */
#[Attribute(Attribute::TARGET_CLASS)]
final class DocInputProvided
{
    /**
     * @param array<string> $keys
     *
     * @psalm-mutation-free
     */
    public function __construct(public readonly array $keys)
    {}
}
