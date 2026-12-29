# Uuid 服务

命名空间：`Initearth\ThinkUuid\Uuid`（`final readonly class`）

## 构造方法

```php
public function __construct(array $config = [], ?UuidFactory $factory = null)
```

合并 `config/uuid.php` 默认配置与传入配置，并在构造期校验。可传入自定义 `Ramsey\Uuid\UuidFactory`。

## 生成方法

| 方法 | 签名 | 说明 |
| --- | --- | --- |
| `v1` | `(?string $node = null, ?int $clockSeq = null): UuidInterface` | 时间 + 节点 |
| `v3` | `(string\|UuidInterface\|null $namespace, string $name): UuidInterface` | MD5 命名空间 |
| `v4` | `(): UuidInterface` | 随机 UUID |
| `v5` | `(string\|UuidInterface\|null $namespace, string $name): UuidInterface` | SHA1 命名空间 |
| `v6` | `(?string $node = null, ?int $clockSeq = null): UuidInterface` | 可排序时间 |
| `v7` | `(?DateTimeInterface $time = null): UuidInterface` | Unix 时间戳有序 |
| `v8` | `(string $bytes): UuidInterface` | 16 字节二进制或 32 位十六进制 |
| `make` | `(UuidVersion\|int\|string\|null $version = null, mixed ...$arguments): UuidInterface` | 按指定或配置版本生成 |
| `generate` | `(UuidVersion\|int\|string\|null $version = null, mixed ...$arguments): UuidInterface\|string` | 按 `return_type` 格式生成 |

## 解析与查询

| 方法 | 签名 | 说明 |
| --- | --- | --- |
| `parse` | `(UuidInterface\|string $value): UuidInterface` | 解析字符串，已是对象则原样返回 |
| `isValid` | `(mixed $value): bool` | 校验 UUID 对象或字符串 |
| `namespace` | `(string\|UuidInterface\|null $namespace = null): UuidInterface` | 获取预定义或自定义命名空间 |
| `getFactory` | `(): UuidFactory` | 获取当前 ramsey/uuid 工厂 |
| `getConfig` | `(): array` | 获取合并后的配置 |

## 常量

`Uuid::NAMESPACES`：预定义命名空间映射（`dns`、`url`、`oid`、`x500`）。

## 门面与助手函数

- 门面：`Initearth\ThinkUuid\Facade\Uuid`，以上方法均可静态调用。
- 助手函数：`uuid(UuidVersion|int|string|null $version = null, mixed ...$arguments): string`。
