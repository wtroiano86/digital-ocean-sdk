<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\WalletDeposits\CreateRequest;

final readonly class WalletDeposits
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/billing/my/wallets/{wallet_type}/deposits
     *
     * @param  'agents_and_inference'  $walletType
     * @return Response<array{'deposits'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function list(
        string $walletType,
        ?int $perPage = null,
        ?int $page = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'deposits'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/billing/my/wallets/'.Transport::segment($walletType).'/deposits',
            ['per_page' => $perPage, 'page' => $page],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'walletDeposits_list',
            ['wallet_type' => $walletType],
        );

        return $response;
    }

    /**
     * POST /v2/billing/my/wallets/{wallet_type}/deposits
     *
     * @param  'agents_and_inference'  $walletType
     * @return Response<array{'deposit'?: array{'id'?: string, 'amount'?: string, 'tax_amount'?: string, 'total_amount'?: string, 'status'?: string, 'source'?: string, 'created_at'?: string, 'completed_at'?: string}}>
     */
    public function create(
        string $walletType,
        CreateRequest $body,
        ?string $idempotencyKey = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'deposit'?: array{'id'?: string, 'amount'?: string, 'tax_amount'?: string, 'total_amount'?: string, 'status'?: string, 'source'?: string, 'created_at'?: string, 'completed_at'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/billing/my/wallets/'.Transport::segment($walletType).'/deposits',
            [],
            ['Idempotency-Key' => $idempotencyKey],
            $body,
            $options,
            'application/json',
            true,
            'walletDeposits_create',
            ['wallet_type' => $walletType],
        );

        return $response;
    }

    /**
     * GET /v2/billing/my/wallets/{wallet_type}/deposits/preview
     *
     * @param  'agents_and_inference'  $walletType
     * @return Response<array{'amount'?: string, 'tax_amount'?: string, 'total_amount'?: string}>
     */
    public function getPreview(
        string $walletType,
        string $amount,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'amount'?: string, 'tax_amount'?: string, 'total_amount'?: string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/billing/my/wallets/'.Transport::segment($walletType).'/deposits/preview',
            ['amount' => $amount],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'walletDeposits_get_preview',
            ['wallet_type' => $walletType],
        );

        return $response;
    }
}
