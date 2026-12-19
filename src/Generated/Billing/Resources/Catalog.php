<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;

final readonly class Catalog
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/catalog/product-groups
     *
     * @return Response<array{'groups': list<array<string, mixed>>, 'terms': string}>
     */
    public function listProductGroups(
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'groups': list<array<string, mixed>>, 'terms': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/catalog/product-groups',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            false,
            'catalog_list_product_groups',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/catalog/product-groups/{group_id}/skus
     *
     * @param  list<string>|null  $filter
     * @param  list<string>|null  $skus
     * @return Response<array{'group': array{'id': string, 'name': string}, 'skus': list<array<string, mixed>>, 'total_count': int, 'next_page_token'?: string, 'terms': string}>
     */
    public function listGroupSkus(
        string $groupId,
        ?array $filter = null,
        ?string $maxMonthlyPrice = null,
        ?array $skus = null,
        ?int $pageSize = null,
        ?string $pageToken = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'group': array{'id': string, 'name': string}, 'skus': list<array<string, mixed>>, 'total_count': int, 'next_page_token'?: string, 'terms': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/catalog/product-groups/'.Transport::segment($groupId).'/skus',
            ['filter' => $filter, 'max_monthly_price' => $maxMonthlyPrice, 'skus' => $skus, 'page_size' => $pageSize, 'page_token' => $pageToken],
            [],
            Omitted::Value,
            $options,
            'application/json',
            false,
            'catalog_list_group_skus',
            ['group_id' => $groupId],
        );

        return $response;
    }

    /**
     * GET /v2/catalog/products
     *
     * @return Response<array{'products': list<array<string, mixed>>, 'terms': string}>
     */
    public function listProducts(
        string $sku,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'products': list<array<string, mixed>>, 'terms': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/catalog/products',
            ['sku' => $sku],
            [],
            Omitted::Value,
            $options,
            'application/json',
            false,
            'catalog_list_products',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/catalog/skus
     *
     * @param  list<string>|null  $filter
     * @param  list<string>|null  $skus
     * @return Response<array{'skus': list<array<string, mixed>>, 'total_count': int, 'next_page_token'?: string, 'terms': string}>
     */
    public function listSkus(
        ?array $filter = null,
        ?string $maxMonthlyPrice = null,
        ?array $skus = null,
        ?int $pageSize = null,
        ?string $pageToken = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'skus': list<array<string, mixed>>, 'total_count': int, 'next_page_token'?: string, 'terms': string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/catalog/skus',
            ['filter' => $filter, 'max_monthly_price' => $maxMonthlyPrice, 'skus' => $skus, 'page_size' => $pageSize, 'page_token' => $pageToken],
            [],
            Omitted::Value,
            $options,
            'application/json',
            false,
            'catalog_list_skus',
            [],
        );

        return $response;
    }
}
