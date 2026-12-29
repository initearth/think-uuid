<?php

declare(strict_types=1);

namespace Initearth\ThinkUuid\Tests;

use Initearth\ThinkUuid\Facade\Uuid as UuidFacade;
use Initearth\ThinkUuid\Service;
use Initearth\ThinkUuid\Uuid;
use Initearth\ThinkUuid\UuidVersion;
use PHPUnit\Framework\TestCase;
use Ramsey\Uuid\UuidInterface;
use think\App;

final class ServiceTest extends TestCase
{
    protected function createApp(array $userConfig = []): App
    {
        $app = new App();

        if ($userConfig !== []) {
            $app->config->set($userConfig, 'uuid');
        }

        $app->register(Service::class);

        return $app;
    }

    public function testServiceBindsSharedSingleton(): void
    {
        $app = $this->createApp();

        $fromAlias = $app->make('uuid');
        $fromClass = $app->make(Uuid::class);

        $this->assertInstanceOf(Uuid::class, $fromAlias);
        $this->assertSame($fromAlias, $fromClass);
        $this->assertSame('v4', $fromAlias->getConfig()['version']);
    }

    public function testServiceSupportsConstructorInjection(): void
    {
        $app = $this->createApp(['version' => 'v7']);

        $result = $app->invoke(function (Uuid $uuid): UuidInterface {
            return $uuid->generate();
        });

        $this->assertSame(7, $result->getVersion());
    }

    public function testUserConfigOverridesPackageDefault(): void
    {
        $app = $this->createApp(['version' => 'v7', 'namespace' => 'url']);

        $uuid = $app->make('uuid');

        $this->assertSame('v7', $uuid->getConfig()['version']);
        $this->assertSame('url', $uuid->getConfig()['namespace']);
        $this->assertSame('object', $uuid->getConfig()['return_type']);
        $this->assertSame('v7', $app->config->get('uuid.version'));
        $this->assertSame(7, $uuid->generate()->getVersion());
    }

    public function testHelperReturnsString(): void
    {
        $this->createApp(['return_type' => 'string']);

        $value = uuid('v4');

        $this->assertIsString($value);
        $this->assertMatchesRegularExpression('/^[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/', $value);
    }

    public function testHelperAcceptsEnumAndUsesConfiguredNamespace(): void
    {
        $this->createApp(['namespace' => 'url']);

        $this->assertSame(
            \Ramsey\Uuid\Uuid::uuid5(\Ramsey\Uuid\Uuid::fromString(\Ramsey\Uuid\Uuid::NAMESPACE_URL), 'foo')->toString(),
            uuid('v5', null, 'foo')
        );
        $this->assertSame(7, \Ramsey\Uuid\Uuid::fromString(uuid(UuidVersion::V7))->getVersion());
    }

    public function testFacadeResolvesFromContainer(): void
    {
        $app = $this->createApp();

        $uuid = UuidFacade::v4();

        $this->assertInstanceOf(UuidInterface::class, $uuid);
        $this->assertSame(4, $uuid->getVersion());
        $this->assertTrue(UuidFacade::isValid($uuid));
        $this->assertSame($app->make('uuid'), UuidFacade::instance());
    }
}
