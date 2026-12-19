<?php

declare(strict_types=1);

namespace WTroiano\DigitalOcean;

use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Exceptions\ApiException;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Providers\DigitalOceanServiceProvider;
use WTroiano\DigitalOcean\Support\Pagination;

// Register only names that another Composer loader has not already defined.
$aliases = array_filter([
    __NAMESPACE__.'\\ApiException' => ApiException::class,
    __NAMESPACE__.'\\DigitalOceanServiceProvider' => DigitalOceanServiceProvider::class,
    __NAMESPACE__.'\\Fields' => Fields::class,
    __NAMESPACE__.'\\Omitted' => Omitted::class,
    __NAMESPACE__.'\\Pagination' => Pagination::class,
    __NAMESPACE__.'\\RequestOptions' => RequestOptions::class,
    __NAMESPACE__.'\\Response' => Response::class,
], static fn (string $name): bool => ! class_exists($name, false), ARRAY_FILTER_USE_KEY);

array_map(class_alias(...), array_values($aliases), array_keys($aliases));
