<?php

declare(strict_types=1);

namespace Centoculus\Tests;

use Centoculus\Centoculus;
use Centoculus\Exception\AuthenticationException;
use Centoculus\Exception\ConnectionException;
use Centoculus\Exception\NotFoundException;
use Centoculus\Exception\PermissionDeniedException;
use Centoculus\Exception\RateLimitException;
use Centoculus\Exception\ServerException;
use Centoculus\Exception\ValidationException;
use Centoculus\Model\Deployment;
use Centoculus\Model\IncidentDetail;
use Centoculus\Model\Monitor;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;

final class CentoculusTest extends TestCase
{
    /** @var list<array{request: RequestInterface}> */
    private array $history = [];

    /**
     * @param  list<Response|\Throwable>|callable  $replies
     */
    private function client(array|callable $replies, ?string $baseUrl = null, int $maxRetries = 2): Centoculus
    {
        $this->history = [];
        $stack = HandlerStack::create(is_callable($replies) ? $replies : new MockHandler($replies));
        $stack->push(Middleware::history($this->history));

        return new Centoculus('test-token', $baseUrl, $maxRetries, new Client(['handler' => $stack, 'http_errors' => false]), sleep: static fn () => null);
    }

    /**
     * @param  array<string, mixed>  $body
     * @param  array<string, string>  $headers
     */
    private static function json(array $body, int $status = 200, array $headers = []): Response
    {
        return new Response($status, ['Content-Type' => 'application/json', ...$headers], json_encode($body, JSON_THROW_ON_ERROR));
    }

    private function request(int $index): RequestInterface
    {
        return $this->history[$index]['request'];
    }

    public function test_it_sends_the_token_and_talks_to_the_cloud_by_default(): void
    {
        $client = $this->client([self::json(['data' => ['id' => 1, 'name' => 'Ada']])]);

        $this->assertSame('Ada', $client->me()['name']);
        $this->assertSame('https://app.centoculus.com/api/v1/me', (string) $this->request(0)->getUri());
        $this->assertSame('Bearer test-token', $this->request(0)->getHeaderLine('Authorization'));
        $this->assertStringStartsWith('centoculus-php/', $this->request(0)->getHeaderLine('User-Agent'));
    }

    public function test_it_uses_an_own_base_url_for_white_label_domains(): void
    {
        $client = $this->client([self::json(['data' => [['code' => 'eu', 'name' => 'Europe']]])], 'https://monitor.example.com/api/v1/');

        $locations = $client->catalog->locations();

        $this->assertSame('https://monitor.example.com/api/v1/locations', (string) $this->request(0)->getUri());
        $this->assertSame('eu', $locations[0]->code);
    }

    public function test_it_refuses_to_start_without_a_token(): void
    {
        putenv('CENTOCULUS_TOKEN');
        $this->expectException(InvalidArgumentException::class);

        new Centoculus;
    }

    public function test_it_walks_every_page_and_maps_models(): void
    {
        $client = $this->client([
            self::json(['data' => [['id' => 'a', 'name' => 'Shop', 'status' => 'down', 'is_paused' => false], ['id' => 'b']], 'meta' => ['current_page' => 1, 'last_page' => 2, 'total' => 3]]),
            self::json(['data' => [['id' => 'c', 'new_field' => 'kept']], 'meta' => ['current_page' => 2, 'last_page' => 2, 'total' => 3]]),
        ]);

        $monitors = iterator_to_array($client->monitors->iterate(['status' => 'down']), false);

        $this->assertSame(['a', 'b', 'c'], array_map(fn (Monitor $monitor) => $monitor->id, $monitors));
        $this->assertSame('down', $monitors[0]->status);
        $this->assertFalse($monitors[0]->isPaused);
        $this->assertSame('kept', $monitors[2]['new_field']);
        parse_str($this->request(1)->getUri()->getQuery(), $query);
        $this->assertSame(['status' => 'down', 'page' => '2'], $query);
    }

    public function test_one_page_knows_whether_more_follow(): void
    {
        $client = $this->client([self::json(['data' => [['id' => 1]], 'meta' => ['current_page' => 1, 'last_page' => 1, 'total' => 1]])]);

        $page = $client->incidents->list(['open' => true]);

        $this->assertFalse($page->hasMore());
        $this->assertNull($page->next());
        $this->assertSame('open=1', $this->request(0)->getUri()->getQuery());
    }

