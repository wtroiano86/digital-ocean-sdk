<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\Signals\CreateDeletionRequest;
use WTroiano\DigitalOcean\Requests\Signals\CreateExportRequest;
use WTroiano\DigitalOcean\Requests\Signals\UpdateConsentRequest;
use WTroiano\DigitalOcean\Requests\Signals\UpdateTeamConsentRequest;

final readonly class Signals
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v1/consent
     *
     * @param  'agent'|'inference'|null  $source
     * @return Response<array{'consents': list<array<string, mixed>>, 'source'?: string}>
     */
    public function listConsents(
        ?string $source = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'consents': list<array<string, mixed>>, 'source'?: string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v1/consent',
            ['source' => $source],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'signals_list_consents',
            [],
        );

        return $response;
    }

    /**
     * PUT /v1/consent
     *
     * @param  'inference'  $source
     * @return Response<array{'consent': array{'id': int, 'team_id': int, 'source': string, 'agent_id': string, 'environment_id'?: string, 'enabled': bool, 'updated_at': string}}>
     */
    public function updateTeamConsent(
        string $source,
        UpdateTeamConsentRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'consent': array{'id': int, 'team_id': int, 'source': string, 'agent_id': string, 'environment_id'?: string, 'enabled': bool, 'updated_at': string}}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v1/consent',
            ['source' => $source],
            [],
            $body,
            $options,
            'application/json',
            true,
            'signals_update_team_consent',
            [],
        );

        return $response;
    }

    /**
     * GET /v1/consent/{environment_id}
     *
     * @return Response<array{'id'?: int, 'team_id': int, 'source': string, 'agent_id': string, 'environment_id': string, 'enabled': bool, 'updated_at'?: string}>
     */
    public function getConsent(
        string $environmentId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'id'?: int, 'team_id': int, 'source': string, 'agent_id': string, 'environment_id': string, 'enabled': bool, 'updated_at'?: string}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v1/consent/'.Transport::segment($environmentId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'signals_get_consent',
            ['environment_id' => $environmentId],
        );

        return $response;
    }

    /**
     * PUT /v1/consent/{environment_id}
     *
     * @return Response<array{'consent': array{'id': int, 'team_id': int, 'source': string, 'agent_id': string, 'environment_id'?: string, 'enabled': bool, 'updated_at': string}}>
     */
    public function updateConsent(
        string $environmentId,
        UpdateConsentRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'consent': array{'id': int, 'team_id': int, 'source': string, 'agent_id': string, 'environment_id'?: string, 'enabled': bool, 'updated_at': string}}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v1/consent/'.Transport::segment($environmentId),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'signals_update_consent',
            ['environment_id' => $environmentId],
        );

        return $response;
    }

    /**
     * GET /v1/signals/agents/{environment_id}/sessions
     *
     * @return Response<array{'edges'?: list<array<string, mixed>>, 'page_info'?: array{'has_next_page'?: bool}}>
     */
    public function listAgentSessions(
        string $environmentId,
        ?int $limit = null,
        ?string $after = null,
        ?string $startTime = null,
        ?string $endTime = null,
        ?string $signalType = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'edges'?: list<array<string, mixed>>, 'page_info'?: array{'has_next_page'?: bool}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v1/signals/agents/'.Transport::segment($environmentId).'/sessions',
            ['limit' => $limit, 'after' => $after, 'start_time' => $startTime, 'end_time' => $endTime, 'signal_type' => $signalType],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'signals_list_agent_sessions',
            ['environment_id' => $environmentId],
        );

        return $response;
    }

    /**
     * GET /v1/signals/deletions
     *
     * @return Response<array{'edges'?: list<array<string, mixed>>, 'page_info'?: array{'has_next_page'?: bool, 'end_cursor'?: string}}>
     */
    public function listDeletions(
        ?int $limit = null,
        ?string $after = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'edges'?: list<array<string, mixed>>, 'page_info'?: array{'has_next_page'?: bool, 'end_cursor'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v1/signals/deletions',
            ['limit' => $limit, 'after' => $after],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'signals_list_deletions',
            [],
        );

        return $response;
    }

    /**
     * POST /v1/signals/deletions
     *
     * @return Response<array{'team_id': int, 'deletion_id': string, 'type': string, 'agent_id'?: string, 'environment_id'?: string, 'status': string, 'error_message'?: string|null, 'created_at': int, 'started_at'?: int|null, 'completed_at'?: int|null}>
     */
    public function createDeletion(
        CreateDeletionRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'team_id': int, 'deletion_id': string, 'type': string, 'agent_id'?: string, 'environment_id'?: string, 'status': string, 'error_message'?: string|null, 'created_at': int, 'started_at'?: int|null, 'completed_at'?: int|null}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v1/signals/deletions',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'signals_create_deletion',
            [],
        );

        return $response;
    }

    /**
     * GET /v1/signals/deletions/{deletion_id}
     *
     * @return Response<array{'team_id': int, 'deletion_id': string, 'type': string, 'agent_id'?: string, 'environment_id'?: string, 'status': string, 'error_message'?: string|null, 'created_at': int, 'started_at'?: int|null, 'completed_at'?: int|null}>
     */
    public function getDeletion(
        string $deletionId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'team_id': int, 'deletion_id': string, 'type': string, 'agent_id'?: string, 'environment_id'?: string, 'status': string, 'error_message'?: string|null, 'created_at': int, 'started_at'?: int|null, 'completed_at'?: int|null}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v1/signals/deletions/'.Transport::segment($deletionId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'signals_get_deletion',
            ['deletion_id' => $deletionId],
        );

        return $response;
    }

    /**
     * GET /v1/signals/exports
     *
     * @return Response<array{'edges'?: list<array<string, mixed>>, 'page_info'?: array{'has_next_page'?: bool}}>
     */
    public function listExports(
        ?string $environmentId = null,
        ?string $agentId = null,
        ?int $limit = null,
        ?string $after = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'edges'?: list<array<string, mixed>>, 'page_info'?: array{'has_next_page'?: bool}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v1/signals/exports',
            ['environment_id' => $environmentId, 'agent_id' => $agentId, 'limit' => $limit, 'after' => $after],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'signals_list_exports',
            [],
        );

        return $response;
    }

    /**
     * POST /v1/signals/exports
     *
     * @return Response<array{'export_id': string, 'type'?: string, 'agent_id'?: string, 'environment_id'?: string, 'status': string, 'filters': array{'signal_type'?: list<string>, 'session_ids'?: list<string>}, 'created_at': int, 'completed_at'?: int|null, 'expires_at'?: int|null, 'error_message'?: string|null}>
     */
    public function createExport(
        CreateExportRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'export_id': string, 'type'?: string, 'agent_id'?: string, 'environment_id'?: string, 'status': string, 'filters': array{'signal_type'?: list<string>, 'session_ids'?: list<string>}, 'created_at': int, 'completed_at'?: int|null, 'expires_at'?: int|null, 'error_message'?: string|null}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v1/signals/exports',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'signals_create_export',
            [],
        );

        return $response;
    }

    /**
     * GET /v1/signals/exports/options
     *
     * @return Response<array{'filters': array{'signal_type': list<string>}}>
     */
    public function getExportOptions(
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'filters': array{'signal_type': list<string>}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v1/signals/exports/options',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'signals_get_export_options',
            [],
        );

        return $response;
    }

    /**
     * GET /v1/signals/exports/{export_id}
     *
     * @return Response<array{'export_id': string, 'type'?: string, 'agent_id'?: string, 'environment_id'?: string, 'status': string, 'filters': array{'signal_type'?: list<string>, 'session_ids'?: list<string>}, 'created_at': int, 'completed_at'?: int|null, 'expires_at'?: int|null, 'error_message'?: string|null}>
     */
    public function getExport(
        string $exportId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'export_id': string, 'type'?: string, 'agent_id'?: string, 'environment_id'?: string, 'status': string, 'filters': array{'signal_type'?: list<string>, 'session_ids'?: list<string>}, 'created_at': int, 'completed_at'?: int|null, 'expires_at'?: int|null, 'error_message'?: string|null}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v1/signals/exports/'.Transport::segment($exportId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'signals_get_export',
            ['export_id' => $exportId],
        );

        return $response;
    }

    /**
     * GET /v1/signals/exports/{export_id}/download
     *
     * @return Response<array{'download_url': string, 'expires_at': int}>
     */
    public function getExportDownload(
        string $exportId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'download_url': string, 'expires_at': int}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v1/signals/exports/'.Transport::segment($exportId).'/download',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'signals_get_export_download',
            ['export_id' => $exportId],
        );

        return $response;
    }

    /**
     * GET /v1/signals/sessions/{session_id}/dialogues
     *
     * @return Response<array{'edges'?: list<array<string, mixed>>, 'page_info'?: array{'has_next_page'?: bool}}>
     */
    public function listSessionDialogues(
        string $sessionId,
        ?int $limit = null,
        ?string $after = null,
        ?string $startTime = null,
        ?string $endTime = null,
        ?string $signalType = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'edges'?: list<array<string, mixed>>, 'page_info'?: array{'has_next_page'?: bool}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v1/signals/sessions/'.Transport::segment($sessionId).'/dialogues',
            ['limit' => $limit, 'after' => $after, 'start_time' => $startTime, 'end_time' => $endTime, 'signal_type' => $signalType],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'signals_list_session_dialogues',
            ['session_id' => $sessionId],
        );

        return $response;
    }
}
