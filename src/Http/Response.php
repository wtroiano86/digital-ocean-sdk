<?php

declare(strict_types=1);

namespace WTroiano\DigitalOcean\Http;

use Illuminate\Http\Client\Response as HttpResponse;

/** @template-covariant T */
final readonly class Response
{
    public function __construct(public HttpResponse $http) {}

    /** @return T */
    public function json(): mixed
    {
        $bytes = $this->http->body();

        /** @var T $decoded */
        $decoded = $bytes === '' ? null : json_decode($bytes, true, flags: JSON_THROW_ON_ERROR | JSON_BIGINT_AS_STRING);

        return $decoded;
    }
}
