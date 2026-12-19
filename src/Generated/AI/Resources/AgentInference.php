<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\AgentInference\ChatCompletionRequest;

final readonly class AgentInference
{
    public function __construct(private Transport $transport) {}

    /**
     * POST /api/v1/chat/completions
     *
     * @return Response<array{'id': string, 'choices': list<array<string, mixed>>, 'created': int, 'model': string, 'object': string, 'usage'?: array{'completion_tokens': int, 'prompt_tokens': int, 'cache_created_input_tokens': int, 'cache_creation': array<string, mixed>, 'cache_read_input_tokens': int, 'total_tokens': int}}>
     */
    public function createChatCompletion(
        bool $agent,
        string $agentHost,
        ChatCompletionRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'id': string, 'choices': list<array<string, mixed>>, 'created': int, 'model': string, 'object': string, 'usage'?: array{'completion_tokens': int, 'prompt_tokens': int, 'cache_created_input_tokens': int, 'cache_creation': array<string, mixed>, 'cache_read_input_tokens': int, 'total_tokens': int}}> $response */
        $response = $this->transport->request(
            'POST',
            Transport::agentUrl($agentHost).'/api/v1/chat/completions',
            ['agent' => $agent],
            [],
            $body,
            $options,
            'application/json',
            true,
            'agentInference_create_chat_completion',
            [],
        );

        return $response;
    }
}
