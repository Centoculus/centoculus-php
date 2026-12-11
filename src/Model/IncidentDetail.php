<?php

/**
 * Generated from openapi/centoculus.json by bin/generate.php. Do not edit by hand.
 */

declare(strict_types=1);

namespace Centoculus\Model;

/**
 * IncidentDetail
 */
final class IncidentDetail extends Model
{
    /** @var int|null */
    public readonly ?int $id;

    /** @var string|null */
    public readonly ?string $monitorId;

    /** @var string|null Name of the monitor or, for a server incident, of the server. */
    public readonly ?string $monitorName;

    /** @var string|null */
    public readonly ?string $serverId;

    /** @var string|null */
    public readonly ?string $subjectType;

    /** @var string|null */
    public readonly ?string $problem;

    /** @var string|null */
    public readonly ?string $startedAt;

    /** @var string|null */
    public readonly ?string $resolvedAt;

    /** @var int|null */
    public readonly ?int $durationSeconds;

    /** @var string|null */
    public readonly ?string $severity;

    /** @var string|null */
    public readonly ?string $cause;

    /** @var string|null Servers: the sentence of the alert ("… is running out of memory and swap") and what to do. */
    public readonly ?string $summary;

    /** @var string|null A change our own installation or fix caused says so instead. */
    public readonly ?string $advice;

    /** @var int|null Number in the alert lexicon (help page → "Alerts explained"). */
    public readonly ?int $alertNumber;

    /** @var string|null */
    public readonly ?string $alertMore;

    /** @var bool|null A changed file (password, users, sudo, SSH) or kernel is a notice, not a fault: "Notice #213". */
    public readonly ?bool $notice;

    /** @var bool|null Something really was down; false for a warning (high load, disk filling up, certificate …): "lasted", not "outage" (#108). */
    public readonly ?bool $outage;

    /** @var string|null */
    public readonly ?string $alertLabel;

    /** @var string|null */
    public readonly ?string $alertLink;

    /** @var list<string>|null Location codes that saw the problem. */
    public readonly ?array $affectedLocations;

    /** @var string|null "ipv4" or "ipv6" when the incident is about one address family (#114), else null. */
    public readonly ?string $ipFamily;

    /** @var array<string, mixed>|null Muted by the customer (#124): since when, until when (null: until it is resolved) and by whom; null when it is not. */
    public readonly ?array $muted;

    /** @var array<string, mixed>|null The fix that worked on it, for the course "detected → quick fix started → fixed". */
    public readonly ?array $fix;

    /** @var string|null Why the monitor failed, as kept with the incident (#77); a slow answer while it lasts. */
    public readonly ?string $failureReason;

    /** @var list<array<string, mixed>>|null The reason changed while it was open (keyword missing, then no answer): each with its time. */
    public readonly ?array $failureChanges;

    /** @var bool|null The website runs but turns our check away: a warning with its own hint, not an outage (#79). */
    public readonly ?bool $turnedAway;

    /** @var string|null */
    public readonly ?string $monitorTarget;

    /** @var string|null The probable cause in plain words (#127): what it means, the likely reasons, what to do. */
    public readonly ?string $explanation;

    /** @var bool|null Whoever may pause the monitor or server may mute its incidents (also through a share). */
    public readonly ?bool $canMute;

    /** @var list<mixed>|null */
    public readonly ?array $deployments;

    /** @var list<array<string, mixed>>|null Newest first: what happened last (resolved?) is seen first. */
    public readonly ?array $timeline;

    /**
     * @param  array<string, mixed>  $data
     */
    public function __construct(array $data)
    {
        parent::__construct($data);
        $this->id = self::int($data, 'id');
        $this->monitorId = self::string($data, 'monitor_id');
        $this->monitorName = self::string($data, 'monitor_name');
        $this->serverId = self::string($data, 'server_id');
        $this->subjectType = self::string($data, 'subject_type');
        $this->problem = self::string($data, 'problem');
        $this->startedAt = self::string($data, 'started_at');
        $this->resolvedAt = self::string($data, 'resolved_at');
        $this->durationSeconds = self::int($data, 'duration_seconds');
        $this->severity = self::string($data, 'severity');
        $this->cause = self::string($data, 'cause');
        $this->summary = self::string($data, 'summary');
        $this->advice = self::string($data, 'advice');
        $this->alertNumber = self::int($data, 'alert_number');
        $this->alertMore = self::string($data, 'alert_more');
        $this->notice = self::bool($data, 'notice');
        $this->outage = self::bool($data, 'outage');
        $this->alertLabel = self::string($data, 'alert_label');
        $this->alertLink = self::string($data, 'alert_link');
        $this->affectedLocations = self::array($data, 'affected_locations');
        $this->ipFamily = self::string($data, 'ip_family');
        $this->muted = self::array($data, 'muted');
        $this->fix = self::array($data, 'fix');
        $this->failureReason = self::string($data, 'failure_reason');
        $this->failureChanges = self::array($data, 'failure_changes');
        $this->turnedAway = self::bool($data, 'turned_away');
        $this->monitorTarget = self::string($data, 'monitor_target');
        $this->explanation = self::string($data, 'explanation');
        $this->canMute = self::bool($data, 'can_mute');
        $this->deployments = self::array($data, 'deployments');
        $this->timeline = self::array($data, 'timeline');
    }
}
