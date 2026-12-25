<?php

declare(strict_types=1);

namespace LesDocumentor\Route\Document\Property;

use Override;
use NoDiscard;
use LesValueObject\String\AbstractStringValueObject;

/**
 * @psalm-immutable
 */
final class Resource extends AbstractStringValueObject
{
    /**
     * @psalm-pure
     */
    #[Override]
    #[NoDiscard]
    public static function getMinimumLength(): int
    {
        return 1;
    }

    /**
     * @psalm-pure
     */
    #[Override]
    #[NoDiscard]
    public static function getMaximumLength(): int
    {
        return 40;
    }
}
