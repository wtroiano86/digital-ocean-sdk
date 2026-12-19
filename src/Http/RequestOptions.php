<?php

declare(strict_types=1);

namespace WTroiano\DigitalOcean\Http;

use Psr\Http\Message\StreamInterface;

final readonly class RequestOptions
{
    /**
     * @param  array<string,string>  $headers
     * @param  array<string,scalar|list<scalar>>  $query
     */
    public function __construct(
        public array $headers = [],
        public array $query = [],
        public string|StreamInterface|null $rawBody = null,
        public bool $stream = false,
    ) {}
}
