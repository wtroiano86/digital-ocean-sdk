<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\Certificates\CertificateRequestCustom;
use WTroiano\DigitalOcean\Requests\Certificates\CertificateRequestLetsEncrypt;

final readonly class Certificates
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/certificates
     *
     * @return Response<array{'certificates'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function list(
        ?int $perPage = null,
        ?int $page = null,
        ?string $name = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'certificates'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/certificates',
            ['per_page' => $perPage, 'page' => $page, 'name' => $name],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'certificates_list',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/certificates
     *
     * @return Response<array{'certificate'?: array{'id'?: string, 'name'?: string, 'not_after'?: string, 'sha1_fingerprint'?: string, 'created_at'?: string, 'dns_names'?: list<string>, 'state'?: string, 'type'?: string}}>
     */
    public function create(
        CertificateRequestLetsEncrypt|CertificateRequestCustom $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'certificate'?: array{'id'?: string, 'name'?: string, 'not_after'?: string, 'sha1_fingerprint'?: string, 'created_at'?: string, 'dns_names'?: list<string>, 'state'?: string, 'type'?: string}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/certificates',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'certificates_create',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/certificates/{certificate_id}
     *
     * @return Response<null>
     */
    public function delete(
        string $certificateId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/certificates/'.Transport::segment($certificateId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'certificates_delete',
            ['certificate_id' => $certificateId],
        );

        return $response;
    }

    /**
     * GET /v2/certificates/{certificate_id}
     *
     * @return Response<array{'certificate'?: array{'id'?: string, 'name'?: string, 'not_after'?: string, 'sha1_fingerprint'?: string, 'created_at'?: string, 'dns_names'?: list<string>, 'state'?: string, 'type'?: string}}>
     */
    public function get(
        string $certificateId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'certificate'?: array{'id'?: string, 'name'?: string, 'not_after'?: string, 'sha1_fingerprint'?: string, 'created_at'?: string, 'dns_names'?: list<string>, 'state'?: string, 'type'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/certificates/'.Transport::segment($certificateId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'certificates_get',
            ['certificate_id' => $certificateId],
        );

        return $response;
    }
}
