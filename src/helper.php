<?php

declare(strict_types=1);

use Initearth\ThinkUuid\Uuid;
use Initearth\ThinkUuid\UuidVersion;

if (!function_exists('uuid')) {
    function uuid(UuidVersion|int|string|null $version = null, mixed ...$arguments): string
    {
        /** @var Uuid $uuid */
        $uuid = \think\Container::getInstance()->make('uuid');

        return $uuid->make($version, ...$arguments)->toString();
    }
}
