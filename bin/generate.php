<?php

/**
 * Regenerates src/Model/*.php from the OpenAPI document.
 *
 *   php bin/generate.php                          # from the committed openapi/centoculus.json
 *   php bin/generate.php /tmp/openapi-public.json  # take in a new document first
 *   php bin/generate.php https://example.com/openapi-public.json
 *
 * The document comes from the Centoculus app: `php artisan centoculus:api:export-public`.
 */

declare(strict_types=1);

$root = dirname(__DIR__);
$specPath = $root.'/openapi/centoculus.json';
$source = $argv[1] ?? getenv('CENTOCULUS_OPENAPI') ?: null;

if ($source !== null) {
    $document = json_decode((string) file_get_contents($source), true, 512, JSON_THROW_ON_ERROR);
    file_put_contents($specPath, json_encode($document, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)."\n");
    echo "openapi/centoculus.json updated from {$source}\n";
}

$document = json_decode((string) file_get_contents($specPath), true, 512, JSON_THROW_ON_ERROR);
$schemas = $document['components']['schemas'];
$operations = [];

foreach ($document['paths'] as $path) {
    foreach ($path as $operation) {
        if (is_array($operation) && isset($operation['operationId'])) {
            $operations[$operation['operationId']] = $operation;
        }
    }
}

/** Model class => schema (component name, or [operationId, path into the 200 answer]). */
$models = [
    'Monitor' => 'MonitorResource',
    'Server' => 'ServerResource',
    'StatusPage' => 'StatusPageResource',
    'StatusPageNotice' => 'StatusPageNotice',
    'Incident' => 'IncidentResource',
    // The detail answer is the incident plus its timeline, cause and deploys.
    'IncidentDetail' => ['v1.incidents.show', ['data'], 'IncidentResource'],
    'NotificationChannel' => 'NotificationChannelResource',
    'Deployment' => 'DeploymentResource',
    'Location' => ['v1.locations.index', ['data', 'items']],
];

$phpType = function (array $schema) use (&$phpType): array {
    if (isset($schema['$ref'])) {
        return ['mixed', 'mixed'];
    }

    $types = (array) ($schema['type'] ?? 'object');
    $nullable = in_array('null', $types, true);
    $types = array_values(array_diff($types, ['null']));
    $map = ['string' => 'string', 'integer' => 'int', 'number' => 'float', 'boolean' => 'bool', 'array' => 'array', 'object' => 'array'];
    $php = count($types) === 1 ? ($map[$types[0]] ?? 'mixed') : 'mixed';
    $doc = $php;

    if ($php === 'array' && ($types[0] ?? '') === 'array') {
        [$itemPhp] = $phpType($schema['items'] ?? []);
        $doc = 'list<'.($itemPhp === 'array' ? 'array<string, mixed>' : $itemPhp).'>';
    } elseif ($php === 'array') {
        $doc = 'array<string, mixed>';
    }

    return [$php, $doc];
};

$firstLine = fn (string $text): string => trim(explode("\n", trim($text))[0]);

$camel = fn (string $key): string => lcfirst(str_replace(' ', '', ucwords(str_replace(['_', '-'], ' ', $key))));

foreach (glob($root.'/src/Model/*.php') as $file) {
    if (basename($file) !== 'Model.php') {
        unlink($file);
    }
}

foreach ($models as $class => $from) {
    if (is_string($from)) {
        $schema = $schemas[$from] ?? null;
    } else {
        [$operationId, $steps] = $from;
        $schema = $operations[$operationId]['responses']['200']['content']['application/json']['schema'] ?? null;

        foreach ($steps as $step) {
            $schema = $step === 'items' ? ($schema['items'] ?? null) : ($schema['properties'][$step] ?? null);
        }
    }

    if (! is_array($schema)) {
        fwrite(STDERR, "skipped {$class}: no schema\n");

        continue;
    }

    if (is_array($from) && isset($from[2])) {
        $schema['properties'] = [...($schemas[$from[2]]['properties'] ?? []), ...($schema['properties'] ?? [])];
    }

    $description = $firstLine((string) ($schema['description'] ?? $class)) ?: $class;
    $properties = $schema['properties'] ?? [];
    $lines = [];
    $assignments = [];

    foreach ($properties as $key => $property) {
        [$php, $doc] = $phpType($property);
        $name = $camel($key);
        $type = $php === 'mixed' ? 'mixed' : '?'.$php;
        $comment = str_replace('*/', '* /', $firstLine((string) ($property['description'] ?? '')));
        $lines[] = '    /** @var '.($php === 'mixed' ? 'mixed' : $doc.'|null').($comment !== '' ? ' '.$comment : '').' */';
        $lines[] = "    public readonly {$type} \${$name};";
        $lines[] = '';
        $assignments[] = "        \$this->{$name} = ".match ($php) {
            'int' => "self::int(\$data, '{$key}')",
            'float' => "self::float(\$data, '{$key}')",
            'bool' => "self::bool(\$data, '{$key}')",
            'string' => "self::string(\$data, '{$key}')",
            'array' => "self::array(\$data, '{$key}')",
            default => "\$data['{$key}'] ?? null",
        }.';';
    }

    $code = "<?php\n\n/**\n * Generated from openapi/centoculus.json by bin/generate.php. Do not edit by hand.\n */\n\ndeclare(strict_types=1);\n\nnamespace Centoculus\\Model;\n\n"
        ."/**\n * {$description}\n */\nfinal class {$class} extends Model\n{\n"
        .implode("\n", $lines)
        ."\n    /**\n     * @param  array<string, mixed>  \$data\n     */\n    public function __construct(array \$data)\n    {\n        parent::__construct(\$data);\n"
        .implode("\n", $assignments)
        ."\n    }\n}\n";

    file_put_contents($root."/src/Model/{$class}.php", preg_replace("/\n\n\n+/", "\n\n", $code));
}

echo 'src/Model regenerated ('.count($models)." models)\n";
