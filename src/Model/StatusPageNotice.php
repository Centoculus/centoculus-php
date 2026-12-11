<?php

/**
 * Generated from openapi/centoculus.json by bin/generate.php. Do not edit by hand.
 */

declare(strict_types=1);

namespace Centoculus\Model;

/**
 * StatusPageNotice
 */
final class StatusPageNotice extends Model
{
    /** @var int|null */
    public readonly ?int $id;

    /** @var int|null */
    public readonly ?int $statusPageId;

    /** @var string|null */
    public readonly ?string $kind;

    /** @var string|null */
    public readonly ?string $title;

    /** @var string|null */
    public readonly ?string $body;

    /** @var string|null */
    public readonly ?string $startsAt;

    /** @var string|null */
    public readonly ?string $endsAt;

    /** @var string|null */
    public readonly ?string $createdAt;

    /** @var string|null */
    public readonly ?string $updatedAt;

    /**
     * @param  array<string, mixed>  $data
     */
    public function __construct(array $data)
    {
        parent::__construct($data);
        $this->id = self::int($data, 'id');
        $this->statusPageId = self::int($data, 'status_page_id');
        $this->kind = self::string($data, 'kind');
        $this->title = self::string($data, 'title');
        $this->body = self::string($data, 'body');
        $this->startsAt = self::string($data, 'starts_at');
        $this->endsAt = self::string($data, 'ends_at');
        $this->createdAt = self::string($data, 'created_at');
        $this->updatedAt = self::string($data, 'updated_at');
    }
}
