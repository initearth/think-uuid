<?php

declare(strict_types=1);

namespace Initearth\ThinkUuid\Facade;

use DateTimeInterface;
use Initearth\ThinkUuid\UuidVersion;
use Ramsey\Uuid\UuidFactory;
use Ramsey\Uuid\UuidInterface;
use think\Facade;

/**
 * @see \Initearth\ThinkUuid\Uuid
 * @mixin \Initearth\ThinkUuid\Uuid
 * @method static UuidInterface v1(?string $node = null, ?int $clockSeq = null)
 * @method static UuidInterface v3(string|UuidInterface|null $namespace, string $name)
 * @method static UuidInterface v4()
 * @method static UuidInterface v5(string|UuidInterface|null $namespace, string $name)
 * @method static UuidInterface v6(?string $node = null, ?int $clockSeq = null)
 * @method static UuidInterface v7(?DateTimeInterface $time = null)
 * @method static UuidInterface v8(string $bytes)
 * @method static UuidInterface make(UuidVersion|int|string|null $version = null, mixed ...$arguments)
 * @method static UuidInterface|string generate(UuidVersion|int|string|null $version = null, mixed ...$arguments)
 * @method static UuidInterface parse(UuidInterface|string $value)
 * @method static bool isValid(mixed $value)
 * @method static UuidInterface namespace(string|UuidInterface|null $namespace = null)
 * @method static UuidFactory getFactory()
 * @method static array getConfig()
 */
final class Uuid extends Facade
{
    protected static function getFacadeClass(): string
    {
        return 'uuid';
    }
}
