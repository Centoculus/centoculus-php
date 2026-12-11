<?php

declare(strict_types=1);

namespace Centoculus\Resource;

use Centoculus\Centoculus;
use Centoculus\Model\StatusPage;
use Centoculus\Page;

/**
 * Public status pages; notices (maintenance, information) through $statusPages->notices.
 */
final class StatusPages extends Resource
{
    public readonly StatusPageNotices $notices;

    public function __construct(Centoculus $client)
    {
        parent::__construct($client);
        $this->notices = new StatusPageNotices($client);
    }

    /**
     * One page of the list.
     *
     * @param  array<string, scalar|null>  $query  filters, per_page, page
     * @return Page<StatusPage>
     */
    public function list(array $query = []): Page
    {
        return $this->client->page('/status-pages', $query, fn (array $item) => new StatusPage($item));
    }

    /**
     * Every item over all pages.
     *
     * @param  array<string, scalar|null>  $query
     * @return iterable<int, StatusPage>
     */
    public function iterate(array $query = []): iterable
    {
        return $this->list($query);
    }

    public function get(string|int $id): StatusPage
    {
        return new StatusPage((array) $this->client->data('GET', '/status-pages/'.self::id($id)));
    }

    /**
     * @param  array<string, mixed>  $input
     */
    public function create(array $input): StatusPage
    {
        return new StatusPage((array) $this->client->data('POST', '/status-pages', $input));
    }

    /**
     * @param  array<string, mixed>  $input
     */
    public function update(string|int $id, array $input): StatusPage
    {
        return new StatusPage((array) $this->client->data('PUT', '/status-pages/'.self::id($id), $input));
    }

    public function delete(string|int $id): void
    {
        $this->client->request('DELETE', '/status-pages/'.self::id($id));
    }}