    public function test_it_maps_error_answers_to_exceptions(): void
    {
        $client = $this->client([
            self::json(['message' => 'Unauthenticated.'], 401),
            self::json(['message' => 'This API token lacks the scope deployments:write.'], 403),
            self::json(['message' => 'Not found.'], 404),
            self::json(['message' => 'The version field is required.', 'errors' => ['version' => ['The version field is required.']]], 422),
        ]);

        $failures = [];

        foreach ([fn () => $client->me(), fn () => $client->deployments->create(['version' => '1']), fn () => $client->monitors->get('nope'), fn () => $client->deployments->create(['version' => ''])] as $call) {
            try {
                $call();
            } catch (\Throwable $exception) {
                $failures[] = $exception;
            }
        }

        $this->assertInstanceOf(AuthenticationException::class, $failures[0]);
        $this->assertInstanceOf(PermissionDeniedException::class, $failures[1]);
        $this->assertSame('This API token lacks the scope deployments:write.', $failures[1]->getMessage());
        $this->assertInstanceOf(NotFoundException::class, $failures[2]);
        $this->assertInstanceOf(ValidationException::class, $failures[3]);
        $this->assertSame(['version' => ['The version field is required.']], $failures[3]->errors());
        $this->assertSame(422, $failures[3]->status);
    }

    public function test_it_retries_429_5xx_and_network_failures(): void
    {
        $client = $this->client([
            self::json([], 429, ['Retry-After' => '0']),
            self::json([], 503),
            new ConnectException('reset', new Request('POST', '/')),
            self::json(['data' => ['id' => 'd-1', 'version' => 'v1']], 201),
        ], maxRetries: 3);

        $deployment = $client->deployments->create(['version' => 'v1']);

        $this->assertInstanceOf(Deployment::class, $deployment);
        $this->assertSame('d-1', $deployment->id);
        $this->assertCount(4, $this->history);
    }

    public function test_it_gives_up_after_the_last_retry(): void
    {
        $client = $this->client([self::json(['message' => 'Boom'], 500), self::json(['message' => 'Boom'], 500)], maxRetries: 1);
        $this->expectException(ServerException::class);

        try {
            $client->monitors->list();
        } finally {
            $this->assertCount(2, $this->history);
        }
    }

    public function test_rate_limit_and_connection_failures_surface_with_details(): void
    {
        $limited = $this->client([self::json([], 429, ['Retry-After' => '7'])], maxRetries: 0);

        try {
            $limited->monitors->list();
            $this->fail('No exception');
        } catch (RateLimitException $exception) {
            $this->assertSame(7, $exception->retryAfter());
        }

        $offline = $this->client([new ConnectException('down', new Request('GET', '/'))], maxRetries: 0);
        $this->expectException(ConnectionException::class);
        $offline->me();
    }

    public function test_it_covers_the_resources(): void
    {
        $client = $this->client(function (RequestInterface $request) {
            $reply = match (true) {
                $request->getMethod() === 'DELETE' => new Response(204),
                $request->getUri()->getPath() === '/api/v1/deployments' => self::json(['data' => [['id' => 'd-1']], 'meta' => ['current_page' => 1, 'last_page' => 1, 'total' => 1]]),
                default => self::json(['data' => ['id' => 'x', 'timeline' => [], 'deployments' => [['version' => 'v1']]]]),
            };

            return \GuzzleHttp\Promise\Create::promiseFor($reply);
        });

        $client->monitors->create(['name' => 'Shop', 'type' => 'http', 'target' => 'https://shop.example.com']);
        $client->monitors->pause('m-1', '1h');
        $client->monitors->resume('m-1');
        $client->monitors->delete('m-1');
        $client->servers->create(['name' => 'web1']);
        $client->statusPages->notices->create(5, ['kind' => 'maintenance', 'title' => 'DB upgrade', 'starts_at' => '2026-12-12T10:00:00Z']);
        $client->notificationChannels->test(3);
        $client->deployments->list(['monitor_id' => 'm-1', 'with_general' => true]);
        $incident = $client->incidents->get(7);

        $this->assertSame([
            'POST /api/v1/monitors',
            'POST /api/v1/monitors/m-1/pause',
            'POST /api/v1/monitors/m-1/resume',
            'DELETE /api/v1/monitors/m-1',
            'POST /api/v1/servers',
            'POST /api/v1/status-pages/5/notices',
            'POST /api/v1/notification-channels/3/test',
            'GET /api/v1/deployments?monitor_id=m-1&with_general=1',
            'GET /api/v1/incidents/7',
        ], array_map(fn (array $entry) => $entry['request']->getMethod().' '.$entry['request']->getUri()->getPath().($entry['request']->getUri()->getQuery() !== '' ? '?'.$entry['request']->getUri()->getQuery() : ''), $this->history));
        $this->assertSame(['duration' => '1h'], json_decode((string) $this->request(1)->getBody(), true));
        $this->assertInstanceOf(IncidentDetail::class, $incident);
        $this->assertSame('v1', $incident->deployments[0]['version']);
    }
}
