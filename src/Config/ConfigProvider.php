<?php

declare(strict_types=1);

namespace LesDocumentor\Config;

use LesDocumentor\Route\RouteDocumentor;
use LesDocumentor\Route\LesRouteDocumentor;
use LesDocumentor\Route\Input\RouteInputDocumentor;
use LesDocumentor\Route\Input\LesRouteInputDocumentor;

/**
 * @psalm-immutable
 */
final class ConfigProvider
{
    /**
     * @return array<string, mixed>
     *
     * @psalm-pure
     */
    public function __invoke(): array
    {
        return [
            'dependencies' => [
                'aliases' => [
                    RouteDocumentor::class => LesRouteDocumentor::class,
                    RouteInputDocumentor::class => LesRouteInputDocumentor::class,
                ],
                'invokables' => [
                    LesRouteDocumentor::class => LesRouteDocumentor::class,
                    LesRouteInputDocumentor::class => LesRouteInputDocumentor::class,
                ],
            ],
        ];
    }
}
