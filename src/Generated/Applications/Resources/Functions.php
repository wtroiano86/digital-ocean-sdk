<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\Functions\CreateNamespace;
use WTroiano\DigitalOcean\Requests\Functions\CreateTrigger;
use WTroiano\DigitalOcean\Requests\Functions\UpdateTrigger;

final readonly class Functions
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/functions/namespaces
     *
     * @return Response<array{'namespaces'?: list<array<string, mixed>>}>
     */
    public function listNamespaces(
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'namespaces'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/functions/namespaces',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'functions_list_namespaces',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/functions/namespaces
     *
     * @return Response<array{'namespace'?: array{'api_host'?: string, 'namespace'?: string, 'created_at'?: string, 'updated_at'?: string, 'label'?: string, 'region'?: string, 'uuid'?: string, 'key'?: string}}>
     */
    public function createNamespace(
        CreateNamespace $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'namespace'?: array{'api_host'?: string, 'namespace'?: string, 'created_at'?: string, 'updated_at'?: string, 'label'?: string, 'region'?: string, 'uuid'?: string, 'key'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/functions/namespaces',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'functions_create_namespace',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/functions/namespaces/{namespace_id}
     *
     * @return Response<null>
     */
    public function deleteNamespace(
        string $namespaceId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/functions/namespaces/'.Transport::segment($namespaceId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'functions_delete_namespace',
            ['namespace_id' => $namespaceId],
        );

        return $response;
    }

    /**
     * GET /v2/functions/namespaces/{namespace_id}
     *
     * @return Response<array{'namespace'?: array{'api_host'?: string, 'namespace'?: string, 'created_at'?: string, 'updated_at'?: string, 'label'?: string, 'region'?: string, 'uuid'?: string, 'key'?: string}}>
     */
    public function getNamespace(
        string $namespaceId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'namespace'?: array{'api_host'?: string, 'namespace'?: string, 'created_at'?: string, 'updated_at'?: string, 'label'?: string, 'region'?: string, 'uuid'?: string, 'key'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/functions/namespaces/'.Transport::segment($namespaceId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'functions_get_namespace',
            ['namespace_id' => $namespaceId],
        );

        return $response;
    }

    /**
     * GET /v2/functions/namespaces/{namespace_id}/triggers
     *
     * @return Response<array{'triggers'?: list<array<string, mixed>>}>
     */
    public function listTriggers(
        string $namespaceId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'triggers'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/functions/namespaces/'.Transport::segment($namespaceId).'/triggers',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'functions_list_triggers',
            ['namespace_id' => $namespaceId],
        );

        return $response;
    }

    /**
     * POST /v2/functions/namespaces/{namespace_id}/triggers
     *
     * @return Response<array{'trigger'?: array{'namespace'?: string, 'name'?: string, 'function'?: string, 'type'?: string, 'is_enabled'?: bool, 'created_at'?: string, 'updated_at'?: string, 'scheduled_details'?: array<string, mixed>, 'scheduled_runs'?: array<string, mixed>}}>
     */
    public function createTrigger(
        string $namespaceId,
        CreateTrigger $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'trigger'?: array{'namespace'?: string, 'name'?: string, 'function'?: string, 'type'?: string, 'is_enabled'?: bool, 'created_at'?: string, 'updated_at'?: string, 'scheduled_details'?: array<string, mixed>, 'scheduled_runs'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/functions/namespaces/'.Transport::segment($namespaceId).'/triggers',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'functions_create_trigger',
            ['namespace_id' => $namespaceId],
        );

        return $response;
    }

    /**
     * DELETE /v2/functions/namespaces/{namespace_id}/triggers/{trigger_name}
     *
     * @return Response<null>
     */
    public function deleteTrigger(
        string $namespaceId,
        string $triggerName,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/functions/namespaces/'.Transport::segment($namespaceId).'/triggers/'.Transport::segment($triggerName),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'functions_delete_trigger',
            ['namespace_id' => $namespaceId, 'trigger_name' => $triggerName],
        );

        return $response;
    }

    /**
     * GET /v2/functions/namespaces/{namespace_id}/triggers/{trigger_name}
     *
     * @return Response<array{'trigger'?: array{'namespace'?: string, 'name'?: string, 'function'?: string, 'type'?: string, 'is_enabled'?: bool, 'created_at'?: string, 'updated_at'?: string, 'scheduled_details'?: array<string, mixed>, 'scheduled_runs'?: array<string, mixed>}}>
     */
    public function getTrigger(
        string $namespaceId,
        string $triggerName,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'trigger'?: array{'namespace'?: string, 'name'?: string, 'function'?: string, 'type'?: string, 'is_enabled'?: bool, 'created_at'?: string, 'updated_at'?: string, 'scheduled_details'?: array<string, mixed>, 'scheduled_runs'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/functions/namespaces/'.Transport::segment($namespaceId).'/triggers/'.Transport::segment($triggerName),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'functions_get_trigger',
            ['namespace_id' => $namespaceId, 'trigger_name' => $triggerName],
        );

        return $response;
    }

    /**
     * PUT /v2/functions/namespaces/{namespace_id}/triggers/{trigger_name}
     *
     * @return Response<array{'trigger'?: array{'namespace'?: string, 'name'?: string, 'function'?: string, 'type'?: string, 'is_enabled'?: bool, 'created_at'?: string, 'updated_at'?: string, 'scheduled_details'?: array<string, mixed>, 'scheduled_runs'?: array<string, mixed>}}>
     */
    public function updateTrigger(
        string $namespaceId,
        string $triggerName,
        UpdateTrigger $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'trigger'?: array{'namespace'?: string, 'name'?: string, 'function'?: string, 'type'?: string, 'is_enabled'?: bool, 'created_at'?: string, 'updated_at'?: string, 'scheduled_details'?: array<string, mixed>, 'scheduled_runs'?: array<string, mixed>}}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/functions/namespaces/'.Transport::segment($namespaceId).'/triggers/'.Transport::segment($triggerName),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'functions_update_trigger',
            ['namespace_id' => $namespaceId, 'trigger_name' => $triggerName],
        );

        return $response;
    }
}
