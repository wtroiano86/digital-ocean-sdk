<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;

final readonly class Invoices
{
    public function __construct(private Transport $transport) {}

    /**
     * GET /v2/billing/my/invoices/preview
     *
     * @return Response<array{'invoice_uuid'?: string, 'billing_period'?: string, 'issue_date'?: string, 'invoice_generated_at'?: string, 'due_date'?: string, 'amount'?: string, 'usage_total'?: string, 'user_name'?: string, 'user_email'?: string, 'user_company'?: string, 'user_billing_address'?: array{'address_line1'?: string, 'address_line2'?: string, 'city'?: string, 'region'?: string, 'postal_code'?: string, 'country_iso2_code'?: string, 'created_at'?: string, 'updated_at'?: string}, 'product_charges'?: array{'name'?: string, 'amount'?: string, 'items'?: list<array<string, mixed>>}, 'overages'?: array{'name'?: string, 'amount'?: string, 'items'?: list<array<string, mixed>>}, 'credits'?: array{'name'?: string, 'amount'?: string, 'items'?: list<array<string, mixed>>}, 'discounts'?: array{'name'?: string, 'amount'?: string, 'items'?: list<array<string, mixed>>}, 'credits_and_adjustments'?: array{'name'?: string, 'amount'?: string, 'items'?: list<array<string, mixed>>}, 'taxes'?: array{'name'?: string, 'amount'?: string, 'items'?: list<array<string, mixed>>}}>
     */
    public function getPreview(
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'invoice_uuid'?: string, 'billing_period'?: string, 'issue_date'?: string, 'invoice_generated_at'?: string, 'due_date'?: string, 'amount'?: string, 'usage_total'?: string, 'user_name'?: string, 'user_email'?: string, 'user_company'?: string, 'user_billing_address'?: array{'address_line1'?: string, 'address_line2'?: string, 'city'?: string, 'region'?: string, 'postal_code'?: string, 'country_iso2_code'?: string, 'created_at'?: string, 'updated_at'?: string}, 'product_charges'?: array{'name'?: string, 'amount'?: string, 'items'?: list<array<string, mixed>>}, 'overages'?: array{'name'?: string, 'amount'?: string, 'items'?: list<array<string, mixed>>}, 'credits'?: array{'name'?: string, 'amount'?: string, 'items'?: list<array<string, mixed>>}, 'discounts'?: array{'name'?: string, 'amount'?: string, 'items'?: list<array<string, mixed>>}, 'credits_and_adjustments'?: array{'name'?: string, 'amount'?: string, 'items'?: list<array<string, mixed>>}, 'taxes'?: array{'name'?: string, 'amount'?: string, 'items'?: list<array<string, mixed>>}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/billing/my/invoices/preview',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'invoices_get_preview',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/customers/my/invoices
     *
     * @return Response<array{'invoices'?: list<array<string, mixed>>, 'invoice_preview'?: array{'invoice_uuid'?: string, 'invoice_id'?: string, 'amount'?: string, 'invoice_period'?: string, 'updated_at'?: string}, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function list(
        ?int $perPage = null,
        ?int $page = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'invoices'?: list<array<string, mixed>>, 'invoice_preview'?: array{'invoice_uuid'?: string, 'invoice_id'?: string, 'amount'?: string, 'invoice_period'?: string, 'updated_at'?: string}, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/customers/my/invoices',
            ['per_page' => $perPage, 'page' => $page],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'invoices_list',
            [],
        );

        return $response;
    }

    /**
     * GET /v2/customers/my/invoices/{invoice_uuid}
     *
     * @return Response<array{'invoice_items'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}>
     */
    public function getByUUID(
        string $invoiceUuid,
        ?int $perPage = null,
        ?int $page = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'invoice_items'?: list<array<string, mixed>>, 'links'?: array{'pages'?: array<string, mixed>|mixed}, 'meta': array{'total': int}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/customers/my/invoices/'.Transport::segment($invoiceUuid),
            ['per_page' => $perPage, 'page' => $page],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'invoices_get_byUUID',
            ['invoice_uuid' => $invoiceUuid],
        );

        return $response;
    }

    /**
     * GET /v2/customers/my/invoices/{invoice_uuid}/csv
     *
     * @return Response<mixed>
     */
    public function getCsvByUUID(
        string $invoiceUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<mixed> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/customers/my/invoices/'.Transport::segment($invoiceUuid).'/csv',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'invoices_get_csvByUUID',
            ['invoice_uuid' => $invoiceUuid],
        );

        return $response;
    }

    /**
     * GET /v2/customers/my/invoices/{invoice_uuid}/pdf
     *
     * @return Response<mixed>
     */
    public function getPdfByUUID(
        string $invoiceUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<mixed> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/customers/my/invoices/'.Transport::segment($invoiceUuid).'/pdf',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'invoices_get_pdfByUUID',
            ['invoice_uuid' => $invoiceUuid],
        );

        return $response;
    }

    /**
     * GET /v2/customers/my/invoices/{invoice_uuid}/summary
     *
     * @return Response<array{'invoice_uuid'?: string, 'invoice_id'?: string, 'billing_period'?: string, 'amount'?: string, 'user_name'?: string, 'user_billing_address'?: array{'address_line1'?: string, 'address_line2'?: string, 'city'?: string, 'region'?: string, 'postal_code'?: string, 'country_iso2_code'?: string, 'created_at'?: string, 'updated_at'?: string}, 'user_company'?: string, 'user_email'?: string, 'product_charges'?: array{'name'?: string, 'amount'?: string, 'items'?: list<array<string, mixed>>}, 'overages'?: array{'name'?: string, 'amount'?: string}, 'taxes'?: array{'name'?: string, 'amount'?: string}, 'credits_and_adjustments'?: array{'name'?: string, 'amount'?: string}}>
     */
    public function getSummaryByUUID(
        string $invoiceUuid,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'invoice_uuid'?: string, 'invoice_id'?: string, 'billing_period'?: string, 'amount'?: string, 'user_name'?: string, 'user_billing_address'?: array{'address_line1'?: string, 'address_line2'?: string, 'city'?: string, 'region'?: string, 'postal_code'?: string, 'country_iso2_code'?: string, 'created_at'?: string, 'updated_at'?: string}, 'user_company'?: string, 'user_email'?: string, 'product_charges'?: array{'name'?: string, 'amount'?: string, 'items'?: list<array<string, mixed>>}, 'overages'?: array{'name'?: string, 'amount'?: string}, 'taxes'?: array{'name'?: string, 'amount'?: string}, 'credits_and_adjustments'?: array{'name'?: string, 'amount'?: string}}> $response */
        $response = $this->transport->request(
            'GET',
            'https://api.digitalocean.com'.'/v2/customers/my/invoices/'.Transport::segment($invoiceUuid).'/summary',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'invoices_get_summaryByUUID',
            ['invoice_uuid' => $invoiceUuid],
        );

        return $response;
    }
}
