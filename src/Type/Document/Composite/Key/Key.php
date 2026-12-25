<?php

declare(strict_types=1);

namespace LesDocumentor\Type\Document\Composite\Key;

use NoDiscard;

/**
 * @psalm-immutable
 */
interface Key
{
    /**
     * @psalm-mutation-free
     */
    #[NoDiscard]
    public function matches(string $value): bool;
}
