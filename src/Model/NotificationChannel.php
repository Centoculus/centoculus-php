<?php

/**
 * Generated from openapi/centoculus.json by bin/generate.php. Do not edit by hand.
 */

declare(strict_types=1);

namespace Centoculus\Model;

/**
 * NotificationChannel
 */
final class NotificationChannel extends Model
{
    /** @var int|null */
    public readonly ?int $id;

    /** @var int|null */
    public readonly ?int $customerId;

    /** @var mixed */
    public readonly mixed $type;

    /** @var string|null */
    public readonly ?string $name;

    /** @var string|null Always an object: an empty PHP array would be a JSON list and break the phone app. */
    public readonly ?string $config;

    /** @var list<array<string, mixed>>|null */
    public readonly ?array $quietHours;

    /** @var list<array<string, mixed>>|null Duty times: outside them alerts wait for the next duty (#145). */
    public readonly ?array $onCall;

    /** @var int|null */
    public readonly ?int $escalationDelayMinutes;

    /** @var list<string>|null */
    public readonly ?array $events;

    /** @var bool|null */
    public readonly ?bool $allEvents;

    /** @var bool|null Older app versions read this instead of "events". */
    public readonly ?bool $notifyRecovery;

    /** @var bool|null */
    public readonly ?bool $isActive;

    /** @var bool|null E-mail: alerts go out only after the address was confirmed by link. */
    public readonly ?bool $confirmed;

    /** @var array<string, mixed>|null Push: whose devices it reaches and how many there are. */
    public readonly ?array $devices;

    /** @var array<string, mixed>|null SMS and calls: whether the number is confirmed, else the code and the number to call (#phone check). */
    public readonly ?array $phone;

    /** @var array<string, mixed>|null A person without a login (#145): invited, confirmed or unsubscribed; who added him and when. */
    public readonly ?array $recipient;

    /** @var list<string>|null */
    public readonly ?array $monitorIds;

    /** @var list<array<string, mixed>>|null */
    public readonly ?array $serverIds;

    /** @var list<array<string, mixed>>|null Switched off for exactly these (on the page of the monitor or server). */
    public readonly ?array $mutedMonitorIds;

    /** @var list<array<string, mixed>>|null */
    public readonly ?array $mutedServerIds;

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
        $this->customerId = self::int($data, 'customer_id');
        $this->type = $data['type'] ?? null;
        $this->name = self::string($data, 'name');
        $this->config = self::string($data, 'config');
        $this->quietHours = self::array($data, 'quiet_hours');
        $this->onCall = self::array($data, 'on_call');
        $this->escalationDelayMinutes = self::int($data, 'escalation_delay_minutes');
        $this->events = self::array($data, 'events');
        $this->allEvents = self::bool($data, 'all_events');
        $this->notifyRecovery = self::bool($data, 'notify_recovery');
        $this->isActive = self::bool($data, 'is_active');
        $this->confirmed = self::bool($data, 'confirmed');
        $this->devices = self::array($data, 'devices');
        $this->phone = self::array($data, 'phone');
        $this->recipient = self::array($data, 'recipient');
        $this->monitorIds = self::array($data, 'monitor_ids');
        $this->serverIds = self::array($data, 'server_ids');
        $this->mutedMonitorIds = self::array($data, 'muted_monitor_ids');
        $this->mutedServerIds = self::array($data, 'muted_server_ids');
        $this->createdAt = self::string($data, 'created_at');
        $this->updatedAt = self::string($data, 'updated_at');
    }
}
