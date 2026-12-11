<?php

declare(strict_types=1);

namespace Centoculus\Exception;

/**
 * 422: the input was refused; errors() lists the messages per field.
 */
class ValidationException extends ApiException
{
    /**
     * @return array<string, list<string>>
     */
    public function errors(): array
    {
        return is_array($this->body) && is_array($this->body['errors'] ?? null) ? $this->body['errors'] : [];
    }
}
