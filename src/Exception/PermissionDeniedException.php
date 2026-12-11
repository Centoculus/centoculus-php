<?php

declare(strict_types=1);

namespace Centoculus\Exception;

/**
 * 403: the token lacks the scope, or the account may not do this.
 */
class PermissionDeniedException extends ApiException {}
