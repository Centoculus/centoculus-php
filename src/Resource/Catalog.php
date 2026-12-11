<?php

declare(strict_types=1);

namespace Centoculus\Resource;

use Centoculus\Model\Location;

/**
 * What can be chosen: check locations and monitor types.
 */
final class Catalog extends Resource
{
    /**
     * @return list<Location>
     */
    public function locations(): array
    {
        return array_values(array_map(fn (array $item) => new Location($item), (array) $this->client->data('GET', '/locations')));
    }

    /**
     * @return array<string, mixed>
     */
    public function checkTypes(): array
    {
        return (array) $this->client->data('GET', '/check-types');
    }
}
