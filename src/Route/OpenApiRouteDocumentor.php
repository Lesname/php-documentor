<?php

declare(strict_types=1);

namespace LesDocumentor\Route;

use Override;
use NoDiscard;
use LesValueObject\String\Exception\TooLong;
use LesValueObject\String\Exception\TooShort;
use LesDocumentor\Type\Exception\UnknownType;
use LesDocumentor\Type\Exception\TypeRequired;
use LesDocumentor\Route\Document\Property\Method;
use LesDocumentor\Type\Exception\UnexpectedInput;
use LesDocumentor\Route\Document\Property\Resource;
use LesDocumentor\Route\Exception\CannotHandleRoute;
use LesDocumentor\Route\Document\Property\Deprecated;
use LesDocumentor\Route\Document\Property\Path;
use LesDocumentor\Route\Document\Property\Response;
use LesDocumentor\Type\Exception\UnsupportedBehaviour;
use LesDocumentor\Route\Document\Property\ResponseCode;
use LesDocumentor\Route\Document\RouteDocument;
use LesDocumentor\Type\OpenApiTypeDocumentor;
use LesDocumentor\Route\Document\Property\Exception\InvalidResponseCode;
use LesDocumentor\Route\Document\Property\Exception\UnprocessableFilename;

/**
 * @psalm-immutable
 */
final class OpenApiRouteDocumentor implements RouteDocumentor
{
    /**
     * @param array<mixed> $route
     *
     * @psalm-mutation-free
     *
     * @throws CannotHandleRoute
     * @throws UnprocessableFilename
     * @throws InvalidResponseCode
     * @throws TooLong
     * @throws TooShort
     * @throws UnexpectedInput
     * @throws TypeRequired
     * @throws UnknownType
     * @throws UnsupportedBehaviour
     */
    #[Override]
    #[NoDiscard]
    public function document(array $route): RouteDocument
    {
        if (count($route) !== 1) {
            throw new CannotHandleRoute($route);
        }

        $path = array_key_first($route);
        assert(is_string($path));

        assert(is_array($route[$path]));
        assert(count($route[$path]) === 1);

        $method = Method::from(array_key_first($route[$path]));

        // @phpstan-ignore-next-line
        $schema = $route[$path][$method->value];
        assert(is_array($schema));

        $deprecated = isset($schema['deprecated']) && $schema['deprecated']
            ? new Deprecated('', '')
            : null;

        $position = strrpos($path, '/');
        $resource = is_int($position)
            ? substr($path, $position + 1)
            : $path;

        $position = strrpos($resource, '.');
        $resource = is_int($position)
            ? substr($resource, 0, $position)
            : $resource;

        assert(is_array($schema['requestBody']));
        assert(is_array($schema['requestBody']['content']));
        assert(is_array($schema['requestBody']['content']['application/json']));
        assert(is_array($schema['requestBody']['content']['application/json']['schema']));

        $typeDocumentor = new OpenApiTypeDocumentor();

        $input = $typeDocumentor
            ->document($schema['requestBody']['content']['application/json']['schema']);

        $responses = [];

        assert(is_array($schema['responses']));

        foreach ($schema['responses'] as $code => $schemaResponse) {
            assert(is_int($code));
            assert(is_array($schemaResponse));

            if (!isset($schemaResponse['content'])) {
                $responses[] = new Response(
                    new ResponseCode($code),
                    null,
                );

                continue;
            }

            assert(is_array($schemaResponse['content']));
            assert(is_array($schemaResponse['content']['application/json']));
            assert(is_array($schemaResponse['content']['application/json']['schema']));

            $responses[] = new Response(
                new ResponseCode($code),
                $typeDocumentor->document($schemaResponse['content']['application/json']['schema']),
            );
        }

        return new RouteDocument(
            // @phpstan-ignore-next-line
            $method,
            new Path($path),
            new Resource($resource),
            $deprecated,
            $input,
            $responses,
        );
    }
}
