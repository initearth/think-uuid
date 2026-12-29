<?php

declare(strict_types=1);

namespace Initearth\ThinkUuid;

use InvalidArgumentException;

/**
 * 支持的 UUID 版本。
 */
enum UuidVersion: string
{
    case V1 = '1';
    case V3 = '3';
    case V4 = '4';
    case V5 = '5';
    case V6 = '6';
    case V7 = '7';
    case V8 = '8';

    /**
     * 解析配置或调用参数中的版本号（支持 v7、7、7 或 UuidVersion::V7）。
     */
    public static function fromInput(self|int|string|null $value, self $default = self::V4): self
    {
        if ($value instanceof self) {
            return $value;
        }

        $normalized = strtolower(trim((string) $value));

        if ($normalized === '') {
            return $default;
        }

        $normalized = str_starts_with($normalized, 'v') ? substr($normalized, 1) : $normalized;

        return self::tryFrom($normalized)
            ?? throw new InvalidArgumentException(sprintf(
                '不支持的 UUID 版本：%s，仅支持 v1、v3、v4、v5、v6、v7、v8',
                (string) $value
            ));
    }
}
