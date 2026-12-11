<?php

declare(strict_types=1);

namespace Centoculus\Exception;

/**
 * 5xx: a fault on the server; retried automatically before this is thrown.
 */
class ServerException extends ApiException {}
