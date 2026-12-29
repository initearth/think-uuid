<?php

declare(strict_types=1);

namespace Initearth\ThinkUuid;

use think\Service as ThinkService;

final class Service extends ThinkService
{
    /**
     * ThinkPHP 8 服务绑定：'uuid' 与 Uuid::class 共用同一容器实例。
     *
     * @var array<string, string>
     */
    public array $bind = [
        'uuid' => Uuid::class,
    ];

    public function register(): void
    {
        $config = array_merge(
            require dirname(__DIR__) . '/config/uuid.php',
            (array) $this->app->config->get('uuid', [])
        );

        $this->app->config->set($config, 'uuid');
        $this->app->bind(Uuid::class, static fn (): Uuid => new Uuid($config));
    }
}
