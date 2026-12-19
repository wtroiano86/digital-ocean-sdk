<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use Psr\Http\Message\StreamInterface;
use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\Microvms\ExecRequest;
use WTroiano\DigitalOcean\Requests\Microvms\MicrovmCreate;
use WTroiano\DigitalOcean\Requests\Microvms\MicrovmUpdate;

final readonly class Microvms
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/microvms
     *
     * @return Response<array{'microvms'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function list(
        ?int $page = null,
        ?int $perPage = null,
        ?string $region = null,
        ?string $name = null,
        ?string $tagName = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'microvms'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/microvms',
            ['page' => $page, 'per_page' => $perPage, 'region' => $region, 'name' => $name, 'tag_name' => $tagName],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'microvms_list',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/microvms
     *
     * @return Response<array{'microvm'?: array{'id'?: string, 'name'?: string, 'region'?: string, 'size'?: array<string, mixed>, 'source'?: array<string, mixed>, 'state'?: string, 'failure_reason'?: string, 'networking'?: string, 'egress_policy'?: array<string, mixed>, 'auto_pause'?: array<string, mixed>, 'auto_resume'?: bool, 'privileged'?: bool, 'image_mounts'?: list<array<string, mixed>>, 'http_protocol'?: string|null, 'ports'?: list<int>, 'urls'?: list<array<string, mixed>>, 'created_at'?: string, 'tags'?: list<string>, 'project_id'?: string}}>
     */
    public function create(
        MicrovmCreate $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'microvm'?: array{'id'?: string, 'name'?: string, 'region'?: string, 'size'?: array<string, mixed>, 'source'?: array<string, mixed>, 'state'?: string, 'failure_reason'?: string, 'networking'?: string, 'egress_policy'?: array<string, mixed>, 'auto_pause'?: array<string, mixed>, 'auto_resume'?: bool, 'privileged'?: bool, 'image_mounts'?: list<array<string, mixed>>, 'http_protocol'?: string|null, 'ports'?: list<int>, 'urls'?: list<array<string, mixed>>, 'created_at'?: string, 'tags'?: list<string>, 'project_id'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/microvms',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'microvms_create',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/microvms/options
     *
     * @return Response<array{'default_region'?: string, 'sizes'?: list<array<string, mixed>>, 'resource_pricing'?: array{'price_per_vcpu_hour'?: float, 'price_per_gib_memory_hour'?: float, 'price_per_gib_storage_month'?: float, 'price_per_gib_bandwidth'?: float}, 'account_limits'?: array{'max_total_count'?: int, 'max_memory_bytes'?: int, 'max_disk_bytes'?: int, 'max_idle_timeout_seconds'?: int}, 'features'?: list<array<string, mixed>>}>
     */
    public function getOptions(
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'default_region'?: string, 'sizes'?: list<array<string, mixed>>, 'resource_pricing'?: array{'price_per_vcpu_hour'?: float, 'price_per_gib_memory_hour'?: float, 'price_per_gib_storage_month'?: float, 'price_per_gib_bandwidth'?: float}, 'account_limits'?: array{'max_total_count'?: int, 'max_memory_bytes'?: int, 'max_disk_bytes'?: int, 'max_idle_timeout_seconds'?: int}, 'features'?: list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/microvms/options',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'microvms_get_options',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/microvms/{microvm_id}
     *
     * @return Response<null>
     */
    public function delete(
        string $microvmId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/microvms/'.Transport::segment($microvmId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'microvms_delete',
            ['microvm_id' => $microvmId],
        );

        return $response;
    }

    /**
     * GET /v2/microvms/{microvm_id}
     *
     * @return Response<array{'microvm'?: array{'id'?: string, 'name'?: string, 'region'?: string, 'size'?: array<string, mixed>, 'source'?: array<string, mixed>, 'state'?: string, 'failure_reason'?: string, 'networking'?: string, 'egress_policy'?: array<string, mixed>, 'auto_pause'?: array<string, mixed>, 'auto_resume'?: bool, 'privileged'?: bool, 'image_mounts'?: list<array<string, mixed>>, 'http_protocol'?: string|null, 'ports'?: list<int>, 'urls'?: list<array<string, mixed>>, 'created_at'?: string, 'tags'?: list<string>, 'project_id'?: string}}>
     */
    public function get(
        string $microvmId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'microvm'?: array{'id'?: string, 'name'?: string, 'region'?: string, 'size'?: array<string, mixed>, 'source'?: array<string, mixed>, 'state'?: string, 'failure_reason'?: string, 'networking'?: string, 'egress_policy'?: array<string, mixed>, 'auto_pause'?: array<string, mixed>, 'auto_resume'?: bool, 'privileged'?: bool, 'image_mounts'?: list<array<string, mixed>>, 'http_protocol'?: string|null, 'ports'?: list<int>, 'urls'?: list<array<string, mixed>>, 'created_at'?: string, 'tags'?: list<string>, 'project_id'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/microvms/'.Transport::segment($microvmId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'microvms_get',
            ['microvm_id' => $microvmId],
        );

        return $response;
    }

    /**
     * PATCH /v2/microvms/{microvm_id}
     *
     * @return Response<array{'microvm'?: array{'id'?: string, 'name'?: string, 'region'?: string, 'size'?: array<string, mixed>, 'source'?: array<string, mixed>, 'state'?: string, 'failure_reason'?: string, 'networking'?: string, 'egress_policy'?: array<string, mixed>, 'auto_pause'?: array<string, mixed>, 'auto_resume'?: bool, 'privileged'?: bool, 'image_mounts'?: list<array<string, mixed>>, 'http_protocol'?: string|null, 'ports'?: list<int>, 'urls'?: list<array<string, mixed>>, 'created_at'?: string, 'tags'?: list<string>, 'project_id'?: string}}>
     */
    public function update(
        string $microvmId,
        MicrovmUpdate $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'microvm'?: array{'id'?: string, 'name'?: string, 'region'?: string, 'size'?: array<string, mixed>, 'source'?: array<string, mixed>, 'state'?: string, 'failure_reason'?: string, 'networking'?: string, 'egress_policy'?: array<string, mixed>, 'auto_pause'?: array<string, mixed>, 'auto_resume'?: bool, 'privileged'?: bool, 'image_mounts'?: list<array<string, mixed>>, 'http_protocol'?: string|null, 'ports'?: list<int>, 'urls'?: list<array<string, mixed>>, 'created_at'?: string, 'tags'?: list<string>, 'project_id'?: string}}> $response */
        $response = $this->transport->request(
            'PATCH',
            'https://api.digitalocean.com'.'/v2/microvms/'.Transport::segment($microvmId),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'microvms_update',
            ['microvm_id' => $microvmId],
        );

        return $response;
    }

    /**
     * GET /v2/microvms/{microvm_id}/console
     *
     * @return Response<mixed>
     */
    public function getConsole(
        string $microvmId,
        ?int $rows = null,
        ?int $cols = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<mixed> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/microvms/'.Transport::segment($microvmId).'/console',
            ['rows' => $rows, 'cols' => $cols],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'microvms_get_console',
            ['microvm_id' => $microvmId],
        );

        return $response;
    }

    /**
     * POST /v2/microvms/{microvm_id}/exec
     *
     * @return Response<array{'stdout'?: string, 'stderr'?: string, 'output_encoding'?: string, 'exit_code'?: int, 'truncated'?: bool}>
     */
    public function runCommand(
        string $microvmId,
        ExecRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'stdout'?: string, 'stderr'?: string, 'output_encoding'?: string, 'exit_code'?: int, 'truncated'?: bool}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/microvms/'.Transport::segment($microvmId).'/exec',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'microvms_run_command',
            ['microvm_id' => $microvmId],
        );

        return $response;
    }

    /**
     * GET /v2/microvms/{microvm_id}/files
     *
     * @return Response<mixed>
     */
    public function getFile(
        string $microvmId,
        string $path,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<mixed> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/microvms/'.Transport::segment($microvmId).'/files',
            ['path' => $path],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'microvms_get_file',
            ['microvm_id' => $microvmId],
        );

        return $response;
    }

    /**
     * PUT /v2/microvms/{microvm_id}/files
     *
     * @return Response<array{'path': string, 'size_bytes': int, 'sha256': string, 'mode'?: string, 'uid'?: int, 'gid'?: int}>
     */
    public function uploadFile(
        string $microvmId,
        string $path,
        string|StreamInterface $body,
        ?string $mode = null,
        ?int $uid = null,
        ?int $gid = null,
        ?string $sha256 = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'path': string, 'size_bytes': int, 'sha256': string, 'mode'?: string, 'uid'?: int, 'gid'?: int}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/microvms/'.Transport::segment($microvmId).'/files',
            ['path' => $path, 'mode' => $mode, 'uid' => $uid, 'gid' => $gid, 'sha256' => $sha256],
            [],
            $body,
            $options,
            'application/octet-stream',
            true,
            'microvms_upload_file',
            ['microvm_id' => $microvmId],
        );

        return $response;
    }

    /**
     * POST /v2/microvms/{microvm_id}/pause
     *
     * @return Response<array{'microvm'?: array{'id'?: string, 'name'?: string, 'region'?: string, 'size'?: array<string, mixed>, 'source'?: array<string, mixed>, 'state'?: string, 'failure_reason'?: string, 'networking'?: string, 'egress_policy'?: array<string, mixed>, 'auto_pause'?: array<string, mixed>, 'auto_resume'?: bool, 'privileged'?: bool, 'image_mounts'?: list<array<string, mixed>>, 'http_protocol'?: string|null, 'ports'?: list<int>, 'urls'?: list<array<string, mixed>>, 'created_at'?: string}}>
     */
    public function postPause(
        string $microvmId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'microvm'?: array{'id'?: string, 'name'?: string, 'region'?: string, 'size'?: array<string, mixed>, 'source'?: array<string, mixed>, 'state'?: string, 'failure_reason'?: string, 'networking'?: string, 'egress_policy'?: array<string, mixed>, 'auto_pause'?: array<string, mixed>, 'auto_resume'?: bool, 'privileged'?: bool, 'image_mounts'?: list<array<string, mixed>>, 'http_protocol'?: string|null, 'ports'?: list<int>, 'urls'?: list<array<string, mixed>>, 'created_at'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/microvms/'.Transport::segment($microvmId).'/pause',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'microvms_post_pause',
            ['microvm_id' => $microvmId],
        );

        return $response;
    }

    /**
     * GET /v2/microvms/{microvm_id}/port_forward
     *
     * @return Response<mixed>
     */
    public function getPortForward(
        string $microvmId,
        int $port,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<mixed> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/microvms/'.Transport::segment($microvmId).'/port_forward',
            ['port' => $port],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'microvms_get_port_forward',
            ['microvm_id' => $microvmId],
        );

        return $response;
    }

    /**
     * POST /v2/microvms/{microvm_id}/resume
     *
     * @return Response<array{'microvm'?: array{'id'?: string, 'name'?: string, 'region'?: string, 'size'?: array<string, mixed>, 'source'?: array<string, mixed>, 'state'?: string, 'failure_reason'?: string, 'networking'?: string, 'egress_policy'?: array<string, mixed>, 'auto_pause'?: array<string, mixed>, 'auto_resume'?: bool, 'privileged'?: bool, 'image_mounts'?: list<array<string, mixed>>, 'http_protocol'?: string|null, 'ports'?: list<int>, 'urls'?: list<array<string, mixed>>, 'created_at'?: string}}>
     */
    public function postResume(
        string $microvmId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'microvm'?: array{'id'?: string, 'name'?: string, 'region'?: string, 'size'?: array<string, mixed>, 'source'?: array<string, mixed>, 'state'?: string, 'failure_reason'?: string, 'networking'?: string, 'egress_policy'?: array<string, mixed>, 'auto_pause'?: array<string, mixed>, 'auto_resume'?: bool, 'privileged'?: bool, 'image_mounts'?: list<array<string, mixed>>, 'http_protocol'?: string|null, 'ports'?: list<int>, 'urls'?: list<array<string, mixed>>, 'created_at'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/microvms/'.Transport::segment($microvmId).'/resume',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'microvms_post_resume',
            ['microvm_id' => $microvmId],
        );

        return $response;
    }
}
