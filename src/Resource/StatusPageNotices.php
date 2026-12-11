<?php

declare(strict_types=1);

namespace Centoculus\Resource;

use Centoculus\Model\StatusPageNotice;

/**
 * Notices on a status page: planned maintenance, information, incident reports.
 */
final class StatusPageNotices extends Resource
{
    /**
     * @param  array{kind: string, title: string, starts_at: string, body?: string|null, ends_at?: string|null}  $input
     */
    public function create(int $statusPageId, array $input): StatusPageNotice
    {
        return new StatusPageNotice((array) $this->client->data('POST', '/status-pages/'.self::id($statusPageId).'/notices', $input));
    }

    /**
     * @param  array<string, mixed>  $input
     */
    public function update(int $statusPageId, int $noticeId, array $input): StatusPageNotice
    {
        return new StatusPageNotice((array) $this->client->data('PUT', '/status-pages/'.self::id($statusPageId).'/notices/'.self::id($noticeId), $input));
    }

    public function delete(int $statusPageId, int $noticeId): void
    {
        $this->client->request('DELETE', '/status-pages/'.self::id($statusPageId).'/notices/'.self::id($noticeId));
    }
}
