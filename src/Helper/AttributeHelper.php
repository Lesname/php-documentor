<?php

declare(strict_types=1);

namespace LesDocumentor\Helper;

use ReflectionMethod;
use ReflectionEnumBackedCase;
use LesDocumentor\Route\Exception\MissingAttribute;
use ReflectionAttribute;
use ReflectionClass;
use ReflectionParameter;
use ReflectionProperty;

/**
 * @internal
 *
 * @psalm-mutable
 */
final class AttributeHelper
{
    /**
     * @param ReflectionClass<covariant object>|ReflectionProperty|ReflectionParameter|ReflectionMethod|ReflectionEnumBackedCase $reflector
     * @param class-string<T> $nameAttribute
     *
     * @template T
     *
     * @return array<T>
     *
     * @psalm-mutation-free
     */
    public static function getAttributes(ReflectionClass|ReflectionProperty|ReflectionParameter|ReflectionMethod|ReflectionEnumBackedCase $reflector, string $nameAttribute): array
    {
        return array_map(
            static fn (ReflectionAttribute $attribute) => $attribute->newInstance(),
            $reflector->getAttributes($nameAttribute)
        );
    }

    /**
     * @param ReflectionClass<covariant object>|ReflectionProperty|ReflectionParameter|ReflectionMethod|ReflectionEnumBackedCase $reflector
     * @param class-string<T> $nameAttribute
     *
     * @template T
     *
     * @return T
     *
     * @throws MissingAttribute
     *
     * @psalm-mutation-free
     */
    public static function getAttribute(ReflectionClass|ReflectionProperty|ReflectionParameter|ReflectionMethod|ReflectionEnumBackedCase $reflector, string $nameAttribute)
    {
        foreach ($reflector->getAttributes($nameAttribute) as $attribute) {
            return $attribute->newInstance();
        }

        throw new MissingAttribute((string)$reflector, $nameAttribute);
    }

    /**
     * @param ReflectionClass<covariant object>|ReflectionProperty|ReflectionParameter|ReflectionMethod|ReflectionEnumBackedCase $reflector
     * @param class-string $nameAttribute
     *
     * @psalm-mutation-free
     */
    public static function hasAttribute(ReflectionClass|ReflectionProperty|ReflectionParameter|ReflectionMethod|ReflectionEnumBackedCase $reflector, string $nameAttribute): bool
    {
        return count($reflector->getAttributes($nameAttribute)) > 0;
    }
}
