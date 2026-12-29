<?php

declare(strict_types=1);

namespace Initearth\ThinkUuid;

use InvalidArgumentException;
use Ramsey\Uuid\UuidInterface;

/**
 * generate() 的返回格式。
 */
enum UuidFormat: string
{
    case Object = 'object';
    case String = 'string';
    case Simple = 'simple';

    public static function fromConfig(mixed $value): self
    {
        $format = is_scalar($value) ? strtolower((string) $value) : '';

        return self::tryFrom($format)
            ?? throw new InvalidArgumentException(sprintf(
                '无效的 UUID 返回格式：%s，仅支持 object、string、simple',
                is_scalar($value) ? (string) $value : get_debug_type($value)
            ));
    }

    public function format(UuidInterface $uuid): UuidInterface|string
    {
        return match ($this) {
            self::Object => $uuid,
            self::String => $uuid->toString(),
            self::Simple => $uuid->getHex()->toString(),
        };
    }
}
