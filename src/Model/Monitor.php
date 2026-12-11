<?php

/**
 * Generated from openapi/centoculus.json by bin/generate.php. Do not edit by hand.
 */

declare(strict_types=1);

namespace Centoculus\Model;

/**
 * A monitor. Lists with lean=1 return only id, name, type, target, status and the pause fields.
 */
final class Monitor extends Model
{
    /** @var string|null */
    public readonly ?string $id;

    /** @var int|null */
    public readonly ?int $customerId;

    /** @var string|null */
    public readonly ?string $name;

    /** @var string|null */
    public readonly ?string $type;

    /** @var string|null */
    public readonly ?string $typeName;

    /** @var string|null Address, host or, for heartbeats, the URL to call. */
    public readonly ?string $target;

    /** @var int|null */
    public readonly ?int $intervalSeconds;

    /** @var array<string, mixed>|null Type-specific options (GET /check-types lists them). */
    public readonly ?array $options;

    /** @var list<string>|null */
    public readonly ?array $locationCodes;

    /** @var string|null */
    public readonly ?string $primaryLocation;

    /** @var int|null */
    public readonly ?int $confirmLocations;

    /** @var int|null */
    public readonly ?int $confirmChecks;

    /** @var string|null */
    public readonly ?string $status;

    /** @var bool|null */
    public readonly ?bool $isPaused;

    /** @var string|null */
    public readonly ?string $pausedUntil;

    /** @var bool|null */
    public readonly ?bool $pausedByPlan;

    /** @var string|null */
    public readonly ?string $failureReason;

    /** @var string|null */
    public readonly ?string $lastCheckedAt;

    /** @var int|null */
    public readonly ?int $groupId;

    /**
     * @param  array<string, mixed>  $data
     */
    public function __construct(array $data)
    {
        parent::__construct($data);
        $this->id = self::string($data, 'id');
        $this->customerId = self::int($data, 'customer_id');
        $this->name = self::string($data, 'name');
        $this->type = self::string($data, 'type');
        $this->typeName = self::string($data, 'type_name');
        $this->target = self::string($data, 'target');
        $this->intervalSeconds = self::int($data, 'interval_seconds');
        $this->options = self::array($data, 'options');
        $this->locationCodes = self::array($data, 'location_codes');
        $this->primaryLocation = self::string($data, 'primary_location');
        $this->confirmLocations = self::int($data, 'confirm_locations');
        $this->confirmChecks = self::int($data, 'confirm_checks');
        $this->status = self::string($data, 'status');
        $this->isPaused = self::bool($data, 'is_paused');
        $this->pausedUntil = self::string($data, 'paused_until');
        $this->pausedByPlan = self::bool($data, 'paused_by_plan');
        $this->failureReason = self::string($data, 'failure_reason');
        $this->lastCheckedAt = self::string($data, 'last_checked_at');
        $this->groupId = self::int($data, 'group_id');
    }
}
