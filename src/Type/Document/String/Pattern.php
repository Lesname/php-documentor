<?php

declare(strict_types=1);

namespace LesDocumentor\Type\Document\String;

use Override;
use NoDiscard;
use LesValueObject\String\AbstractStringValueObject;

/**
 * @psalm-immutable
 */
final class Pattern extends AbstractStringValueObject
{
    /**
     * @psalm-pure
     */
    #[Override]
    #[NoDiscard]
    public static function getMinimumLength(): int
    {
        return 3;
    }

    #[Override]
    #[NoDiscard]
    public static function getMaximumLength(): int
    {
        return 255;
    }
}
