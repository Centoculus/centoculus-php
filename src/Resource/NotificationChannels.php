<?php

declare(strict_types=1);

namespace Centoculus\Resource;

use Centoculus\Model\NotificationChannel;
use Centoculus\Page;

/**
 * Where alerts go: e-mail, Slack, Teams, Telegram, webhooks, SMS …
 */
final class NotificationChannels extends Resource
{
    /**
     * One page of the list.
     *
     * @param  array<string, scalar|null>  $query  filters, per_page, page
     * @return Page<NotificationChannel>
     */
    public function list(array $query = []): Page
    {
        return $this->client->page('/notification-channels', $query, fn (array $item) => new NotificationChannel($item));
    }

    /**
     * Every item over all pages.
     *
     * @param  array<string, scalar|null>  $query
     * @return iterable<int, NotificationChannel>
     */
    public function iterate(array $query = []): iterable
    {
        return $this->list($query);
    }

    public function get(string|int $id): NotificationChannel
    {
        return new NotificationChannel((array) $this->client->data('GET', '/notification-channels/'.self::id($id)));
    }

    /**
     * @param  array<string, mixed>  $input
     */
    public function create(array $input): NotificationChannel
    {
        return new NotificationChannel((array) $this->client->data('POST', '/notification-channels', $input));
    }

    /**
     * @param  array<string, mixed>  $input
     */
    public function update(string|int $id, array $input): NotificationChannel
    {
        return new NotificationChannel((array) $this->client->data('PUT', '/notification-channels/'.self::id($id), $input));
    }

    public function delete(string|int $id): void
    {
        $this->client->request('DELETE', '/notification-channels/'.self::id($id));
    }

    /**
     * Sends a test message through the channel.
     */
    public function test(int $id, ?string $event = null): mixed
    {
        return $this->client->request('POST', '/notification-channels/'.self::id($id).'/test', [], self::clean(['event' => $event]));
    }
}
