# Centoculus SDK for PHP

Official client for the [Centoculus](https://centoculus.com) monitoring API: monitors, servers,
status pages, incidents, notification channels and deploy markers. PHP 8.1+, PSR-18 (Guzzle by
default), typed models generated from the OpenAPI document.

```sh
composer require centoculus/centoculus-php
```

## Quick start

Create an API token in the app under **My account → API tokens** with the scopes you need
(for example `deployments:write` for a CI pipeline).

```php
use Centoculus\Centoculus;

$centoculus = new Centoculus(getenv('CENTOCULUS_TOKEN'));

// Report a deploy: incidents that begin shortly after show "Deploy v2.4.1 at 14:02".
$centoculus->deployments->create([
    'version' => 'v2.4.1',
    'service' => 'shop',
    'environment' => 'production',
    'commit' => getenv('GITHUB_SHA') ?: null,
]);

// Create a monitor
$monitor = $centoculus->monitors->create([
    'name' => 'Shop',
    'type' => 'http',
    'target' => 'https://shop.example.com',
    'interval_seconds' => 60,
]);

// Every monitor over all pages
foreach ($centoculus->monitors->iterate(['status' => 'down']) as $item) {
    echo $item->name, ' ', $item->status, PHP_EOL;
}

// Pause during maintenance, then resume
$centoculus->monitors->pause($monitor->id, '1h');
$centoculus->monitors->resume($monitor->id);

// Announce planned maintenance on a status page
$centoculus->statusPages->notices->create(12, [
    'kind' => 'maintenance',
    'title' => 'Database upgrade',
    'starts_at' => '2026-12-20T02:00:00Z',
]);
```

### Own domain (white label)

```php
$centoculus = new Centoculus($token, 'https://monitor.example.com/api/v1');
```

`CENTOCULUS_TOKEN` and `CENTOCULUS_BASE_URL` are read from the environment when left out.
Any PSR-18 client works: `new Centoculus($token, httpClient: $client, requestFactory: $f, streamFactory: $f)`.

### Resources

| Property | Methods |
| --- | --- |
| `monitors` | `list`, `iterate`, `get`, `create`, `update`, `delete`, `pause`, `resume` |
| `servers` | `list`, `iterate`, `get`, `create`, `update`, `delete`, `pause`, `resume` |
| `statusPages` | `list`, `iterate`, `get`, `create`, `update`, `delete`, `notices->create/update/delete` |
| `incidents` | `list`, `iterate`, `get` (with timeline and deploys before it) |
| `notificationChannels` | `list`, `iterate`, `get`, `create`, `update`, `delete`, `test` |
| `deployments` | `list`, `iterate`, `get`, `create`, `delete` |
| `catalog` | `locations`, `checkTypes` |
| `me()` | the account of the token |

Models (`Centoculus\Model\Monitor`, `Deployment` …) have typed read-only properties
(`$monitor->isPaused`) and give the whole answer, newer fields included, as array:
`$monitor['field']`, `$monitor->toArray()`. `list()` returns a `Page` (`data`, `meta`,
`hasMore()`, `next()`); iterating a page walks all following pages.

### Errors and retries

429 and 5xx answers and network failures are retried up to `maxRetries` times (default 3) with
exponential backoff, honouring `Retry-After`. Then one of these is thrown, all extending
`Centoculus\Exception\CentoculusException`:

`AuthenticationException` (401), `PlanLimitException` (402), `PermissionDeniedException` (403),
`NotFoundException` (404), `ValidationException` (422, `errors()` per field),
`RateLimitException` (429, `retryAfter()`), `ServerException` (5xx), `ConnectionException`
(no answer). API exceptions carry `status`, `body`, `response` and `requestId()`.

## New API fields

Models come from `openapi/centoculus.json`:

```sh
# in the Centoculus app
php artisan centoculus:api:export-public /tmp/openapi-public.json
# here
composer generate -- /tmp/openapi-public.json
composer test
```

## License

MIT
