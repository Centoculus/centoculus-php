<?php

declare(strict_types=1);

namespace Centoculus\Exception;

/**
 * 429: too many requests; retried automatically before this is thrown.
 */
class RateLimitException extends ApiException
{
    /** Seconds to wait as the API said (Retry-After), if it did. */
    public function retryAfter(): ?int
    {
        $value = $this->response->getHeaderLine('Retry-After');

        return is_numeric($value) ? (int) $value : null;
    }
}
