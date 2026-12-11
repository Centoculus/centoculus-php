<?php

declare(strict_types=1);

namespace Centoculus\Resource;

use Centoculus\Centoculus;

/**
 * Shared plumbing of the resource groups.
 */
abstract class Resource
{
    public function __construct(protected readonly Centoculus $client) {}

    protected static function id(string|int $id): string
    {
        return rawurlencode((string) $id);
    }

    /**
     * @param  array<string, mixed>  $values
     * @return array<string, mixed>
     */
    protected static function clean(array $values): array
    {
        return array_filter($values, fn ($value) => $value !== null);
    }
}
