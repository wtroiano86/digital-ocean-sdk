<?php

declare(strict_types=1);

// Generated from openapi/ by scripts/generate.py.

namespace WTroiano\DigitalOcean\Resources;

use Psr\Http\Message\StreamInterface;
use WTroiano\DigitalOcean\Enums\Omitted;
use WTroiano\DigitalOcean\Http\RequestOptions;
use WTroiano\DigitalOcean\Http\Response;
use WTroiano\DigitalOcean\Http\Transport;
use WTroiano\DigitalOcean\Requests\Inference\AsyncInvokeRequest;
use WTroiano\DigitalOcean\Requests\Inference\BatchCreateRequest;
use WTroiano\DigitalOcean\Requests\Inference\BatchFileCreateRequest;
use WTroiano\DigitalOcean\Requests\Inference\ChatCompletionRequest;
use WTroiano\DigitalOcean\Requests\Inference\CreateImageRequest;
use WTroiano\DigitalOcean\Requests\Inference\CreateResponseRequest;
use WTroiano\DigitalOcean\Requests\Inference\CreateSpeechRequest;
use WTroiano\DigitalOcean\Requests\Inference\CreateVideoRequest;
use WTroiano\DigitalOcean\Requests\Inference\EmbeddingsRequest;
use WTroiano\DigitalOcean\Requests\Inference\MessagesCreateRequest;
use WTroiano\DigitalOcean\Requests\Inference\SystemoneRequest;

