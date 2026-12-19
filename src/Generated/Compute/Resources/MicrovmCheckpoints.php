<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\MicrovmCheckpoints\CreateRequest;

final readonly class MicrovmCheckpoints
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/microvms/checkpoints
     *
     * @return Response<array{'checkpoints'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function list(
        ?int $page = null,
        ?int $perPage = null,
        ?string $microvmId = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'checkpoints'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/microvms/checkpoints',
            ['page' => $page, 'per_page' => $perPage, 'microvm_id' => $microvmId],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'microvmCheckpoints_list',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/microvms/checkpoints/{checkpoint_id}
     *
     * @return Response<null>
     */
    public function delete(
        string $checkpointId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/microvms/checkpoints/'.Transport::segment($checkpointId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'microvmCheckpoints_delete',
            ['checkpoint_id' => $checkpointId],
        );

        return $response;
    }

    /**
     * GET /v2/microvms/checkpoints/{checkpoint_id}
     *
     * @return Response<array{'checkpoint'?: array{'id'?: string, 'name'?: string, 'microvm_id'?: string, 'microvm_name'?: string, 'region'?: string, 'size'?: array<string, mixed>, 'status'?: string, 'failure_reason'?: string, 'egress_policy'?: array<string, mixed>, 'memory_bytes'?: int, 'disk_bytes'?: int, 'created_at'?: string}}>
     */
    public function get(
        string $checkpointId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'checkpoint'?: array{'id'?: string, 'name'?: string, 'microvm_id'?: string, 'microvm_name'?: string, 'region'?: string, 'size'?: array<string, mixed>, 'status'?: string, 'failure_reason'?: string, 'egress_policy'?: array<string, mixed>, 'memory_bytes'?: int, 'disk_bytes'?: int, 'created_at'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/microvms/checkpoints/'.Transport::segment($checkpointId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'microvmCheckpoints_get',
            ['checkpoint_id' => $checkpointId],
        );

        return $response;
    }

    /**
     * POST /v2/microvms/{microvm_id}/checkpoints
     *
     * @return Response<array{'checkpoint'?: array{'id'?: string, 'name'?: string, 'microvm_id'?: string, 'microvm_name'?: string, 'region'?: string, 'size'?: array<string, mixed>, 'status'?: string, 'failure_reason'?: string, 'egress_policy'?: array<string, mixed>, 'memory_bytes'?: int, 'disk_bytes'?: int, 'created_at'?: string}}>
     */
    public function create(
        string $microvmId,
        CreateRequest|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'checkpoint'?: array{'id'?: string, 'name'?: string, 'microvm_id'?: string, 'microvm_name'?: string, 'region'?: string, 'size'?: array<string, mixed>, 'status'?: string, 'failure_reason'?: string, 'egress_policy'?: array<string, mixed>, 'memory_bytes'?: int, 'disk_bytes'?: int, 'created_at'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/microvms/'.Transport::segment($microvmId).'/checkpoints',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'microvmCheckpoints_create',
            ['microvm_id' => $microvmId],
        );

        return $response;
    }
}
