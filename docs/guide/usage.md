# 基本用法

## 生成各版本 UUID

```php
use Initearth\ThinkUuid\Facade\Uuid;

Uuid::v1();                                  // 时间 + 节点
Uuid::v3(null, 'example.com');               // MD5 + 命名空间（默认 dns）
Uuid::v4();                                  // 随机 UUID
Uuid::v5('url', 'example.com');              // SHA1 + 指定命名空间
Uuid::v6();                                  // 可排序时间
Uuid::v7();                                  // Unix 时间戳有序
Uuid::v8('00112233445566778899aabbccddeeff'); // 自定义 16 字节或 32 位十六进制
```

v8 接受 16 字节二进制数据，或 32 位十六进制字符串（大小写均可）。

## 按配置生成

```php
$uuid = app('uuid');

$uuid->generate();                    // 使用配置的 version 与 return_type
$uuid->generate('v7');                // 指定版本
$uuid->generate(UuidVersion::V7);     // 传入枚举
$uuid->generate('v5', null, 'foo');   // 透传版本方法参数

$object = $uuid->make('v4');          // 始终返回 UuidInterface
```

`return_type` 为 `object` 返回 `UuidInterface`，`string` 返回 36 位带连字符字符串，`simple` 返回 32 位小写十六进制字符串。助手函数 `uuid()` 始终返回字符串，不受 `return_type` 影响。

## 解析与校验

```php
$uuid = app('uuid');

$uuid->isValid('9b2c1f0e-...'); // bool
$uuid->parse('9b2c1f0e-...');   // UuidInterface
$uuid->parse($uuidObject);      // 原样返回
$uuid->namespace('url');        // 获取预定义命名空间 UuidInterface
```

## 作为数据库主键

v7 按时间戳排序，索引友好，适合作为 MySQL、PostgreSQL 主键：

- `char(36)`：存储 `Uuid::v7()->toString()`
- `char(32)`：存储 `Uuid::v4()->getHex()->toString()`
- `binary(16)`：存储 `Uuid::v7()->getBytes()`

## 版本选择建议

| 版本 | 生成依据 | 适用场景 |
| --- | --- | --- |
| v1 | 时间 + MAC 地址 | 需要时间有序，且可接受暴露节点信息 |
| v3 | MD5(命名空间 + 名称) | 名称稳定生成，安全性要求不高 |
| v4 | 随机数 | 通用场景 |
| v5 | SHA1(命名空间 + 名称) | 名称稳定生成，安全性高于 v3 |
| v6 | 可排序时间 | 时间有序且兼容 v1 结构 |
| v7 | Unix 时间戳 + 随机数 | 数据库主键、日志 ID |
| v8 | 自定义字节 | 自定义实现 |
