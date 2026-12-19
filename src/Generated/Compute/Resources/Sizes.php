<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;

final readonly class Sizes
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/sizes
     *
     * @return Response<array{'sizes': list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function list(
        ?int $perPage = null,
        ?int $page = null,
        ?int $cpuMinimum = null,
        ?int $cpuMaximum = null,
        ?int $gpuMinimum = null,
        ?int $gpuMaximum = null,
        ?bool $gpuFabric = null,
        ?int $memoryMinimum = null,
        ?int $memoryMaximum = null,
        ?string $priceHourlyMinimum = null,
        ?string $priceHourlyMaximum = null,
        ?string $priceMonthlyMinimum = null,
        ?string $priceMonthlyMaximum = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'sizes': list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/sizes',
            ['per_page' => $perPage, 'page' => $page, 'cpu_minimum' => $cpuMinimum, 'cpu_maximum' => $cpuMaximum, 'gpu_minimum' => $gpuMinimum, 'gpu_maximum' => $gpuMaximum, 'gpu_fabric' => $gpuFabric, 'memory_minimum' => $memoryMinimum, 'memory_maximum' => $memoryMaximum, 'price_hourly_minimum' => $priceHourlyMinimum, 'price_hourly_maximum' => $priceHourlyMaximum, 'price_monthly_minimum' => $priceMonthlyMinimum, 'price_monthly_maximum' => $priceMonthlyMaximum],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'sizes_list',
            [],
        );

        return $response;
    }
}
