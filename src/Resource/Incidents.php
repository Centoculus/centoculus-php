<?php

declare(strict_types=1);

namespace Centoculus\Resource;

use Centoculus\Model\Incident;
use Centoculus\Model\IncidentDetail;
use Centoculus\Page;

/**
 * Incidents: outages and warnings of monitors and servers (read-only).
 */
final class Incidents extends Resource
{
    /**
     * One page of the list.
     *
     * @param  array<string, scalar|null>  $query  filters, per_page, page
     * @return Page<Incident>
     */
    public function list(array $query = []): Page
    {
        return $this->client->page('/incidents', $query, fn (array $item) => new Incident($item));
    }

    /**
     * Every item over all pages.
     *
     * @param  array<string, scalar|null>  $query
     * @return iterable<int, Incident>
     */
    public function iterate(array $query = []): iterable
    {
        return $this->list($query);
    }

    /**
     * One incident with its timeline, probable cause and the deploys shortly before it began.
     */
    public function get(string|int $id): IncidentDetail
    {
        return new IncidentDetail((array) $this->client->data('GET', '/incidents/'.self::id($id)));
    }
}
