# 枚举与服务类

## UuidVersion

命名空间：`Initearth\ThinkUuid\UuidVersion`，字符串 backed enum。

| 枚举 case | 对应版本 |
| --- | --- |
| `V1` | `'1'` |
| `V3` | `'3'` |
| `V4` | `'4'` |
| `V5` | `'5'` |
| `V6` | `'6'` |
| `V7` | `'7'` |
| `V8` | `'8'` |

```php
UuidVersion::fromInput('v7');      // UuidVersion::V7
UuidVersion::fromInput(7);         // UuidVersion::V7
UuidVersion::fromInput('V7');      // UuidVersion::V7
UuidVersion::fromInput(null);      // UuidVersion::V4（默认）
```

`fromInput(self|int|string|null $value, self $default = self::V4): self` 用于解析配置与调用参数，非法值抛出 `InvalidArgumentException`。

## UuidFormat

命名空间：`Initearth\ThinkUuid\UuidFormat`，字符串 backed enum，对应 `return_type` 配置。

| 枚举 case | 值 | `format()` 返回 |
| --- | --- | --- |
| `Object` | `'object'` | `UuidInterface` |
| `String` | `'string'` | 36 位带连字符字符串 |
| `Simple` | `'simple'` | 32 位无连字符小写十六进制 |

```php
UuidFormat::fromConfig('string');  // UuidFormat::String
```

`fromConfig(mixed $value): self` 对非法值抛出 `InvalidArgumentException`。

## Service

命名空间：`Initearth\ThinkUuid\Service`

- `public array $bind = ['uuid' => Uuid::class]`：ThinkPHP 8 服务绑定。
- `register(): void`：合并默认配置、写入 `config('uuid')` 并绑定容器单例。
