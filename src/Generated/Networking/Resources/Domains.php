<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\Domains\Domain;
use WTroiano\DigitalOcean\Requests\Domains\DomainRecord;
use WTroiano\DigitalOcean\Requests\Domains\DomainRecordA;
use WTroiano\DigitalOcean\Requests\Domains\DomainRecordAaaa;
use WTroiano\DigitalOcean\Requests\Domains\DomainRecordCaa;
use WTroiano\DigitalOcean\Requests\Domains\DomainRecordCname;
use WTroiano\DigitalOcean\Requests\Domains\DomainRecordMx;
use WTroiano\DigitalOcean\Requests\Domains\DomainRecordNs;
use WTroiano\DigitalOcean\Requests\Domains\DomainRecordSoa;
use WTroiano\DigitalOcean\Requests\Domains\DomainRecordSrv;
use WTroiano\DigitalOcean\Requests\Domains\DomainRecordTxt;

final readonly class Domains
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/domains
     *
     * @return Response<array{'domains': list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function list(
        ?int $perPage = null,
        ?int $page = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'domains': list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/domains',
            ['per_page' => $perPage, 'page' => $page],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'domains_list',
            [],
        );

        return $response;
    }

    /**
     * POST /v2/domains
     *
     * @return Response<array{'domain'?: array{'name'?: string, 'ip_address'?: string, 'ttl'?: int|null, 'zone_file'?: string|null}}>
     */
    public function create(
        Domain|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'domain'?: array{'name'?: string, 'ip_address'?: string, 'ttl'?: int|null, 'zone_file'?: string|null}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/domains',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'domains_create',
            [],
        );

        return $response;
    }

    /**
     * DELETE /v2/domains/{domain_name}
     *
     * @return Response<null>
     */
    public function delete(
        string $domainName,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/domains/'.Transport::segment($domainName),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'domains_delete',
            ['domain_name' => $domainName],
        );

        return $response;
    }

    /**
     * GET /v2/domains/{domain_name}
     *
     * @return Response<array{'domain'?: array{'name'?: string, 'ip_address'?: string, 'ttl'?: int|null, 'zone_file'?: string|null}}>
     */
    public function get(
        string $domainName,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'domain'?: array{'name'?: string, 'ip_address'?: string, 'ttl'?: int|null, 'zone_file'?: string|null}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/domains/'.Transport::segment($domainName),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'domains_get',
            ['domain_name' => $domainName],
        );

        return $response;
    }

    /**
     * GET /v2/domains/{domain_name}/records
     *
     * @param  'A'|'AAAA'|'CAA'|'CNAME'|'MX'|'NS'|'SOA'|'SRV'|'TXT'|null  $type
     * @return Response<array{'domain_records'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function listRecords(
        string $domainName,
        ?string $name = null,
        ?string $type = null,
        ?int $perPage = null,
        ?int $page = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'domain_records'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/domains/'.Transport::segment($domainName).'/records',
            ['name' => $name, 'type' => $type, 'per_page' => $perPage, 'page' => $page],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'domains_list_records',
            ['domain_name' => $domainName],
        );

        return $response;
    }

    /**
     * POST /v2/domains/{domain_name}/records
     *
     * @return Response<array{'domain_record'?: array{'id'?: int, 'type': string, 'name'?: string, 'data'?: string, 'priority'?: int|null, 'port'?: int|null, 'ttl'?: int, 'weight'?: int|null, 'flags'?: int|null, 'tag'?: string|null}}>
     */
    public function createRecord(
        string $domainName,
        DomainRecordA|DomainRecordAaaa|DomainRecordCaa|DomainRecordCname|DomainRecordMx|DomainRecordNs|DomainRecordSoa|DomainRecordSrv|DomainRecordTxt|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'domain_record'?: array{'id'?: int, 'type': string, 'name'?: string, 'data'?: string, 'priority'?: int|null, 'port'?: int|null, 'ttl'?: int, 'weight'?: int|null, 'flags'?: int|null, 'tag'?: string|null}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://api.digitalocean.com'.'/v2/domains/'.Transport::segment($domainName).'/records',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'domains_create_record',
            ['domain_name' => $domainName],
        );

        return $response;
    }

    /**
     * DELETE /v2/domains/{domain_name}/records/{domain_record_id}
     *
     * @return Response<null>
     */
    public function deleteRecord(
        string $domainName,
        int $domainRecordId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'DELETE',
            'https://api.digitalocean.com'.'/v2/domains/'.Transport::segment($domainName).'/records/'.Transport::segment($domainRecordId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'domains_delete_record',
            ['domain_name' => $domainName, 'domain_record_id' => $domainRecordId],
        );

        return $response;
    }

    /**
     * GET /v2/domains/{domain_name}/records/{domain_record_id}
     *
     * @return Response<array{'domain_record'?: array{'id'?: int, 'type': string, 'name'?: string, 'data'?: string, 'priority'?: int|null, 'port'?: int|null, 'ttl'?: int, 'weight'?: int|null, 'flags'?: int|null, 'tag'?: string|null}}>
     */
    public function getRecord(
        string $domainName,
        int $domainRecordId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'domain_record'?: array{'id'?: int, 'type': string, 'name'?: string, 'data'?: string, 'priority'?: int|null, 'port'?: int|null, 'ttl'?: int, 'weight'?: int|null, 'flags'?: int|null, 'tag'?: string|null}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/domains/'.Transport::segment($domainName).'/records/'.Transport::segment($domainRecordId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'domains_get_record',
            ['domain_name' => $domainName, 'domain_record_id' => $domainRecordId],
        );

        return $response;
    }

    /**
     * PATCH /v2/domains/{domain_name}/records/{domain_record_id}
     *
     * @return Response<array{'domain_record'?: array{'id'?: int, 'type': string, 'name'?: string, 'data'?: string, 'priority'?: int|null, 'port'?: int|null, 'ttl'?: int, 'weight'?: int|null, 'flags'?: int|null, 'tag'?: string|null}}>
     */
    public function patchRecord(
        string $domainName,
        int $domainRecordId,
        DomainRecord|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'domain_record'?: array{'id'?: int, 'type': string, 'name'?: string, 'data'?: string, 'priority'?: int|null, 'port'?: int|null, 'ttl'?: int, 'weight'?: int|null, 'flags'?: int|null, 'tag'?: string|null}}> $response */
        $response = $this->transport->request(
            'PATCH',
            'https://api.digitalocean.com'.'/v2/domains/'.Transport::segment($domainName).'/records/'.Transport::segment($domainRecordId),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'domains_patch_record',
            ['domain_name' => $domainName, 'domain_record_id' => $domainRecordId],
        );

        return $response;
    }

    /**
     * PUT /v2/domains/{domain_name}/records/{domain_record_id}
     *
     * @return Response<array{'domain_record'?: array{'id'?: int, 'type': string, 'name'?: string, 'data'?: string, 'priority'?: int|null, 'port'?: int|null, 'ttl'?: int, 'weight'?: int|null, 'flags'?: int|null, 'tag'?: string|null}}>
     */
    public function updateRecord(
        string $domainName,
        int $domainRecordId,
        DomainRecord|Omitted $body = Omitted::Value,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'domain_record'?: array{'id'?: int, 'type': string, 'name'?: string, 'data'?: string, 'priority'?: int|null, 'port'?: int|null, 'ttl'?: int, 'weight'?: int|null, 'flags'?: int|null, 'tag'?: string|null}}> $response */
        $response = $this->transport->request(
            'PUT',
            'https://api.digitalocean.com'.'/v2/domains/'.Transport::segment($domainName).'/records/'.Transport::segment($domainRecordId),
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'domains_update_record',
            ['domain_name' => $domainName, 'domain_record_id' => $domainRecordId],
        );

        return $response;
    }
}
