<?php

declare(strict_types=1);

namespace LesDocumentor\Type\Document\String;

/**
 * @psalm-immutable
 */
final class Length
{
    /**
     * @psalm-pure
     */
    public function __construct(
        public readonly int $minimal,
        public readonly int $maximal,
    ) {}
}
