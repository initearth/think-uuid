<?php

declare(strict_types=1);

namespace Initearth\ThinkUuid;

use DateTimeInterface;
use InvalidArgumentException;
use Ramsey\Uuid\Type\Hexadecimal;
use Ramsey\Uuid\Uuid as RamseyUuid;
use Ramsey\Uuid\UuidFactory;
use Ramsey\Uuid\UuidInterface;

/**
 * ThinkPHP 8 UUID 生成器，默认配置取自 config/uuid.php。
 */
final readonly class Uuid
{
    /** 预定义命名空间 */
    public const array NAMESPACES = [
        'dns'  => RamseyUuid::NAMESPACE_DNS,
        'url'  => RamseyUuid::NAMESPACE_URL,
        'oid'  => RamseyUuid::NAMESPACE_OID,
        'x500' => RamseyUuid::NAMESPACE_X500,
    ];

    private const int MAX_CLOCK_SEQ = 0x3fff;

    /** @var array<string, mixed> */
    private array $config;

    private UuidFactory $factory;

    /**
     * @param array<string, mixed> $config  覆盖默认配置
     * @param UuidFactory|null     $factory 自定义 ramsey/uuid 工厂
     */
    public function __construct(array $config = [], ?UuidFactory $factory = null)
    {
        $this->config  = array_merge(require dirname(__DIR__) . '/config/uuid.php', $config);
        $this->factory = $factory ?? new UuidFactory();

        $this->validateConfig();
    }

    public function v1(?string $node = null, ?int $clockSeq = null): UuidInterface
    {
        return $this->factory->uuid1(
            $this->nodeHex($node),
            $this->normalizeClockSeq($clockSeq)
        );
    }

    public function v3(string|UuidInterface|null $namespace, string $name): UuidInterface
    {
        return $this->factory->uuid3($this->namespace($namespace), $name);
    }

    public function v4(): UuidInterface
    {
        return $this->factory->uuid4();
    }

    public function v5(string|UuidInterface|null $namespace, string $name): UuidInterface
    {
        return $this->factory->uuid5($this->namespace($namespace), $name);
    }

    public function v6(?string $node = null, ?int $clockSeq = null): UuidInterface
    {
        $node = $this->nodeHex($node);

        return $this->factory->uuid6(
            $node !== null ? new Hexadecimal($node) : null,
            $this->normalizeClockSeq($clockSeq)
        );
    }

    public function v7(?DateTimeInterface $time = null): UuidInterface
    {
        return $this->factory->uuid7($time);
    }

    public function v8(string $bytes): UuidInterface
    {
        if (strlen($bytes) === 32 && ctype_xdigit($bytes)) {
            $bytes = (string) hex2bin($bytes);
        }

        return strlen($bytes) === 16
            ? $this->factory->uuid8($bytes)
            : throw new InvalidArgumentException('v8 的字节内容必须为 16 字节二进制数据或 32 位十六进制字符串');
    }

    public function make(UuidVersion|int|string|null $version = null, mixed ...$arguments): UuidInterface
    {
        return match (UuidVersion::fromInput($version, $this->version())) {
            UuidVersion::V1 => $this->v1(...$arguments),
            UuidVersion::V3 => $this->v3(...$arguments),
            UuidVersion::V4 => $this->v4(),
            UuidVersion::V5 => $this->v5(...$arguments),
            UuidVersion::V6 => $this->v6(...$arguments),
            UuidVersion::V7 => $this->v7(...$arguments),
            UuidVersion::V8 => $this->v8(...$arguments),
        };
    }

    public function generate(UuidVersion|int|string|null $version = null, mixed ...$arguments): UuidInterface|string
    {
        return $this->format()->format($this->make($version, ...$arguments));
    }

    public function parse(UuidInterface|string $value): UuidInterface
    {
        return $value instanceof UuidInterface
            ? $value
            : $this->factory->fromString($value);
    }

    public function isValid(mixed $value): bool
    {
        return $value instanceof UuidInterface
            || (is_string($value) && $this->factory->getValidator()->validate($value));
    }

    public function namespace(string|UuidInterface|null $namespace = null): UuidInterface
    {
        if ($namespace instanceof UuidInterface) {
            return $namespace;
        }

        $namespace = $namespace !== null && $namespace !== ''
            ? $namespace
            : $this->configString('namespace');

        $key = strtolower($namespace);

        if (isset(self::NAMESPACES[$key])) {
            return $this->factory->fromString(self::NAMESPACES[$key]);
        }

        if (!$this->isValid($namespace)) {
            throw new InvalidArgumentException(sprintf('无效的 UUID 命名空间：%s', $namespace));
        }

        return $this->factory->fromString($namespace);
    }

    public function getFactory(): UuidFactory
    {
        return $this->factory;
    }

    /** @return array<string, mixed> */
    public function getConfig(): array
    {
        return $this->config;
    }

    private function validateConfig(): void
    {
        $this->version();
        $this->format();
        $this->clockSeq();
        $this->namespace();
    }

    private function version(): UuidVersion
    {
        return UuidVersion::fromInput($this->config['version'] ?? null);
    }

    private function format(): UuidFormat
    {
        return UuidFormat::fromConfig($this->config['return_type'] ?? null);
    }

    private function normalizeClockSeq(?int $clockSeq): ?int
    {
        if ($clockSeq === null) {
            return $this->clockSeq();
        }

        if ($clockSeq < 0 || $clockSeq > self::MAX_CLOCK_SEQ) {
            throw new InvalidArgumentException('clock_seq 必须是 0 - 16383 之间的整数');
        }

        return $clockSeq;
    }

    private function clockSeq(): ?int
    {
        $value = $this->config['clock_seq'] ?? null;

        if ($value === null || $value === '') {
            return null;
        }

        if (!is_int($value) && !(is_string($value) && ctype_digit($value))) {
            throw new InvalidArgumentException('clock_seq 必须是 0 - 16383 之间的整数');
        }

        return $this->normalizeClockSeq((int) $value);
    }

    private function nodeHex(?string $node): ?string
    {
        $node = preg_replace('/[:\-\s]/', '', $node ?? $this->configString('node')) ?? '';

        if ($node === '') {
            return null;
        }

        if (!ctype_xdigit($node) || strlen($node) > 12) {
            throw new InvalidArgumentException(sprintf('无效的节点标识：%s', $node));
        }

        return str_pad(strtolower($node), 12, '0', STR_PAD_LEFT);
    }

    private function configString(string $key, string $default = ''): string
    {
        $value = $this->config[$key] ?? $default;

        return is_scalar($value) ? (string) $value : $default;
    }
}
