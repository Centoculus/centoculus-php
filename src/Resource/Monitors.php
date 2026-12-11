<?php

declare(strict_types=1);

namespace Centoculus\Resource;

use Centoculus\Model\Monitor;
use Centoculus\Page;

/**
 * Monitors: websites, APIs, ports, DNS, certificates, heartbeats …
 */
final class Monitors extends Resource
{
    /**
     * One page of the list.
     *
     * @param  array<string, scalar|null>  $query  filters, per_page, page
     * @return Page<Monitor>
     */
    public function list(array $query = []): Page
    {
        return $this->client->page('/monitors', $query, fn (array $item) => new Monitor($item));
    }

    /**
     * Every item over all pages.
     *
     * @param  array<string, scalar|null>  $query
     * @return iterable<int, Monitor>
     */
    public function iterate(array $query = []): iterable
    {
        return $this->list($query);
    }

    public function get(string|int $id): Monitor
    {
        return new Monitor((array) $this->client->data('GET', '/monitors/'.self::id($id)));
    }

    /**
     * @param  array<string, mixed>  $input
     */
    public function create(array $input): Monitor
    {
        return new Monitor((array) $this->client->data('POST', '/monitors', $input));
    }

    /**
     * @param  array<string, mixed>  $input
     */
    public function update(string|int $id, array $input): Monitor
    {
        return new Monitor((array) $this->client->data('PUT', '/monitors/'.self::id($id), $input));
    }

    public function delete(string|int $id): void
    {
        $this->client->request('DELETE', '/monitors/'.self::id($id));
    }

    /**
     * Pauses checks and alerts; $duration "1h", "2h", "4h", "24h" or "manual" (until resumed).
     */
    public function pause(string $id, ?string $duration = null): Monitor
    {
        return new Monitor((array) $this->client->data('POST', '/monitors/'.self::id($id).'/pause', self::clean(['duration' => $duration])));
    }

    public function resume(string $id): Monitor
    {
        return new Monitor((array) $this->client->data('POST', '/monitors/'.self::id($id).'/resume', []));
    }
}
