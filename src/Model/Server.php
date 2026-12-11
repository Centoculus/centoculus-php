<?php

/**
 * Generated from openapi/centoculus.json by bin/generate.php. Do not edit by hand.
 */

declare(strict_types=1);

namespace Centoculus\Model;

/**
 * A server watched by the Centoculus agent.
 */
final class Server extends Model
{
    /** @var string|null */
    public readonly ?string $id;

    /** @var int|null */
    public readonly ?int $customerId;

    /** @var string|null */
    public readonly ?string $name;

    /** @var string|null pending, online, offline, paused … */
    public readonly ?string $status;

    /** @var bool|null */
    public readonly ?bool $isPaused;

    /** @var string|null */
    public readonly ?string $pausedUntil;

    /** @var string|null */
    public readonly ?string $lastSeenAt;

    /** @var int|null */
    public readonly ?int $openIncidents;

    /** @var int|null */
    public readonly ?int $groupId;

    /** @var string|null */
    public readonly ?string $createdAt;

    /**
     * @param  array<string, mixed>  $data
     */
    public function __construct(array $data)
    {
        parent::__construct($data);
        $this->id = self::string($data, 'id');
        $this->customerId = self::int($data, 'customer_id');
        $this->name = self::string($data, 'name');
        $this->status = self::string($data, 'status');
        $this->isPaused = self::bool($data, 'is_paused');
        $this->pausedUntil = self::string($data, 'paused_until');
        $this->lastSeenAt = self::string($data, 'last_seen_at');
        $this->openIncidents = self::int($data, 'open_incidents');
        $this->groupId = self::int($data, 'group_id');
        $this->createdAt = self::string($data, 'created_at');
    }
}
