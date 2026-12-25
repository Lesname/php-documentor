<?php

declare(strict_types=1);

namespace LesDocumentor\Type\Document\Composite\Key;

use Override;
use NoDiscard;

/**
 * @psalm-immutable
 */
final class AnyKey implements Key
{
    /**
     * @psalm-pure
     */
    #[Override]
    #[NoDiscard]
    public function matches(string $value): bool
    {
        return true;
    }
}
