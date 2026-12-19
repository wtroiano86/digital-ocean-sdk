<?php

declare(strict_types=1);

namespace WTroiano\DigitalOcean\Exceptions;

use Illuminate\Http\Client\Response as HttpResponse;
use RuntimeException;

final class ApiException extends RuntimeException
{
    public function __construct(public readonly HttpResponse $response, public readonly ?string $requestId, public readonly ?string $errorCode, public readonly ?string $apiMessage)
    {
        $status = $response->status();
        parent::__construct(sprintf('DigitalOcean returned HTTP %d (%s).', $status, $errorCode ?? 'unknown error'), $status);
    }
}
