<?php

declare(strict_types=1);

namespace Centoculus\Model;

use ArrayAccess;
use JsonSerializable;
use LogicException;

/**
 * Base of the generated models: typed properties for the documented fields,
 * and the whole answer as array (also fields added after the SDK version)
 * through `$model['field']` and toArray().
 *
 * @implements ArrayAccess<string, mixed>
 */
abstract class Model implements ArrayAccess, JsonSerializable
{
    /**
     * @param  array<string, mixed>  $raw
     */
    public function __construct(private readonly array $raw) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function from(array $data): static
    {
        return new static($data);
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return $this->raw;
    }

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return $this->raw;
    }

    public function offsetExists(mixed $offset): bool
    {
        return array_key_exists((string) $offset, $this->raw);
    }

    public function offsetGet(mixed $offset): mixed
    {
        return $this->raw[(string) $offset] ?? null;
    }

    public function offsetSet(mixed $offset, mixed $value): never
    {
        throw new LogicException('Centoculus models are read-only.');
    }

    public function offsetUnset(mixed $offset): never
    {
        throw new LogicException('Centoculus models are read-only.');
    }

    /** @param array<string, mixed> $data */
    protected static function string(array $data, string $key): ?string
    {
        return isset($data[$key]) && is_scalar($data[$key]) ? (string) $data[$key] : null;
    }

    /** @param array<string, mixed> $data */
    protected static function int(array $data, string $key): ?int
    {
        return isset($data[$key]) && is_numeric($data[$key]) ? (int) $data[$key] : null;
    }

    /** @param array<string, mixed> $data */
    protected static function float(array $data, string $key): ?float
    {
        return isset($data[$key]) && is_numeric($data[$key]) ? (float) $data[$key] : null;
    }

    /** @param array<string, mixed> $data */
    protected static function bool(array $data, string $key): ?bool
    {
        return isset($data[$key]) ? (bool) $data[$key] : null;
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<array-key, mixed>|null
     */
    protected static function array(array $data, string $key): ?array
    {
        return isset($data[$key]) && is_array($data[$key]) ? $data[$key] : null;
    }
}
