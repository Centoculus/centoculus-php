<?php

declare(strict_types=1);

namespace Centoculus\Exception;

/**
 * 401: the token is missing, wrong or revoked.
 */
class AuthenticationException extends ApiException {}
