<?php

declare(strict_types=1);

namespace Centoculus\Exception;

/**
 * The request never got an answer (network failure, DNS, timeout).
 */
class ConnectionException extends CentoculusException {}
