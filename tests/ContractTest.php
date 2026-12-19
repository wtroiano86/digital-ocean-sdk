<?php

declare(strict_types=1);

use GuzzleHttp\Psr7\Utils;
use Illuminate\Http\Client\Factory;
use Illuminate\Http\Client\Request;
use Psr\Http\Message\StreamInterface;
use WTroiano\DigitalOcean\Client;
use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;

/** Minimal inputs for exercising every generated public signature through the transport. */
function fixtureValue(ReflectionType $type): mixed
{
    if ($type instanceof ReflectionUnionType) {
        return fixtureValue($type->getTypes()[0]);
    }

    $name = $type->getName();

    return match ($name) {
        'string', 'mixed' => 'sample',
        'float' => 1.5,
        'int' => 1,
        'bool' => false,
        'array' => [],
        'stdClass' => new stdClass,
        StreamInterface::class => Utils::streamFor('sample'),
        default => fixtureObject($name),
    };
}

function fixtureObject(string $class): object
{
    $constructor = new ReflectionMethod($class, '__construct');
    $args = fixtureArguments($constructor);

    return new $class(...$args);
}

function fixtureArguments(ReflectionFunctionAbstract $method): array
{
    $args = [];
    foreach ($method->getParameters() as $parameter) {
        if (! $parameter->isOptional()) {
            $args[$parameter->getName()] = match ($parameter->getName()) {
                'agentHost' => 'test.agents.do-ai.run',
                'uploadUrl' => 'https://files.example.com/upload?sig=abc%2Fdef',
                default => fixtureValue($parameter->getType()),
            };
        }
    }

    return $args;
}

function contractResolve(array $contract, array $schema): array
{
    if (! isset($schema['$ref'])) {
        return $schema;
    }

    [$components, $section, $key] = explode('/', mb_substr($schema['$ref'], 2));

    return $contract[$components][$section][$key];
}

function contractName(string $wire): string
{
    $words = preg_split('/[^a-zA-Z0-9]+/', $wire, flags: PREG_SPLIT_NO_EMPTY);

    return lcfirst(implode('', array_map(ucfirst(...), $words)));
}

function parameterExample(array $contract, array $schema, int $index): mixed
{
    $schema = contractResolve($contract, $schema);
    if (isset($schema['anyOf'])) {
        return parameterExample($contract, $schema['anyOf'][0], $index);
    }

    return $schema['enum'][0] ?? match ($schema['type']) {
        'number' => max($schema['minimum'] ?? 1, 1),
        'integer' => $schema['multipleOf'] ?? min($schema['maximum'] ?? PHP_INT_MAX, max($schema['minimum'] ?? 1, $index + 2)),
        'boolean' => true,
        'array' => [parameterExample($contract, $schema['items'], $index)],
        'string' => match (true) {
            str_starts_with($schema['pattern'] ?? '', '^[0-9a-f]') => '760e09ef-dc84-11e8-981e-3cfdfeaae000'.(str_contains($schema['pattern'], '\\.v') ? '.v1' : ''),
            str_starts_with($schema['pattern'] ?? '', '^do:') => 'do:droplet:123',
            str_starts_with($schema['pattern'] ?? '', '^[a-z]') => 'tool',
            str_contains($schema['pattern'] ?? '', '[Jj]') => 'batch.jsonl',
            str_starts_with($schema['pattern'] ?? '', '^[a-zA-Z0-9]') => 'example',
            isset($schema['pattern']) => (string) ($index + 1),
            default => mb_str_pad('value'.$index, $schema['minLength'] ?? 0, 'x'),
        },
    };
}

/** Pick one valid branch from the upstream contract independently of the DTO implementation. */
function sampleSchema(array $contract, array $schema): array
{
    $schema = contractResolve($contract, $schema);
    $parts = $schema['allOf'] ?? [];
    $alternatives = $schema['anyOf'] ?? $schema['oneOf'] ?? [];
    if ($alternatives !== []) {
        $parts[] = $alternatives[0];
    }

    foreach ($parts as $branch) {
        $branch = sampleSchema($contract, $branch);
        $schema['properties'] = ($branch['properties'] ?? []) + ($schema['properties'] ?? []);
        $schema['required'] = array_unique(array_merge($schema['required'] ?? [], $branch['required'] ?? []));
        $schema += $branch;
    }

    return $schema;
}

function sampleBody(array $contract, array $source, int $index = 0): mixed
{
    $schema = sampleSchema($contract, $source);
    $type = $schema['type'] ?? 'object';
    if ($type === 'array') {
        return array_fill(0, max(1, $schema['minItems'] ?? 1), sampleBody($contract, $schema['items']));
    }

    if ($type !== 'object') {
        return parameterExample($contract, $schema, $index);
    }

    $data = [];
    $required = $schema['required'] ?? [];
    foreach ($schema['properties'] ?? [] as $key => $field) {
        if (in_array($key, $required, true) || count($data) < ($schema['minProperties'] ?? 0)) {
            $data[$key] = sampleBody($contract, $field, count($data));
        }
    }

    return (object) $data;
}

