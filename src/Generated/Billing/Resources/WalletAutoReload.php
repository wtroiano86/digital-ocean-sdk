<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\WalletAutoReload\PatchRequest;

final readonly class WalletAutoReload
{
    public function __construct(private Transport $transport) {}

    /**
     * PATCH /v2/billing/my/wallets/{wallet_type}/auto_reload
     *
     * @param  'agents_and_inference'  $walletType
     * @return Response<array{'auto_reload'?: array{'enabled'?: bool, 'amount'?: string, 'threshold'?: string}}>
     */
    public function patch(
        string $walletType,
        PatchRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'auto_reload'?: array{'enabled'?: bool, 'amount'?: string, 'threshold'?: string}}> $response */
        $response = $this->transport->request(
            'PATCH',
            'https://api.digitalocean.com'.'/v2/billing/my/wallets/'.Transport::segment($walletType).'/auto_reload',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'walletAutoReload_patch',
            ['wallet_type' => $walletType],
        );

        return $response;
    }
}