final readonly class Inference
{
    public function __construct(private Transport $transport) {}

    /**
     * PUT /<upload_url>
     *
     * @return Response<null>
     */
    public function uploadBatchFile(
        string $uploadUrl,
        string|StreamInterface $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<null> $response */
        $response = $this->transport->request(
            'PUT',
            Transport::uploadUrl($uploadUrl),
            [],
            [],
            $body,
            $options,
            'application/octet-stream',
            false,
            'inference_upload_batch_file',
            [],
        );

        return $response;
    }

    /**
     * POST /v1/async-invoke
     *
     * @return Response<array{'request_id': string, 'status': string, 'model_id': string, 'created_at': string, 'started_at'?: string|null, 'completed_at'?: string|null, 'output'?: array<string, mixed>|null, 'error'?: string|null}>
     */
    public function createAsyncInvoke(
        AsyncInvokeRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'request_id': string, 'status': string, 'model_id': string, 'created_at': string, 'started_at'?: string|null, 'completed_at'?: string|null, 'output'?: array<string, mixed>|null, 'error'?: string|null}> $response */
        $response = $this->transport->request(
            'POST',
            'https://inference.do-ai.run'.'/v1/async-invoke',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'inference_create_async_invoke',
            [],
        );

        return $response;
    }

    /**
     * POST /v1/audio/speech
     *
     * @return Response<array{'created'?: int, 'data': list<array<string, mixed>>}>
     */
    public function createSpeech(
        CreateSpeechRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'created'?: int, 'data': list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'POST',
            'https://inference.do-ai.run'.'/v1/audio/speech',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'inference_create_speech',
            [],
        );

        return $response;
    }

    /**
     * GET /v1/batches
     *
     * @param  'validating'|'in_progress'|'finalizing'|'completed'|'failed'|'expired'|'cancelling'|'cancelled'|null  $status
     * @return Response<array{'object': string, 'data': list<array<string, mixed>>, 'first_id'?: string|null, 'last_id'?: string|null, 'has_more': bool}>
     */
    public function listBatches(
        ?string $after = null,
        ?int $limit = null,
        ?string $status = null,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'object': string, 'data': list<array<string, mixed>>, 'first_id'?: string|null, 'last_id'?: string|null, 'has_more': bool}> $response */
        $response = $this->transport->request(
            'GET',
            'https://inference.do-ai.run'.'/v1/batches',
            ['after' => $after, 'limit' => $limit, 'status' => $status],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'inference_list_batches',
            [],
        );

        return $response;
    }

    /**
     * POST /v1/batches
     *
     * @return Response<array{'batch_id': string, 'status': string, 'provider': string, 'endpoint'?: string, 'completion_window': string, 'input_file_id': string, 'output_file_id'?: string|null, 'error_file_id'?: string|null, 'request_counts'?: array{'total'?: int, 'completed'?: int, 'failed'?: int}, 'request_id'?: string, 'metadata'?: array<string, mixed>|null, 'errors'?: list<array<string, mixed>>|null, 'created_at': string, 'in_progress_at'?: string|null, 'finalizing_at'?: string|null, 'completed_at'?: string|null, 'expires_at'?: string|null, 'cancelled_at'?: string|null, 'failed_at'?: string|null}>
     */
    public function createBatch(
        BatchCreateRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'batch_id': string, 'status': string, 'provider': string, 'endpoint'?: string, 'completion_window': string, 'input_file_id': string, 'output_file_id'?: string|null, 'error_file_id'?: string|null, 'request_counts'?: array{'total'?: int, 'completed'?: int, 'failed'?: int}, 'request_id'?: string, 'metadata'?: array<string, mixed>|null, 'errors'?: list<array<string, mixed>>|null, 'created_at': string, 'in_progress_at'?: string|null, 'finalizing_at'?: string|null, 'completed_at'?: string|null, 'expires_at'?: string|null, 'cancelled_at'?: string|null, 'failed_at'?: string|null}> $response */
        $response = $this->transport->request(
            'POST',
            'https://inference.do-ai.run'.'/v1/batches',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'inference_create_batch',
            [],
        );

        return $response;
    }

    /**
     * POST /v1/batches/files
     *
     * @return Response<array{'file_id': string, 'upload_url': string, 'expires_at'?: string|null}>
     */
    public function createBatchFile(
        BatchFileCreateRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'file_id': string, 'upload_url': string, 'expires_at'?: string|null}> $response */
        $response = $this->transport->request(
            'POST',
            'https://inference.do-ai.run'.'/v1/batches/files',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'inference_create_batch_file',
            [],
        );

        return $response;
    }

    /**
     * GET /v1/batches/{batch_id}
     *
     * @return Response<array{'batch_id': string, 'status': string, 'provider': string, 'endpoint'?: string, 'completion_window': string, 'input_file_id': string, 'output_file_id'?: string|null, 'error_file_id'?: string|null, 'request_counts'?: array{'total'?: int, 'completed'?: int, 'failed'?: int}, 'request_id'?: string, 'metadata'?: array<string, mixed>|null, 'errors'?: list<array<string, mixed>>|null, 'created_at': string, 'in_progress_at'?: string|null, 'finalizing_at'?: string|null, 'completed_at'?: string|null, 'expires_at'?: string|null, 'cancelled_at'?: string|null, 'failed_at'?: string|null}>
     */
    public function getBatch(
        string $batchId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'batch_id': string, 'status': string, 'provider': string, 'endpoint'?: string, 'completion_window': string, 'input_file_id': string, 'output_file_id'?: string|null, 'error_file_id'?: string|null, 'request_counts'?: array{'total'?: int, 'completed'?: int, 'failed'?: int}, 'request_id'?: string, 'metadata'?: array<string, mixed>|null, 'errors'?: list<array<string, mixed>>|null, 'created_at': string, 'in_progress_at'?: string|null, 'finalizing_at'?: string|null, 'completed_at'?: string|null, 'expires_at'?: string|null, 'cancelled_at'?: string|null, 'failed_at'?: string|null}> $response */
        $response = $this->transport->request(
            'GET',
            'https://inference.do-ai.run'.'/v1/batches/'.Transport::segment($batchId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'inference_get_batch',
            ['batch_id' => $batchId],
        );

        return $response;
    }

    /**
     * POST /v1/batches/{batch_id}/cancel
     *
     * @return Response<array{'batch_id': string, 'status': string, 'provider': string, 'endpoint'?: string, 'completion_window': string, 'input_file_id': string, 'output_file_id'?: string|null, 'error_file_id'?: string|null, 'request_counts'?: array{'total'?: int, 'completed'?: int, 'failed'?: int}, 'request_id'?: string, 'metadata'?: array<string, mixed>|null, 'errors'?: list<array<string, mixed>>|null, 'created_at': string, 'in_progress_at'?: string|null, 'finalizing_at'?: string|null, 'completed_at'?: string|null, 'expires_at'?: string|null, 'cancelled_at'?: string|null, 'failed_at'?: string|null}>
     */
    public function cancelBatch(
        string $batchId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'batch_id': string, 'status': string, 'provider': string, 'endpoint'?: string, 'completion_window': string, 'input_file_id': string, 'output_file_id'?: string|null, 'error_file_id'?: string|null, 'request_counts'?: array{'total'?: int, 'completed'?: int, 'failed'?: int}, 'request_id'?: string, 'metadata'?: array<string, mixed>|null, 'errors'?: list<array<string, mixed>>|null, 'created_at': string, 'in_progress_at'?: string|null, 'finalizing_at'?: string|null, 'completed_at'?: string|null, 'expires_at'?: string|null, 'cancelled_at'?: string|null, 'failed_at'?: string|null}> $response */
        $response = $this->transport->request(
            'POST',
            'https://inference.do-ai.run'.'/v1/batches/'.Transport::segment($batchId).'/cancel',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'inference_cancel_batch',
            ['batch_id' => $batchId],
        );

        return $response;
    }

    /**
     * GET /v1/batches/{batch_id}/results
     *
     * @return Response<array{'batch_id': string, 'result_available': bool, 'output_file_url'?: string|null, 'error_file_url'?: string|null, 'expires_at'?: string|null}>
     */
    public function getBatchResults(
        string $batchId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'batch_id': string, 'result_available': bool, 'output_file_url'?: string|null, 'error_file_url'?: string|null, 'expires_at'?: string|null}> $response */
        $response = $this->transport->request(
            'GET',
            'https://inference.do-ai.run'.'/v1/batches/'.Transport::segment($batchId).'/results',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'inference_get_batch_results',
            ['batch_id' => $batchId],
        );

        return $response;
    }

    /**
     * POST /v1/chat/completions
     *
     * @return Response<array{'id': string, 'choices': list<array<string, mixed>>, 'created': int, 'model': string, 'object': string, 'usage'?: array{'completion_tokens': int, 'prompt_tokens': int, 'cache_created_input_tokens': int, 'cache_creation': array<string, mixed>, 'cache_read_input_tokens': int, 'total_tokens': int}}>
     */
    public function createChatCompletion(
        ChatCompletionRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'id': string, 'choices': list<array<string, mixed>>, 'created': int, 'model': string, 'object': string, 'usage'?: array{'completion_tokens': int, 'prompt_tokens': int, 'cache_created_input_tokens': int, 'cache_creation': array<string, mixed>, 'cache_read_input_tokens': int, 'total_tokens': int}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://inference.do-ai.run'.'/v1/chat/completions',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'inference_create_chat_completion',
            [],
        );

        return $response;
    }

    /**
     * POST /v1/embeddings
     *
     * @return Response<array{'object': string, 'model': string, 'data': list<array<string, mixed>>, 'usage': array{'prompt_tokens': int, 'total_tokens': int}}>
     */
    public function createEmbedding(
        EmbeddingsRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'object': string, 'model': string, 'data': list<array<string, mixed>>, 'usage': array{'prompt_tokens': int, 'total_tokens': int}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://inference.do-ai.run'.'/v1/embeddings',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'inference_create_embedding',
            [],
        );

        return $response;
    }

    /**
     * POST /v1/images/generations
     *
     * @return Response<array{'created': int, 'data': list<array<string, mixed>>, 'background'?: string|null, 'output_format'?: string|null, 'quality'?: string|null, 'size'?: string|null, 'usage'?: array<string, mixed>|null}>
     */
    public function createImage(
        CreateImageRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'created': int, 'data': list<array<string, mixed>>, 'background'?: string|null, 'output_format'?: string|null, 'quality'?: string|null, 'size'?: string|null, 'usage'?: array<string, mixed>|null}> $response */
        $response = $this->transport->request(
            'POST',
            'https://inference.do-ai.run'.'/v1/images/generations',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'inference_create_image',
            [],
        );

        return $response;
    }

    /**
     * POST /v1/messages
     *
     * @return Response<array{'id': string, 'type': string, 'role': string, 'content': list<array<string, mixed>>, 'model': string, 'stop_reason': string|null, 'stop_sequence'?: string|null, 'usage': array{'input_tokens': int, 'output_tokens': int, 'cache_creation_input_tokens'?: int, 'cache_read_input_tokens'?: int, 'speed'?: string|null}}>
     */
    public function createMessages(
        MessagesCreateRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'id': string, 'type': string, 'role': string, 'content': list<array<string, mixed>>, 'model': string, 'stop_reason': string|null, 'stop_sequence'?: string|null, 'usage': array{'input_tokens': int, 'output_tokens': int, 'cache_creation_input_tokens'?: int, 'cache_read_input_tokens'?: int, 'speed'?: string|null}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://inference.do-ai.run'.'/v1/messages',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'inference_create_messages',
            [],
        );

        return $response;
    }

    /**
     * GET /v1/models
     *
     * @return Response<array{'object': string, 'data': list<array<string, mixed>>}>
     */
    public function listModels(
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'object': string, 'data': list<array<string, mixed>>}> $response */
        $response = $this->transport->request(
            'GET',
            'https://inference.do-ai.run'.'/v1/models',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'inference_list_models',
            [],
        );

        return $response;
    }

    /**
     * POST /v1/responses
     *
     * @return Response<array{'id': string, 'object': string, 'created': int, 'model': string, 'output': list<array<string, mixed>>, 'usage': array{'input_tokens': int, 'input_tokens_details': array<string, mixed>, 'output_tokens': int, 'output_tokens_details': array<string, mixed>, 'total_tokens': int}, 'parallel_tool_calls'?: bool|null, 'temperature'?: float|null, 'tool_choice'?: string|null, 'tools'?: list<array<string, mixed>>|null, 'top_p'?: float|null, 'max_output_tokens'?: int|null, 'status'?: string|null, 'user'?: string|null}>
     */
    public function createResponse(
        CreateResponseRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'id': string, 'object': string, 'created': int, 'model': string, 'output': list<array<string, mixed>>, 'usage': array{'input_tokens': int, 'input_tokens_details': array<string, mixed>, 'output_tokens': int, 'output_tokens_details': array<string, mixed>, 'total_tokens': int}, 'parallel_tool_calls'?: bool|null, 'temperature'?: float|null, 'tool_choice'?: string|null, 'tools'?: list<array<string, mixed>>|null, 'top_p'?: float|null, 'max_output_tokens'?: int|null, 'status'?: string|null, 'user'?: string|null}> $response */
        $response = $this->transport->request(
            'POST',
            'https://inference.do-ai.run'.'/v1/responses',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'inference_create_response',
            [],
        );

        return $response;
    }

    /**
     * POST /v1/systemone
     *
     * @return Response<array{'model': string, 'answers': array<string, mixed>, 'usage': array{'input_tokens': int, 'output_tokens': int}}>
     */
    public function createSystemone(
        SystemoneRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'model': string, 'answers': array<string, mixed>, 'usage': array{'input_tokens': int, 'output_tokens': int}}> $response */
        $response = $this->transport->request(
            'POST',
            'https://inference.do-ai.run'.'/v1/systemone',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'inference_create_systemone',
            [],
        );

        return $response;
    }

    /**
     * POST /v1/videos
     *
     * @return Response<array{'id': string, 'object'?: string, 'created_at'?: int, 'model'?: string, 'status': string, 'output'?: array<string, mixed>|null, 'error'?: array<string, mixed>|null, 'x_request_id'?: string|null}>
     */
    public function createVideo(
        CreateVideoRequest $body,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'id': string, 'object'?: string, 'created_at'?: int, 'model'?: string, 'status': string, 'output'?: array<string, mixed>|null, 'error'?: array<string, mixed>|null, 'x_request_id'?: string|null}> $response */
        $response = $this->transport->request(
            'POST',
            'https://inference.do-ai.run'.'/v1/videos',
            [],
            [],
            $body,
            $options,
            'application/json',
            true,
            'inference_create_video',
            [],
        );

        return $response;
    }

    /**
     * GET /v1/videos/{video_id}
     *
     * @return Response<array{'id': string, 'object'?: string, 'created_at'?: int, 'model'?: string, 'status': string, 'output'?: array<string, mixed>|null, 'error'?: array<string, mixed>|null, 'x_request_id'?: string|null}>
     */
    public function getVideo(
        string $videoId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<array{'id': string, 'object'?: string, 'created_at'?: int, 'model'?: string, 'status': string, 'output'?: array<string, mixed>|null, 'error'?: array<string, mixed>|null, 'x_request_id'?: string|null}> $response */
        $response = $this->transport->request(
            'GET',
            'https://inference.do-ai.run'.'/v1/videos/'.Transport::segment($videoId),
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'inference_get_video',
            ['video_id' => $videoId],
        );

        return $response;
    }

    /**
     * GET /v1/videos/{video_id}/content
     *
     * @return Response<mixed>
     */
    public function getVideoContent(
        string $videoId,
        ?RequestOptions $options = null,
    ): Response {
        /** @var Response<mixed> $response */
        $response = $this->transport->request(
            'GET',
            'https://inference.do-ai.run'.'/v1/videos/'.Transport::segment($videoId).'/content',
            [],
            [],
            Omitted::Value,
            $options,
            'application/json',
            true,
            'inference_get_video_content',
            ['video_id' => $videoId],
        );

        return $response;
    }
}
