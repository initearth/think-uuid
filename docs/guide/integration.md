# ThinkPHP 8 集成

## 服务绑定

`Initearth\ThinkUuid\Service` 使用 ThinkPHP 8 的 `$bind` 属性注册容器别名，并在 `register()` 中合并默认配置：

```php
final class Service extends ThinkService
{
    public array $bind = [
        'uuid' => Uuid::class,
    ];

    public function register(): void
    {
        $config = array_merge(
            require dirname(__DIR__) . '/config/uuid.php',
            (array) $this->app->config->get('uuid', [])
        );

        $this->app->config->set($config, 'uuid');
        $this->app->bind(Uuid::class, static fn (): Uuid => new Uuid($config));
    }
}
```

因此以下方式获取的是同一个容器单例：

```php
app('uuid');
app(\Initearth\ThinkUuid\Uuid::class);
\Initearth\ThinkUuid\Facade\Uuid::instance();
```

## 构造函数依赖注入

可以直接在控制器或服务类中注入 `Uuid`：

```php
use Initearth\ThinkUuid\Uuid;

class OrderService
{
    public function __construct(private Uuid $uuid)
    {
    }

    public function create(): string
    {
        return $this->uuid->v7()->toString();
    }
}
```

## 门面

门面类位于 `Initearth\ThinkUuid\Facade\Uuid`，与 ThinkPHP 8 内置门面命名空间风格一致：

```php
use Initearth\ThinkUuid\Facade\Uuid;

$id = Uuid::v4()->toString();
```

门面通过容器标识 `'uuid'` 解析，因此应用重新绑定 `'uuid'` 后门面调用会自动跟随。

## 助手函数

全局函数 `uuid()` 由 Composer `files` 自动加载，直接经容器解析：

```php
uuid();                        // 默认版本，返回字符串
uuid(UuidVersion::V7);         // 传入枚举
uuid('v5', null, 'example.com');
```
