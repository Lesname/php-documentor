<?php

declare(strict_types=1);

namespace LesDocumentor\Route\Document\Property;

use Override;
use NoDiscard;
use RuntimeException;
use LesValueObject\String\StringValueObject;
use LesValueObject\String\Exception\TooLong;
use LesValueObject\String\Exception\TooShort;
use LesValueObject\String\AbstractStringValueObject;
use LesDocumentor\Route\Document\Property\Exception\UnprocessableFilename;

/**
 * @psalm-immutable
 */
final class Path extends AbstractStringValueObject
{
    /** @var non-empty-string */
    private readonly string $resource;
    /** @var non-empty-string */
    private readonly string $action;

    /**
     * @throws UnprocessableFilename
     * @throws TooLong
     * @throws TooShort
     *
     * @psalm-pure
     */
    #[Override]
    public function __construct(StringValueObject|string $string)
    {
        if ($string instanceof StringValueObject) {
            $string = $string->value;
        }

        parent::__construct($string);

        $pathParts = explode('/', $string);
        $filename = $pathParts[array_key_last($pathParts)];

        $fileParts = explode('.', $filename);

        if (count($fileParts) < 2) {
            throw new UnprocessableFilename($filename);
        }

        $lastKey = array_key_last($fileParts);
        $action = $fileParts[$lastKey];
        unset($fileParts[$lastKey]);

        if ($action === '') {
            throw new RuntimeException();
        }

        $this->action = $action;
        $resource = implode('.', $fileParts);

        $this->resource = $resource;
    }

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
        return 255;
    }

    /**
     * @return non-empty-string
     */
    #[NoDiscard]
    public function getResource(): string
    {
        return $this->resource;
    }

    /**
     * @return non-empty-string
     */
    #[NoDiscard]
    public function getAction(): string
    {
        return $this->action;
    }
}
