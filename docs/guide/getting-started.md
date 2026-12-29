# 快速开始

## 环境要求

- PHP >= 8.3
- ThinkPHP >= 8.1
- ramsey/uuid >= 4.7

## 安装

```bash
composer require initearth/think-uuid
```

包通过 `extra.think.services` 声明服务，执行服务发现命令生成 `vendor/services.php`：

```bash
php think service:discover
```

如果项目未开启自动服务发现，可以在 `config/service.php` 中手动注册：

```php
return [
    \Initearth\ThinkUuid\Service::class,
];
```

## 生成第一个 UUID

```php
use Initearth\ThinkUuid\Facade\Uuid;

$id = Uuid::v7()->toString();
```

或者使用全局助手函数：

```php
$id = uuid('v7');
```

两者均返回标准 36 位带连字符字符串。若需要 `Ramsey\Uuid\UuidInterface` 对象以调用更多方法，请使用门面或容器实例。
