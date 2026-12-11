<?php

declare(strict_types=1);

namespace Centoculus;

use Centoculus\Exception\ApiException;
use Centoculus\Exception\ConnectionException;
use Centoculus\Resource\Catalog;
use Centoculus\Resource\Deployments;
use Centoculus\Resource\Incidents;
use Centoculus\Resource\Monitors;
use Centoculus\Resource\NotificationChannels;
use Centoculus\Resource\Servers;
use Centoculus\Resource\StatusPages;
use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Psr7\HttpFactory;
use InvalidArgumentException;
use Psr\Http\Client\ClientExceptionInterface;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\StreamFactoryInterface;

/**
 * Client of the Centoculus API.
 *
 *     $centoculus = new Centoculus(getenv('CENTOCULUS_TOKEN'));
 *     $centoculus->deployments->create(['version' => 'v2.4.1', 'service' => 'shop']);
 *
 * Any PSR-18 client can be passed; Guzzle is used otherwise. White-label and
 * own domains pass their own base URL, e.g. https://monitor.example.com/api/v1.
 */
final class Centoculus
{
    public const VERSION = '0.1.0';

    public const DEFAULT_BASE_URL = 'https://app.centoculus.com/api/v1';

    private const RETRY_STATUSES = [408, 425, 429, 500, 502, 503, 504];

    public readonly string $baseUrl;

    public readonly Monitors $monitors;

    public readonly Servers $servers;

    public readonly StatusPages $statusPages;

    public readonly Incidents $incidents;

    public readonly NotificationChannels $notificationChannels;

    public readonly Deployments $deployments;

    public readonly Catalog $catalog;

    private readonly string $token;

    private readonly ClientInterface $http;

    private readonly RequestFactoryInterface $requests;

    private readonly StreamFactoryInterface $streams;

    /** @var callable(float): void */
    private $sleep;

    /**
     * @param  string|null  $token  API token; defaults to the CENTOCULUS_TOKEN environment variable
     * @param  string|null  $baseUrl  API address incl. /api/v1; defaults to CENTOCULUS_BASE_URL or the Centoculus cloud
     * @param  int  $maxRetries  retries of 429/5xx answers and network failures
     * @param  array<string, string>  $headers  extra headers for every request
     * @param  (callable(float): void)|null  $sleep  how to wait between retries (seconds); tests pass a no-op
     */
    public function __construct(
        ?string $token = null,
        ?string $baseUrl = null,
        public readonly int $maxRetries = 3,
        ?ClientInterface $httpClient = null,
        ?RequestFactoryInterface $requestFactory = null,
        ?StreamFactoryInterface $streamFactory = null,
        private readonly array $headers = [],
        float $timeout = 30.0,
        ?callable $sleep = null,
    ) {
        $token ??= self::env('CENTOCULUS_TOKEN');

        if ($token === null || $token === '') {
            throw new InvalidArgumentException('Centoculus: no API token. Pass $token or set CENTOCULUS_TOKEN.');
        }

        $factory = new HttpFactory;
        $this->token = $token;
        $this->baseUrl = rtrim($baseUrl ?? self::env('CENTOCULUS_BASE_URL') ?? self::DEFAULT_BASE_URL, '/');
        $this->http = $httpClient ?? new GuzzleClient(['timeout' => $timeout, 'http_errors' => false]);
        $this->requests = $requestFactory ?? $factory;
        $this->streams = $streamFactory ?? $factory;
        $this->sleep = $sleep ?? static fn (float $seconds) => usleep((int) ($seconds * 1_000_000));

        $this->monitors = new Monitors($this);
        $this->servers = new Servers($this);
        $this->statusPages = new StatusPages($this);
        $this->incidents = new Incidents($this);
        $this->notificationChannels = new NotificationChannels($this);
        $this->deployments = new Deployments($this);
        $this->catalog = new Catalog($this);
    }

    /**
     * The account the token belongs to.
     *
     * @return array<string, mixed>
     */
    public function me(): array
    {
        return (array) $this->data('GET', '/me');
    }

    /**
     * Sends a request and returns the decoded JSON (null for 204). 429 and
     * 5xx answers and network failures are retried with exponential
     * backoff, honouring Retry-After.
     *
     * @param  array<string, scalar|null>  $query
     */
    public function request(string $method, string $path, array $query = [], mixed $body = null): mixed
    {
        $query = array_map(fn ($value) => is_bool($value) ? ($value ? '1' : '0') : $value, array_filter($query, fn ($value) => $value !== null));
        $uri = $this->baseUrl.$path.($query === [] ? '' : '?'.http_build_query($query, '', '&', PHP_QUERY_RFC3986));

        for ($attempt = 0; ; $attempt++) {
            $request = $this->requests->createRequest($method, $uri)
                ->withHeader('Accept', 'application/json')
                ->withHeader('Authorization', 'Bearer '.$this->token)
                ->withHeader('User-Agent', 'centoculus-php/'.self::VERSION);

            foreach ($this->headers as $name => $value) {
                $request = $request->withHeader($name, $value);
            }

            if ($body !== null) {
                $request = $request->withHeader('Content-Type', 'application/json')
                    ->withBody($this->streams->createStream(json_encode($body, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES)));
            }

            try {
                $response = $this->http->sendRequest($request);
            } catch (ClientExceptionInterface $exception) {
                if ($attempt < $this->maxRetries) {
                    ($this->sleep)($this->backoff($attempt, null));

                    continue;
                }

                throw new ConnectionException('Centoculus API not reachable: '.$exception->getMessage(), 0, $exception);
            }

            $status = $response->getStatusCode();

            if ($status >= 200 && $status < 300) {
                $text = (string) $response->getBody();

                return $status === 204 || $text === '' ? null : json_decode($text, true, 512, JSON_THROW_ON_ERROR);
            }

            if (in_array($status, self::RETRY_STATUSES, true) && $attempt < $this->maxRetries) {
                ($this->sleep)($this->backoff($attempt, $response->getHeaderLine('Retry-After')));

                continue;
            }

            throw ApiException::fromResponse($response);
        }
    }

    /**
     * The "data" member of the answer.
     *
     * @param  array<string, scalar|null>  $query
     */
    public function data(string $method, string $path, mixed $body = null, array $query = []): mixed
    {
        $answer = $this->request($method, $path, $query, $body);

        return is_array($answer) && array_key_exists('data', $answer) ? $answer['data'] : $answer;
    }

    /**
     * One page of a list endpoint, its items mapped through $map.
     *
     * @template T
     *
     * @param  array<string, scalar|null>  $query
     * @param  callable(array<string, mixed>): T  $map
     * @return Page<T>
     */
    public function page(string $path, array $query, callable $map): Page
    {
        $answer = (array) $this->request('GET', $path, $query);
        $data = array_map($map, (array) ($answer['data'] ?? []));
        $meta = (array) ($answer['meta'] ?? ['current_page' => 1, 'last_page' => 1, 'total' => count($data)]);

        return new Page(array_values($data), $meta, fn (int $page) => $this->page($path, [...$query, 'page' => $page], $map));
    }

    private function backoff(int $attempt, ?string $retryAfter): float
    {
        if ($retryAfter !== null && is_numeric($retryAfter)) {
            return min(max((float) $retryAfter, 0.0), 60.0);
        }

        $base = min(0.5 * 2 ** $attempt, 8.0);

        return $base / 2 + mt_rand() / mt_getrandmax() * $base / 2;
    }

    private static function env(string $name): ?string
    {
        $value = getenv($name);

        return $value === false || $value === '' ? null : $value;
    }
}
