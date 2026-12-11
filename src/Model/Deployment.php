<?php

/**
 * Generated from openapi/centoculus.json by bin/generate.php. Do not edit by hand.
 */

declare(strict_types=1);

namespace Centoculus\Model;

/**
 * Deployment
 */
final class Deployment extends Model
{
    /** @var string|null UUID of the deploy marker. */
    public readonly ?string $id;

    /** @var int|null */
    public readonly ?int $customerId;

    /** @var string|null UUID of the monitor it belongs to. */
    public readonly ?string $monitorId;

    /** @var string|null UUID of the server it belongs to. */
    public readonly ?string $serverId;

    /** @var string|null Deployed service or application. */
    public readonly ?string $service;

    /** @var string|null Version that went live. */
    public readonly ?string $version;

    /** @var string|null e.g. "production". */
    public readonly ?string $environment;

    /** @var string|null */
    public readonly ?string $commit;

    /** @var string|null Link to the release or pipeline run. */
    public readonly ?string $url;

    /** @var string|null */
    public readonly ?string $description;

    /** @var string|null When it went live (ISO 8601). */
    public readonly ?string $deployedAt;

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
        $this->monitorId = self::string($data, 'monitor_id');
        $this->serverId = self::string($data, 'server_id');
        $this->service = self::string($data, 'service');
        $this->version = self::string($data, 'version');
        $this->environment = self::string($data, 'environment');
        $this->commit = self::string($data, 'commit');
        $this->url = self::string($data, 'url');
        $this->description = self::string($data, 'description');
        $this->deployedAt = self::string($data, 'deployed_at');
        $this->createdAt = self::string($data, 'created_at');
    }
}
