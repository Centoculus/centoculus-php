<?php

/**
 * Generated from openapi/centoculus.json by bin/generate.php. Do not edit by hand.
 */

declare(strict_types=1);

namespace Centoculus\Model;

/**
 * Location
 */
final class Location extends Model
{
    /** @var string|null */
    public readonly ?string $code;

    /** @var string|null */
    public readonly ?string $name;

    /** @var string|null */
    public readonly ?string $country;

    /** @var string|null */
    public readonly ?string $flag;

    /** @var string|null */
    public readonly ?string $capabilities;

    /**
     * @param  array<string, mixed>  $data
     */
    public function __construct(array $data)
    {
        parent::__construct($data);
        $this->code = self::string($data, 'code');
        $this->name = self::string($data, 'name');
        $this->country = self::string($data, 'country');
        $this->flag = self::string($data, 'flag');
        $this->capabilities = self::string($data, 'capabilities');
    }
}
