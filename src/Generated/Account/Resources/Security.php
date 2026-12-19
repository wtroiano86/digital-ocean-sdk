<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\Security\CreateScanRuleRequest;
use WTroiano\DigitalOcean\Requests\Security\CreateSecretRequest;
use WTroiano\DigitalOcean\Requests\Security\CreateSuppressionRequest;
use WTroiano\DigitalOcean\Requests\Security\UpdateSecretRequest;
use WTroiano\DigitalOcean\Requests\Security\UpdateSettingsPlanRequest;

final readonly class Security
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/security/scans
     *
     * @return Response<array{'scans'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function listScans(
        ?int $perPage = null,
        ?int $page = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'scans'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/security/scans',
            ['per_page' => $perPage, 'page' => $page],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'security_list_scans',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/security/scans
     *
     * @return Response<array{'scan'?: array{'id'?: string, 'status'?: string, 'created_at'?: string, 'findings'?: list<array<string, mixed>>}}>
     */
    public function createScan(
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'scan'?: array{'id'?: string, 'status'?: string, 'created_at'?: string, 'findings'?: list<array<string, mixed>>}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/security/scans',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'security_create_scan',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/security/scans/latest
     *
     * @param  'LOW'|'MEDIUM'|'HIGH'|'CRITICAL'|null  $severity
     * @return Response<array{'scan'?: array{'id'?: string, 'status'?: string, 'created_at'?: string, 'findings'?: list<array<string, mixed>>}}>
     */
    public function getLatestScan(
        ?int $perPage = null,
        ?int $page = null,
        ?string $severity = null,
        ?string $type = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'scan'?: array{'id'?: string, 'status'?: string, 'created_at'?: string, 'findings'?: list<array<string, mixed>>}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/security/scans/latest',
            ['per_page' => $perPage, 'page' => $page, 'severity' => $severity, 'type' => $type],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'security_get_latest_scan',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/security/scans/rules
     *
     * @return Response<null>
     */
    public function createScanRule(
        CreateScanRuleRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/security/scans/rules',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'security_create_scan_rule',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/security/scans/{scan_id}
     *
     * @param  'LOW'|'MEDIUM'|'HIGH'|'CRITICAL'|null  $severity
     * @return Response<array{'scan'?: array{'id'?: string, 'status'?: string, 'created_at'?: string, 'findings'?: list<array<string, mixed>>}}>
     */
    public function getScan(
        string $scanId,
        ?string $severity = null,
        ?int $perPage = null,
        ?int $page = null,
        ?string $type = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'scan'?: array{'id'?: string, 'status'?: string, 'created_at'?: string, 'findings'?: list<array<string, mixed>>}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/security/scans/'.Transport::segment($scanId),
            ['severity' => $severity, 'per_page' => $perPage, 'page' => $page, 'type' => $type],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'security_get_scan',
            ['scan_id' => $scanId],
        );

        return $response;
    }

    /**
     * GET /v2/security/scans/{scan_id}/findings/{finding_uuid}/affected_resources
     *
     * @return Response<array{'affected_resources'?: list<array<string, mixed>>}>
     */
    public function listScanFindingAffectedResources(
        string $scanId,
        string $findingUuid,
        ?int $perPage = null,
        ?int $page = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'affected_resources'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/security/scans/'.Transport::segment($scanId).'/findings/'.Transport::segment($findingUuid).'/affected_resources',
            ['per_page' => $perPage, 'page' => $page],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'security_list_scan_finding_affected_resources',
            ['scan_id' => $scanId, 'finding_uuid' => $findingUuid],
        );

        return $response;
    }

    /**
     * GET /v2/security/secrets
     *
     * @return Response<array{'secrets'?: list<array<string, mixed>>, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}, 'links'?: array{'pages'?: array<string, mixed>}, 'unavailable_regions'?: list<string>}>
     */
    public function listSecrets(
        ?int $perPage = null,
        ?int $page = null,
        ?bool $includeDeleted = null,
        ?string $name = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'secrets'?: list<array<string, mixed>>, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}, 'links'?: array{'pages'?: array<string, mixed>}, 'unavailable_regions'?: list<string>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/security/secrets',
            ['per_page' => $perPage, 'page' => $page, 'include_deleted' => $includeDeleted, 'name' => $name],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'security_list_secrets',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/security/secrets
     *
     * @return Response<array{'name'?: string, 'region'?: string, 'version'?: int}>
     */
    public function createSecret(
        CreateSecretRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'name'?: string, 'region'?: string, 'version'?: int}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/security/secrets',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'security_create_secret',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/security/secrets/{secret}
     *
     * @return Response<null>
     */
    public function deleteSecret(
        string $secret,
        string $region,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/security/secrets/'.Transport::segment($secret),
            ['region' => $region],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'security_delete_secret',
            ['secret' => $secret],
        );

        return $response;
    }

    /**
     * GET /v2/security/secrets/{secret}
     *
     * @return Response<array{'secret'?: string, 'region'?: string, 'version'?: int, 'values'?: array<string, mixed>, 'created_at'?: string, 'updated_at'?: string, 'delete_requested_at'?: string}>
     */
    public function getSecret(
        string $secret,
        string $region,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'secret'?: string, 'region'?: string, 'version'?: int, 'values'?: array<string, mixed>, 'created_at'?: string, 'updated_at'?: string, 'delete_requested_at'?: string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/security/secrets/'.Transport::segment($secret),
            ['region' => $region],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'security_get_secret',
            ['secret' => $secret],
        );

        return $response;
    }

    /**
     * PUT /v2/security/secrets/{secret}
     *
     * @return Response<array{'name'?: string, 'region'?: string, 'version'?: int}>
     */
    public function updateSecret(
        string $secret,
        UpdateSecretRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'name'?: string, 'region'?: string, 'version'?: int}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/security/secrets/'.Transport::segment($secret),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'security_update_secret',
            ['secret' => $secret],
        );

        return $response;
    }

    /**
     * POST /v2/security/secrets/{secret}/restore
     *
     * @return Response<array{'secret'?: string, 'region'?: string, 'version'?: int, 'created_at'?: string, 'updated_at'?: string, 'delete_requested_at'?: string}>
     */
    public function postRestoreSecret(
        string $secret,
        string $region,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'secret'?: string, 'region'?: string, 'version'?: int, 'created_at'?: string, 'updated_at'?: string, 'delete_requested_at'?: string}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/security/secrets/'.Transport::segment($secret).'/restore',
            ['region' => $region],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'security_post_restore_secret',
            ['secret' => $secret],
        );

        return $response;
    }

    /**
     * GET /v2/security/secrets/{secret}/versions
     *
     * @return Response<array{'versions'?: list<array<string, mixed>>}>
     */
    public function listSecretVersions(
        string $secret,
        string $region,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'versions'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/security/secrets/'.Transport::segment($secret).'/versions',
            ['region' => $region],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'security_list_secret_versions',
            ['secret' => $secret],
        );

        return $response;
    }

    /**
     * GET /v2/security/settings
     *
     * @return Response<array{'settings'?: array{'suppressions'?: array<string, mixed>}, 'tier_coverage'?: array<string, mixed>, 'plan_downgrades'?: array<string, mixed>}>
     */
    public function listSettings(
        ?int $perPage = null,
        ?int $page = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'settings'?: array{'suppressions'?: array<string, mixed>}, 'tier_coverage'?: array<string, mixed>, 'plan_downgrades'?: array<string, mixed>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/security/settings',
            ['per_page' => $perPage, 'page' => $page],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'security_list_settings',
            [],
        );

        return $response;
    }

    /**
     * PUT /v2/security/settings/plan
     *
     * @return Response<array{'tier_coverage'?: array<string, mixed>}>
     */
    public function updateSettingsPlan(
        UpdateSettingsPlanRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'tier_coverage'?: array<string, mixed>}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/security/settings/plan',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'security_update_settings_plan',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/security/settings/suppressions
     *
     * @return Response<array{'resources'?: list<array<string, mixed>>, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}, 'links'?: array{'pages'?: array<string, mixed>}}>
     */
    public function createSuppression(
        CreateSuppressionRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'resources'?: list<array<string, mixed>>, 'meta'?: array{'page'?: int, 'pages'?: int, 'total'?: int}, 'links'?: array{'pages'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/security/settings/suppressions',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'security_create_suppression',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/security/settings/suppressions/{suppression_uuid}
     *
     * @return Response<null>
     */
    public function deleteSuppression(
        string $suppressionUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/security/settings/suppressions/'.Transport::segment($suppressionUuid),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'security_delete_suppression',
            ['suppression_uuid' => $suppressionUuid],
        );

        return $response;
    }
}
