<?php

declare(strict_types=1);

namespace WTroiano\DigitalOcean\Http;

use Illuminate\Http\Client\Factory;
use InvalidArgumentException;
use Opis\JsonSchema\Errors\ValidationError;
use Opis\JsonSchema\Validator;
use SensitiveParameter;
use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Exceptions\ApiException;

/** @internal */
final readonly class Transport
{
    private Validator $validator;

    public function __construct(
        #[SensitiveParameter] private string $token,
        private Factory $http,
        private int $timeout,
    ) {
        throw_if(mb_trim($token) === '' || $timeout < 1, InvalidArgumentException::class, 'Supply a DigitalOcean token and a positive timeout.');
        $this->validator = new Validator;
        $this->validator->resolver()?->registerRaw((string) file_get_contents(__DIR__.'/../../resources/schemas/requests.schema'));
    }

    public static function segment(string|int $value): string
    {
        throw_if(in_array($value, ['', '.', '..'], true), InvalidArgumentException::class, 'Supply a nonempty DigitalOcean path identifier.');

        return rawurlencode((string) $value);
    }

    public static function agentUrl(string $host): string
    {
        throw_unless(preg_match('/^[a-z0-9-]+\.agents\.do-ai\.run$/D', $host), InvalidArgumentException::class, 'Expected a DigitalOcean agent hostname.');

        return 'https://'.$host;
    }

    public static function uploadUrl(string $url): string
    {
        throw_if(! str_starts_with($url, 'https://') || ! filter_var($url, FILTER_VALIDATE_URL) || strpbrk($url, '#@') !== false, InvalidArgumentException::class, 'Expected a presigned HTTPS upload URL.');

        return $url;
    }

    /**
     * @param  array<string,scalar|list<scalar>|null>  $query
     * @param  array<string,scalar|null>  $headers
     * @param  array<string,string|int>  $path
     * @return Response<mixed>
     */
    public function request(string $method, string $url, array $query, array $headers, mixed $body, ?RequestOptions $options, string $media, bool $authenticated, string $operation, array $path): Response
    {
        $query = ($options->query ?? []) + $query;
        $headers = array_change_key_case($options->headers ?? []) + array_change_key_case($headers);
        $query = array_filter($query, static fn (mixed $value): bool => $value !== null);
        $headers = array_filter($headers, static fn (mixed $value): bool => $value !== null);
        $input = (object) ['path' => (object) $path, 'query' => (object) $query, 'header' => (object) $headers];
        $encoded = null;
        if ($options?->rawBody === null && $body !== Omitted::Value && in_array($media, ['application/json', 'application/x-www-form-urlencoded'], true)) {
            $encoded = json_encode($body, JSON_THROW_ON_ERROR);
            $input->body = json_decode($encoded, flags: JSON_THROW_ON_ERROR);
        }

        $error = $this->validator->uriValidation($input, 'https://sdk.invalid/requests#/properties/'.$operation);
        if ($error instanceof ValidationError) {
            while (($child = $error->subErrors()[0] ?? null) instanceof ValidationError) {
                $error = $child;
            }

            throw new InvalidArgumentException(sprintf('%s failed %s validation at %s.', $operation, $error->keyword(), implode('.', $error->data()->fullPath())));
        }

        $params = $this->encode($query);
        if ($params !== '') {
            $url .= (str_contains($url, '?') ? '&' : '?').$params;
        }

        if ($authenticated) {
            $headers['authorization'] ??= 'Bearer '.$this->token;
        }

        $settings = ['stream' => $options->stream ?? false];
        if ($options?->rawBody !== null || $body !== Omitted::Value) {
            $headers['content-type'] ??= $media;
            $settings['body'] = $options->rawBody ?? match (true) {
                $media === 'application/json' => $encoded,
                $media === 'application/x-www-form-urlencoded' && $body instanceof Fields => $this->encode($body->fields()),
                default => $body,
            };
        }

        $pending = $this->http->timeout($this->timeout)->withoutRedirecting();
        foreach ($headers as $key => $value) {
            $pending->withHeader($key, is_bool($value) ? ($value ? 'true' : 'false') : (string) $value);
        }

        $response = $pending->send($method, $url, $settings);
        if (! $response->successful()) {
            $id = $response->json('id');
            $message = $response->json('message');
            $requestId = $response->json('request_id') ?? $response->header('x-request-id');
            throw new ApiException($response, is_string($requestId) && $requestId !== '' ? $requestId : null, is_string($id) ? $id : null, is_string($message) ? $message : null);
        }

        return new Response($response);
    }

    /** @param array<string,mixed> $fields */
    private function encode(array $fields): string
    {
        $pairs = [];
        foreach ($fields as $key => $values) {
            foreach (is_array($values) ? $values : [$values] as $value) {
                if (is_scalar($value)) {
                    $encoded = is_bool($value) ? ($value ? 'true' : 'false') : (string) $value;
                    $pairs[] = rawurlencode($key).'='.rawurlencode($encoded);
                }
            }
        }

        return implode('&', $pairs);
    }
}
