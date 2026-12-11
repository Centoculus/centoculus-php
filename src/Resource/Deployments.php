<?php

declare(strict_types=1);

namespace Centoculus\Resource;

use Centoculus\Model\Deployment;
use Centoculus\Page;

/**
 * Deploy markers: incidents that begin shortly after show "Deploy v2.4.1 at 14:02".
 */
final class Deployments extends Resource
{
    /**
     * One page of the list.
     *
     * @param  array<string, scalar|null>  $query  filters, per_page, page
     * @return Page<Deployment>
     */
    public function list(array $query = []): Page
    {
        return $this->client->page('/deployments', $query, fn (array $item) => new Deployment($item));
    }

    /**
     * Every item over all pages.
     *
     * @param  array<string, scalar|null>  $query
     * @return iterable<int, Deployment>
     */
    public function iterate(array $query = []): iterable
    {
        return $this->list($query);
    }

    public function get(string|int $id): Deployment
    {
        return new Deployment((array) $this->client->data('GET', '/deployments/'.self::id($id)));
    }

    /**
     * Reports a deploy. Only "version" is required; further: service, environment, commit, url,
     * description, deployed_at, monitor_id, server_id, customer_id.
     *
     * @param  array<string, mixed>  $input
     */
    public function create(array $input): Deployment
    {
        return new Deployment((array) $this->client->data('POST', '/deployments', self::clean($input)));
    }

    public function delete(string $id): void
    {
        $this->client->request('DELETE', '/deployments/'.self::id($id));
    }
}