/** Hydrate typed objects from the independently chosen wire values. */
function typedSample(ReflectionType $type, mixed $value): mixed
{
    if (! is_object($value)) {
        return $value;
    }

    $types = $type instanceof ReflectionUnionType ? $type->getTypes() : [$type];
    foreach ($types as $candidate) {
        $class = $candidate->getName();
        if (! is_subclass_of($class, Fields::class)) {
            continue;
        }

        $args = [];
        foreach ($value as $key => $item) {
            $name = contractName($key);
            $parameter = new ReflectionParameter([$class, '__construct'], $name);
            $args[$name] = typedSample($parameter->getType(), $item);
        }

        return new $class(...$args);
    }

    return $value;
}

it('maps each operation ID to the documented method, URL, headers and query', function (): void {
    $http = new Factory;
    $request = null;
    $http->fake(function (Request $sent) use (&$request) {
        $request = $sent;

        return Factory::response();
    });
    $client = new Client('token', $http);
    $contract = json_decode(file_get_contents(__DIR__.'/Fixtures/requests.json'), true, flags: JSON_THROW_ON_ERROR);
    $count = 0;

    foreach ($contract['paths'] as $path => $item) {
        foreach ($item as $method => $operation) {
            $id = $operation['operationId'];
            [$resource,$action] = explode('_', $id, 2);
            $target = $client->{$resource}();
            $call = new ReflectionMethod($target, contractName($action));
            $args = fixtureArguments($call);
            $url = str_replace('{agent_url}', 'test.agents.do-ai.run', $operation['servers'][0]['url'] ?? $contract['servers'][0]['url']).$path;
            $query = [];
            $headers = [];
            $used = [];
            foreach ($operation['parameters'] ?? [] as $index => $raw) {
                $p = contractResolve($contract, $raw);
                $key = $p['name'];
                if (($id === 'droplets_list' && $key === 'tag_name') || $key === 'Content-Type') {
                    continue;
                }

                $arg = contractName($key);
                if (isset($used[$arg])) {
                    $arg .= 'Alias';
                }

                $used[$arg] = true;
                $value = parameterExample($contract, $p['schema'], $index);
                $args[$arg] = $value;
                foreach ((array) $value as $v) {
                    $wire = is_bool($v) ? 'true' : (string) $v;
                    match ($p['in']) {
                        'path' => $url = str_replace('{'.$key.'}', rawurlencode($wire), $url),
                        'header' => $headers[$key] = $wire,
                        'query' => $query[] = rawurlencode($key).'='.rawurlencode($wire),
                    };
                }
            }

            if ($path === '/<upload_url>') {
                $url = $args['uploadUrl'];
            }

            if ($query !== []) {
                $url .= '?'.implode('&', $query);
            }

            $request = null;

            $json = $operation['requestBody']['content']['application/json'] ?? null;
            if ($json !== null) {
                $example = sampleBody($contract, $json['schema']);
                $args['body'] = typedSample(new ReflectionParameter([$target, $call->name], 'body')->getType(), $example);
            }

            $call->invokeArgs($target, $args);
            expect($request->method())->toBe(mb_strtoupper($method), $id)
                ->and($request->url())->toBe($url)
                ->and($request->hasHeader('Authorization', 'Bearer token'))->toBe(($operation['security'] ?? null) !== []);
            foreach ($headers as $key => $wire) {
                expect($request->hasHeader($key, $wire))->toBeTrue();
            }

            if ($json !== null) {
                expect(json_decode($request->body(), flags: JSON_THROW_ON_ERROR))->toEqual($example);
            }

            if (isset($operation['requestBody'])) {
                $media = array_key_first($operation['requestBody']['content']);
                if (isset($args['body'])) {
                    expect($request->hasHeader('Content-Type', $media))->toBeTrue($id);
                }

                if (in_array($media, ['application/x-yaml', 'application/octet-stream'], true)) {
                    expect($request->body())->toBe('sample');
                }
            }

            $count++;
        }
    }

    expect($count)->toBe(1014);
});

it('serializes minimal input models as JSON objects without omission markers', function (): void {
    $models = glob(__DIR__.'/../src/Generated/*/Requests/*/*.php');
    expect($models)->not->toBeEmpty();
    foreach ($models as $file) {
        $object = fixtureObject('WTroiano\\DigitalOcean\\Requests\\'.basename(dirname($file)).'\\'.basename($file, '.php'));
        expect($object)->toBeInstanceOf(Fields::class);
        $json = json_encode($object, JSON_THROW_ON_ERROR);
        expect($json)->toStartWith('{');
        foreach ($object->fields() as $key => $value) {
            expect(property_exists(json_decode($json, flags: JSON_THROW_ON_ERROR), $key))
                ->toBe($value !== Omitted::Value);
        }
    }
});
