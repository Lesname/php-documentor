<?php

declare(strict_types=1);

namespace LesDocumentor\Route\Document\Property;

use NoDiscard;
use LesDocumentor\Route\Document\Property\Exception\InvalidResponseCode;

/**
 * @psalm-immutable
 */
final class ResponseCode
{
    /**
     * @throws InvalidResponseCode
     *
     * @psalm-pure
     */
    public function __construct(public readonly int $value)
    {
        if ($value < 100 || $value >= 600) {
            throw new InvalidResponseCode($value);
        }
    }

    #[NoDiscard]
    public function isInformational(): bool
    {
        return $this->value >= 100 && $this->value <= 199;
    }

    #[NoDiscard]
    public function isSuccess(): bool
    {
        return $this->value >= 200 && $this->value <= 299;
    }

    #[NoDiscard]
    public function isRedirection(): bool
    {
        return $this->value >= 300 && $this->value <= 399;
    }

    #[NoDiscard]
    public function isError(): bool
    {
        return $this->value >= 400 && $this->value <= 599;
    }

    #[NoDiscard]
    public function isErrorClient(): bool
    {
        return $this->value >= 400 && $this->value <= 499;
    }

    #[NoDiscard]
    public function isErrorServer(): bool
    {
        return $this->value >= 500 && $this->value <= 599;
    }
}
