<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\PartnerAttachments\PartnerAttachmentUpdatable0;
use WTroiano\DigitalOcean\Requests\PartnerAttachments\PartnerAttachmentUpdatable1;
use WTroiano\DigitalOcean\Requests\PartnerAttachments\PartnerAttachmentUpdatable2;
use WTroiano\DigitalOcean\Requests\PartnerAttachments\PartnerAttachmentWritable;

final readonly class PartnerAttachments
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/partner_network_connect/attachments
     *
     * @return Response<array{'partner_attachments'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function list(
        ?int $perPage = null,
        ?int $page = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'partner_attachments'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/partner_network_connect/attachments',
            ['per_page' => $perPage, 'page' => $page],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'partnerAttachments_list',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/partner_network_connect/attachments
     *
     * @return Response<array{'partner_attachment'?: array{'id'?: string, 'name'?: string, 'state'?: string, 'connection_bandwidth_in_mbps'?: int, 'region'?: string, 'naas_provider'?: string, 'vpc_ids'?: list<string>, 'bgp'?: array<string, mixed>, 'created_at'?: string, 'parent_uuid'?: string, 'children'?: list<string>}}>
     */
    public function create(
        PartnerAttachmentWritable|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'partner_attachment'?: array{'id'?: string, 'name'?: string, 'state'?: string, 'connection_bandwidth_in_mbps'?: int, 'region'?: string, 'naas_provider'?: string, 'vpc_ids'?: list<string>, 'bgp'?: array<string, mixed>, 'created_at'?: string, 'parent_uuid'?: string, 'children'?: list<string>}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/partner_network_connect/attachments',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'partnerAttachments_create',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/partner_network_connect/attachments/{pa_id}
     *
     * @return Response<array{'partner_attachment'?: array{'id'?: string, 'name'?: string, 'state'?: string, 'connection_bandwidth_in_mbps'?: int, 'region'?: string, 'naas_provider'?: string, 'vpc_ids'?: list<string>, 'bgp'?: array<string, mixed>, 'created_at'?: string, 'parent_uuid'?: string, 'children'?: list<string>}}>
     */
    public function delete(
        string $paId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'partner_attachment'?: array{'id'?: string, 'name'?: string, 'state'?: string, 'connection_bandwidth_in_mbps'?: int, 'region'?: string, 'naas_provider'?: string, 'vpc_ids'?: list<string>, 'bgp'?: array<string, mixed>, 'created_at'?: string, 'parent_uuid'?: string, 'children'?: list<string>}}> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/partner_network_connect/attachments/'.Transport::segment($paId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'partnerAttachments_delete',
            ['pa_id' => $paId],
        );

        return $response;
    }

    /**
     * GET /v2/partner_network_connect/attachments/{pa_id}
     *
     * @return Response<array{'partner_attachment'?: array{'id'?: string, 'name'?: string, 'state'?: string, 'connection_bandwidth_in_mbps'?: int, 'region'?: string, 'naas_provider'?: string, 'vpc_ids'?: list<string>, 'bgp'?: array<string, mixed>, 'created_at'?: string, 'parent_uuid'?: string, 'children'?: list<string>}}>
     */
    public function get(
        string $paId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'partner_attachment'?: array{'id'?: string, 'name'?: string, 'state'?: string, 'connection_bandwidth_in_mbps'?: int, 'region'?: string, 'naas_provider'?: string, 'vpc_ids'?: list<string>, 'bgp'?: array<string, mixed>, 'created_at'?: string, 'parent_uuid'?: string, 'children'?: list<string>}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/partner_network_connect/attachments/'.Transport::segment($paId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'partnerAttachments_get',
            ['pa_id' => $paId],
        );

        return $response;
    }

    /**
     * PATCH /v2/partner_network_connect/attachments/{pa_id}
     *
     * @return Response<array{'partner_attachment'?: array{'id'?: string, 'name'?: string, 'state'?: string, 'connection_bandwidth_in_mbps'?: int, 'region'?: string, 'naas_provider'?: string, 'vpc_ids'?: list<string>, 'bgp'?: array<string, mixed>, 'created_at'?: string, 'parent_uuid'?: string, 'children'?: list<string>}}>
     */
    public function patch(
        string $paId,
        PartnerAttachmentUpdatable0|PartnerAttachmentUpdatable1|PartnerAttachmentUpdatable2|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'partner_attachment'?: array{'id'?: string, 'name'?: string, 'state'?: string, 'connection_bandwidth_in_mbps'?: int, 'region'?: string, 'naas_provider'?: string, 'vpc_ids'?: list<string>, 'bgp'?: array<string, mixed>, 'created_at'?: string, 'parent_uuid'?: string, 'children'?: list<string>}}> $response */
        $response = $this->transport->request(
            'PATCH',
            'https://api.digitalocean.com'.'/v2/partner_network_connect/attachments/'.Transport::segment($paId),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'partnerAttachments_patch',
            ['pa_id' => $paId],
        );

        return $response;
    }

    /**
     * GET /v2/partner_network_connect/attachments/{pa_id}/bgp_auth_key
     *
     * @return Response<array{'bgp_auth_key'?: array<string, mixed>}>
     */
    public function getBgpAuthKey(
        string $paId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'bgp_auth_key'?: array<string, mixed>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/partner_network_connect/attachments/'.Transport::segment($paId).'/bgp_auth_key',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'partnerAttachments_get_bgp_auth_key',
            ['pa_id' => $paId],
        );

        return $response;
    }

    /**
     * GET /v2/partner_network_connect/attachments/{pa_id}/remote_routes
     *
     * @return Response<array{'remote_routes'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function listRemoteRoutes(
        string $paId,
        ?int $perPage = null,
        ?int $page = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'remote_routes'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/partner_network_connect/attachments/'.Transport::segment($paId).'/remote_routes',
            ['per_page' => $perPage, 'page' => $page],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'partnerAttachments_list_remote_routes',
            ['pa_id' => $paId],
        );

        return $response;
    }

    /**
     * GET /v2/partner_network_connect/attachments/{pa_id}/service_key
     *
     * @return Response<array{'service_key'?: array<string, mixed>}>
     */
    public function getServiceKey(
        string $paId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'service_key'?: array<string, mixed>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/partner_network_connect/attachments/'.Transport::segment($paId).'/service_key',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'partnerAttachments_get_service_key',
            ['pa_id' => $paId],
        );

        return $response;
    }

    /**
     * POST /v2/partner_network_connect/attachments/{pa_id}/service_key
     *
     * @return Response<array<string, mixed>>
     */
    public function createServiceKey(
        string $paId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array<string, mixed>> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/partner_network_connect/attachments/'.Transport::segment($paId).'/service_key',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'partnerAttachments_create_service_key',
            ['pa_id' => $paId],
        );

        return $response;
    }
}
