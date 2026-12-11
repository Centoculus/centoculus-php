<?php

declare(strict_types=1);

namespace Centoculus\Exception;

use Psr\Http\Message\ResponseInterface;

/**
 * The API answered with an error status.
 */
class ApiException extends CentoculusException
{
    public function __construct(
        string $message,
        public readonly int $status,
        public readonly mixed $body,
        public readonly ResponseInterface $response,
    ) {
        parent::__construct($message, $status);
    }

    /** Request id of the answer, for support requests. */
    public function requestId(): ?string
    {
        return $this->response->getHeaderLine('X-Request-Id') ?: null;
    }

    public static function fromResponse(ResponseInterface $response): self
    {
        $text = (string) $response->getBody();
        $body = json_decode($text, true);
        $body = json_last_error() === JSON_ERROR_NONE ? $body : $text;
        $status = $response->getStatusCode();
        $message = is_array($body) && is_string($body['message'] ?? null) && $body['message'] !== '' ? $body['message'] : "Centoculus API answered {$status}";

        $class = match (true) {
            $status === 401 => AuthenticationException::class,
            $status === 402 => PlanLimitException::class,
            $status === 403 => PermissionDeniedException::class,
            $status === 404 => NotFoundException::class,
            $status === 422 => ValidationException::class,
            $status === 429 => RateLimitException::class,
            $status >= 500 => ServerException::class,
            default => self::class,
        };

        return new $class($message, $status, $body, $response);
    }
}
