<?php

/**
 * Generated from openapi/centoculus.json by bin/generate.php. Do not edit by hand.
 */

declare(strict_types=1);

namespace Centoculus\Model;

/**
 * StatusPage
 */
final class StatusPage extends Model
{
    /** @var int|null */
    public readonly ?int $id;

    /** @var int|null */
    public readonly ?int $customerId;

    /** @var string|null */
    public readonly ?string $slug;

    /** @var string|null */
    public readonly ?string $title;

    /** @var string|null */
    public readonly ?string $description;

    /** @var string|null */
    public readonly ?string $logoUrl;

    /** @var string|null */
    public readonly ?string $customDomain;

    /** @var bool|null */
    public readonly ?bool $isPublic;

    /** @var bool|null Search engines may list the page (the owner's switch; it counts only where the plan includes "status_search"). */
    public readonly ?bool $indexing;

    /** @var bool|null "Monitoring by …" in the footer (the owner's switch; hiding it counts only where the plan includes "status_white_label"). */
    public readonly ?bool $showBranding;

    /** @var bool|null False on a white-label partner's pages: they never name us, the switch does not apply. */
    public readonly ?bool $brandingApplies;

    /** @var bool|null Visitors need a password (#145); the hash itself never leaves the server. */
    public readonly ?bool $hasPassword;

    /** @var array<string, mixed>|null How long a visitor keeps access after the password (/admin may change the hours), in whole days for the hint. */
    public readonly ?array $accessDays;

    /** @var bool|null Visitors may subscribe by e-mail (the owner's switch; it counts only where the plan includes "status_subscribers"). */
    public readonly ?bool $subscriptions;

    /** @var int|null */
    public readonly ?int $subscriberCount;

    /** @var int|null */
    public readonly ?int $confirmedSubscriberCount;

    /** @var bool|null Taken offline as spam: only an admin puts it back. */
    public readonly ?bool $blocked;

    /** @var bool|null */
    public readonly ?bool $pausedByPlan;

    /** @var array<string, mixed>|null */
    public readonly ?array $domains;

    /** @var array<string, mixed>|null */
    public readonly ?array $urls;

    /** @var list<array<string, mixed>>|null */
    public readonly ?array $monitors;

    /** @var list<array<string, mixed>>|null */
    public readonly ?array $notices;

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
        $this->slug = self::string($data, 'slug');
        $this->title = self::string($data, 'title');
        $this->description = self::string($data, 'description');
        $this->logoUrl = self::string($data, 'logo_url');
        $this->customDomain = self::string($data, 'custom_domain');
        $this->isPublic = self::bool($data, 'is_public');
        $this->indexing = self::bool($data, 'indexing');
        $this->showBranding = self::bool($data, 'show_branding');
        $this->brandingApplies = self::bool($data, 'branding_applies');
        $this->hasPassword = self::bool($data, 'has_password');
        $this->accessDays = self::array($data, 'access_days');
        $this->subscriptions = self::bool($data, 'subscriptions');
        $this->subscriberCount = self::int($data, 'subscriber_count');
        $this->confirmedSubscriberCount = self::int($data, 'confirmed_subscriber_count');
        $this->blocked = self::bool($data, 'blocked');
        $this->pausedByPlan = self::bool($data, 'paused_by_plan');
        $this->domains = self::array($data, 'domains');
        $this->urls = self::array($data, 'urls');
        $this->monitors = self::array($data, 'monitors');
        $this->notices = self::array($data, 'notices');
        $this->createdAt = self::string($data, 'created_at');
        $this->updatedAt = self::string($data, 'updated_at');
    }
}
