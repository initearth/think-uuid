# 配置说明

将包内 `config/uuid.php` 复制到应用的 `config/uuid.php`，仅列出需要覆盖的键即可；未列出的键使用包内默认值。

```php
return [
    'version' => 'v7',
    'return_type' => 'string',
];
```

## 配置项

| 键 | 默认值 | 说明 |
| --- | --- | --- |
| `version` | `'v4'` | `make()` / `generate()` / `uuid()` 的默认版本，支持 `v1` ~ `v8` 或 `UuidVersion` 枚举 |
| `namespace` | `'dns'` | v3 / v5 的命名空间，支持 `dns`、`url`、`oid`、`x500` 或完整 UUID 字符串 |
| `node` | `''` | v1 / v6 的节点标识，如 `00:11:22:33:44:55` 或十六进制串；留空自动获取 |
| `clock_seq` | `null` | v1 / v6 的时钟序列，整数范围 `0 - 16383`；留空自动生成 |
| `return_type` | `'object'` | `generate()` 返回格式：`object`、`string`、`simple` |

## 配置校验

`Uuid` 实例构造时会校验配置，版本不存在、返回格式非法、`clock_seq` 越界或命名空间无效都会抛出 `InvalidArgumentException`，避免错误在运行期才暴露。

```php
use Initearth\ThinkUuid\Uuid;

new Uuid(['clock_seq' => 20000]); // InvalidArgumentException
```

## 自定义 ramsey/uuid 工厂

可以直接构造 `Uuid` 并传入自定义 `UuidFactory`：

```php
use Initearth\ThinkUuid\Uuid;
use Ramsey\Uuid\UuidFactory;

$uuid = new Uuid(['version' => 'v7'], new UuidFactory());
```

`parse()`、`isValid()` 和 `namespace()` 均使用当前工厂，保证编解码与校验行为一致。
