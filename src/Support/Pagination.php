<?php

declare(strict_types=1);

namespace WTroiano\DigitalOcean\Support;

use Generator;
use Illuminate\Support\LazyCollection;
use UnexpectedValueException;
use WTroiano\DigitalOcean\Http\Response;

final class Pagination
{
    /**
     * Iterate a numbered collection without forwarding credentials to response URLs.
     *
     * @param  callable(int): Response<mixed>  $fetch
     * @return LazyCollection<int, mixed>
     */
    public static function items(string $key, callable $fetch): LazyCollection
    {
        return LazyCollection::make(static function () use ($fetch, $key): Generator {
            $page = 1;
            do {
                $data = $fetch($page)->json();
                throw_if(! is_array($data) || ! is_array($data[$key] ?? null) || ! array_is_list($data[$key]), UnexpectedValueException::class, 'Expected a paginated list under '.$key);

                foreach ($data[$key] as $item) {
                    yield $item;
                }

                $next = data_get($data, 'links.pages.next');
                $page++;
            } while (is_string($next) && $next !== '');
        });
    }
}
