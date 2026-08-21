<?php

declare(strict_types=1);

namespace LesDocumentor\Type\Document\Composite\Key;

use Override;

/**
 * @psalm-immutable
 */
final class ExactKey implements Key
{
    /**
     * @psalm-pure
     */
    public function __construct(public readonly string $value)
    {}

    /**
     * @psalm-mutation-free
     */
    #[Override]
    public function matches(string $value): bool
    {
        return $this->value === $value;
    }
}
