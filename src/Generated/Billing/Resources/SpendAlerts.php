<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\SpendAlerts\SpendAlertRequest;

final readonly class SpendAlerts
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/billing/my/spend_alerts
     *
     * @return Response<array{'spend_alerts'?: list<array<string, mixed>>}>
     */
    public function list(
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'spend_alerts'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/billing/my/spend_alerts',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'spendAlerts_list',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/billing/my/spend_alerts
     *
     * @return Response<array{'spend_alert'?: array{'id'?: string, 'name'?: string, 'threshold_amount'?: string, 'milestones_percentages'?: list<int>, 'scope'?: array<string, mixed>, 'pause_requests_enabled'?: bool, 'created_at'?: string, 'updated_at'?: string}}>
     */
    public function create(
        SpendAlertRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'spend_alert'?: array{'id'?: string, 'name'?: string, 'threshold_amount'?: string, 'milestones_percentages'?: list<int>, 'scope'?: array<string, mixed>, 'pause_requests_enabled'?: bool, 'created_at'?: string, 'updated_at'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/billing/my/spend_alerts',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'spendAlerts_create',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/billing/my/spend_alerts/{spend_alert_id}
     *
     * @return Response<null>
     */
    public function delete(
        string $spendAlertId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/billing/my/spend_alerts/'.Transport::segment($spendAlertId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'spendAlerts_delete',
            ['spend_alert_id' => $spendAlertId],
        );

        return $response;
    }

    /**
     * GET /v2/billing/my/spend_alerts/{spend_alert_id}
     *
     * @return Response<array{'spend_alert'?: array{'id'?: string, 'name'?: string, 'threshold_amount'?: string, 'milestones_percentages'?: list<int>, 'scope'?: array<string, mixed>, 'pause_requests_enabled'?: bool, 'created_at'?: string, 'updated_at'?: string}}>
     */
    public function get(
        string $spendAlertId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'spend_alert'?: array{'id'?: string, 'name'?: string, 'threshold_amount'?: string, 'milestones_percentages'?: list<int>, 'scope'?: array<string, mixed>, 'pause_requests_enabled'?: bool, 'created_at'?: string, 'updated_at'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/billing/my/spend_alerts/'.Transport::segment($spendAlertId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'spendAlerts_get',
            ['spend_alert_id' => $spendAlertId],
        );

        return $response;
    }

    /**
     * PUT /v2/billing/my/spend_alerts/{spend_alert_id}
     *
     * @return Response<array{'spend_alert'?: array{'id'?: string, 'name'?: string, 'threshold_amount'?: string, 'milestones_percentages'?: list<int>, 'scope'?: array<string, mixed>, 'pause_requests_enabled'?: bool, 'created_at'?: string, 'updated_at'?: string}}>
     */
    public function update(
        string $spendAlertId,
        SpendAlertRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'spend_alert'?: array{'id'?: string, 'name'?: string, 'threshold_amount'?: string, 'milestones_percentages'?: list<int>, 'scope'?: array<string, mixed>, 'pause_requests_enabled'?: bool, 'created_at'?: string, 'updated_at'?: string}}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/billing/my/spend_alerts/'.Transport::segment($spendAlertId),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'spendAlerts_update',
            ['spend_alert_id' => $spendAlertId],
        );

        return $response;
    }
}
