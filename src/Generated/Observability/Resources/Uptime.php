<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\Uptime\CreateAlertRequest;
use WTroiano\DigitalOcean\Requests\Uptime\CreateCheckRequest;
use WTroiano\DigitalOcean\Requests\Uptime\UpdateAlertRequest;
use WTroiano\DigitalOcean\Requests\Uptime\UpdateCheckRequest;

final readonly class Uptime
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/uptime/checks
     *
     * @return Response<array{'checks'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function listChecks(
        ?int $perPage = null,
        ?int $page = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'checks'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/uptime/checks',
            ['per_page' => $perPage, 'page' => $page],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'uptime_list_checks',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/uptime/checks
     *
     * @return Response<array{'check'?: array{'id'?: string, 'name'?: string, 'type'?: string, 'target'?: string, 'regions'?: list<string>, 'enabled'?: bool}}>
     */
    public function createCheck(
        CreateCheckRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'check'?: array{'id'?: string, 'name'?: string, 'type'?: string, 'target'?: string, 'regions'?: list<string>, 'enabled'?: bool}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/uptime/checks',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'uptime_create_check',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/uptime/checks/{check_id}
     *
     * @return Response<null>
     */
    public function deleteCheck(
        string $checkId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/uptime/checks/'.Transport::segment($checkId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'uptime_delete_check',
            ['check_id' => $checkId],
        );

        return $response;
    }

    /**
     * GET /v2/uptime/checks/{check_id}
     *
     * @return Response<array{'check'?: array{'id'?: string, 'name'?: string, 'type'?: string, 'target'?: string, 'regions'?: list<string>, 'enabled'?: bool}}>
     */
    public function getCheck(
        string $checkId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'check'?: array{'id'?: string, 'name'?: string, 'type'?: string, 'target'?: string, 'regions'?: list<string>, 'enabled'?: bool}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/uptime/checks/'.Transport::segment($checkId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'uptime_get_check',
            ['check_id' => $checkId],
        );

        return $response;
    }

    /**
     * PUT /v2/uptime/checks/{check_id}
     *
     * @return Response<array{'check'?: array{'id'?: string, 'name'?: string, 'type'?: string, 'target'?: string, 'regions'?: list<string>, 'enabled'?: bool}}>
     */
    public function updateCheck(
        string $checkId,
        UpdateCheckRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'check'?: array{'id'?: string, 'name'?: string, 'type'?: string, 'target'?: string, 'regions'?: list<string>, 'enabled'?: bool}}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/uptime/checks/'.Transport::segment($checkId),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'uptime_update_check',
            ['check_id' => $checkId],
        );

        return $response;
    }

    /**
     * GET /v2/uptime/checks/{check_id}/alerts
     *
     * @return Response<array{'alerts'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function listAlerts(
        string $checkId,
        ?int $perPage = null,
        ?int $page = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'alerts'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/uptime/checks/'.Transport::segment($checkId).'/alerts',
            ['per_page' => $perPage, 'page' => $page],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'uptime_list_alerts',
            ['check_id' => $checkId],
        );

        return $response;
    }

    /**
     * POST /v2/uptime/checks/{check_id}/alerts
     *
     * @return Response<array{'alert'?: array{'id'?: string, 'name'?: string, 'type'?: string, 'threshold'?: int, 'comparison'?: string, 'notifications'?: array<string, mixed>, 'period'?: string}}>
     */
    public function createAlert(
        string $checkId,
        CreateAlertRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'alert'?: array{'id'?: string, 'name'?: string, 'type'?: string, 'threshold'?: int, 'comparison'?: string, 'notifications'?: array<string, mixed>, 'period'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/uptime/checks/'.Transport::segment($checkId).'/alerts',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'uptime_create_alert',
            ['check_id' => $checkId],
        );

        return $response;
    }

    /**
     * DELETE /v2/uptime/checks/{check_id}/alerts/{alert_id}
     *
     * @return Response<null>
     */
    public function deleteAlert(
        string $checkId,
        string $alertId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/uptime/checks/'.Transport::segment($checkId).'/alerts/'.Transport::segment($alertId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'uptime_delete_alert',
            ['check_id' => $checkId, 'alert_id' => $alertId],
        );

        return $response;
    }

    /**
     * GET /v2/uptime/checks/{check_id}/alerts/{alert_id}
     *
     * @return Response<array{'alert'?: array{'id'?: string, 'name'?: string, 'type'?: string, 'threshold'?: int, 'comparison'?: string, 'notifications'?: array<string, mixed>, 'period'?: string}}>
     */
    public function getAlert(
        string $checkId,
        string $alertId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'alert'?: array{'id'?: string, 'name'?: string, 'type'?: string, 'threshold'?: int, 'comparison'?: string, 'notifications'?: array<string, mixed>, 'period'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/uptime/checks/'.Transport::segment($checkId).'/alerts/'.Transport::segment($alertId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'uptime_get_alert',
            ['check_id' => $checkId, 'alert_id' => $alertId],
        );

        return $response;
    }

    /**
     * PUT /v2/uptime/checks/{check_id}/alerts/{alert_id}
     *
     * @return Response<array{'alert'?: array{'id'?: string, 'name'?: string, 'type'?: string, 'threshold'?: int, 'comparison'?: string, 'notifications'?: array<string, mixed>, 'period'?: string}}>
     */
    public function updateAlert(
        string $checkId,
        string $alertId,
        UpdateAlertRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'alert'?: array{'id'?: string, 'name'?: string, 'type'?: string, 'threshold'?: int, 'comparison'?: string, 'notifications'?: array<string, mixed>, 'period'?: string}}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/uptime/checks/'.Transport::segment($checkId).'/alerts/'.Transport::segment($alertId),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'uptime_update_alert',
            ['check_id' => $checkId, 'alert_id' => $alertId],
        );

        return $response;
    }

    /**
     * GET /v2/uptime/checks/{check_id}/state
     *
     * @return Response<array{'state'?: array{'regions'?: array<string, mixed>, 'previous_outage'?: array<string, mixed>}}>
     */
    public function getCheckState(
        string $checkId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'state'?: array{'regions'?: array<string, mixed>, 'previous_outage'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/uptime/checks/'.Transport::segment($checkId).'/state',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'uptime_get_checkState',
            ['check_id' => $checkId],
        );

        return $response;
    }
}
