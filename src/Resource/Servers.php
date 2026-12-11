<?php

declare(strict_types=1);

namespace Centoculus\Resource;

use Centoculus\Model\Server;
use Centoculus\Page;

/**
 * Servers watched by the Centoculus agent.
 */
final class Servers extends Resource
{
    /**
     * One page of the list.
     *
     * @param  array<string, scalar|null>  $query  filters, per_page, page
     * @return Page<Server>
     */
    public function list(array $query = []): Page
    {
        return $this->client->page('/servers', $query, fn (array $item) => new Server($item));
    }

    /**
     * Every item over all pages.
     *
     * @param  array<string, scalar|null>  $query
     * @return iterable<int, Server>
     */
    public function iterate(array $query = []): iterable
    {
        return $this->list($query);
    }

    public function get(string|int $id): Server
    {
        return new Server((array) $this->client->data('GET', '/servers/'.self::id($id)));
    }

    /**
     * @param  array<string, mixed>  $input
     */
    public function create(array $input): Server
    {
        return new Server((array) $this->client->data('POST', '/servers', $input));
    }

    /**
     * @param  array<string, mixed>  $input
     */
    public function update(string|int $id, array $input): Server
    {
        return new Server((array) $this->client->data('PUT', '/servers/'.self::id($id), $input));
    }

    public function delete(string|int $id): void
    {
        $this->client->request('DELETE', '/servers/'.self::id($id));
    }

    /**
     * Pauses checks and alerts; $duration "1h", "2h", "4h", "24h" or "manual" (until resumed).
     */
    public function pause(string $id, ?string $duration = null): Server
    {
        return new Server((array) $this->client->data('POST', '/servers/'.self::id($id).'/pause', self::clean(['duration' => $duration])));
    }

    public function resume(string $id): Server
    {
        return new Server((array) $this->client->data('POST', '/servers/'.self::id($id).'/resume', []));
    }
}
