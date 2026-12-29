# think-uuid

[![PHP](https://img.shields.io/badge/php-%3E%3D8.3-777bb4?logo=php&logoColor=white)](https://www.php.net/)
[![ThinkPHP](https://img.shields.io/badge/thinkphp-%3E%3D8.1-ef5b4c)](https://www.thinkphp.cn/)
[![Packagist](https://img.shields.io/packagist/v/initearth/think-uuid.svg)](https://packagist.org/packages/initearth/think-uuid)
[![License](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE)

面向 **ThinkPHP 8** 的 UUID 生成与解析组件，基于 [ramsey/uuid](https://github.com/ramsey/uuid)，完整支持 v1、v3、v4、v5、v6、v7、v8。

📖 完整文档：<https://initearth.github.io/think-uuid/>

## 特性

- 原生适配 ThinkPHP 8 服务发现、容器绑定与门面，`uuid` 与 `Uuid::class` 共享同一单例，支持构造函数注入
- PHP 8.3 类型安全：`UuidVersion` / `UuidFormat` 枚举、`final readonly` 类、构造期配置校验
- 支持 v7 时间戳有序 UUID，适合作为数据库主键
- 可注入自定义 `UuidFactory`，解析与校验行为保持一致

## 环境要求

| 依赖 | 版本 |
| --- | --- |
| PHP | >= 8.3 |
| topthink/framework | >= 8.1 |
| ramsey/uuid | >= 4.7 |

## 安装

```bash
composer require initearth/think-uuid
php think service:discover
```

未开启自动服务发现时，可在 `config/service.php` 手动注册：`\Initearth\ThinkUuid\Service::class`。

## 快速上手

```php
use Initearth\ThinkUuid\Facade\Uuid;
use Initearth\ThinkUuid\UuidVersion;

// 门面
$id = Uuid::v7()->toString();          // 36 位字符串，时间有序，适合数据库主键

// 助手函数（始终返回字符串）
$id = uuid();                          // 按配置默认版本生成
$id = uuid(UuidVersion::V4);

// 容器 / 依赖注入
class OrderService
{
    public function __construct(private \Initearth\ThinkUuid\Uuid $uuid)
    {
    }

    public function create(): string
    {
        return $this->uuid->v7()->toString();
    }
}
```

## 配置

需要自定义时，将包内 `config/uuid.php` 复制到应用 `config/uuid.php`，只列出要覆盖的键：

```php
return [
    'version' => 'v7',        // 默认版本：v1 ~ v8
    'return_type' => 'string', // object / string / simple
];
```

| 键 | 默认值 | 说明 |
| --- | --- | --- |
| `version` | `'v4'` | `make()` / `generate()` / `uuid()` 的默认版本 |
| `namespace` | `'dns'` | v3 / v5 命名空间：`dns`、`url`、`oid`、`x500` 或完整 UUID |
| `node` | `''` | v1 / v6 节点标识，留空自动获取 |
| `clock_seq` | `null` | v1 / v6 时钟序列，范围 `0 - 16383` |
| `return_type` | `'object'` | `generate()` 返回格式：`object`、`string`、`simple` |

非法配置在构造时即抛出 `InvalidArgumentException`。完整配置项说明见 [配置文档](https://initearth.github.io/think-uuid/guide/configuration.html)。

## 常用 API

```php
$uuid = app('uuid');

$uuid->v4();                                  // 生成指定版本，返回 UuidInterface
$uuid->v5('url', 'example.com');              // 指定命名空间与名称
$uuid->generate();                            // 按配置的 version 与 return_type 生成
$uuid->generate(UuidVersion::V7);             // 指定版本生成
$uuid->isValid('9b2c1f0e-...');               // 校验
$uuid->parse('9b2c1f0e-...');                 // 解析为 UuidInterface
```

更多用法与完整 API 签名见 [使用指南](https://initearth.github.io/think-uuid/guide/usage.html) 与 [API 参考](https://initearth.github.io/think-uuid/api/uuid.html)。

## 测试

```bash
composer install
composer test
```

## License

[MIT](LICENSE)
