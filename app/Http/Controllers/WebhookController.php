<?php

namespace App\Http\Controllers;

use App\Contracts\Services\WebhookServiceInterface;
use App\DTOs\WebhookDTO;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class WebhookController extends Controller
{
    public function __construct(
        private readonly WebhookServiceInterface $webhookService
    ) {}

    /**
     * Store incoming webhook.
     *
     * Receives webhook payloads from banks and stores them for processing.
     * The payload format depends on the bank type (foodics, acme, etc.).
     */
    #[OA\Post(
        path: '/api/v1/webhooks/{bank}',
        description: 'Receives and stores webhook payloads from banks. The payload format varies by bank type.',
        summary: 'Store webhook',
        requestBody: new OA\RequestBody(
            description: 'Webhook payload. Format depends on bank type.',
            required: true,
            content: new OA\MediaType(
                mediaType: 'text/plain',
                schema: new OA\Schema(
                    description: 'Raw webhook payload. For Foodics Bank: Date,Amount#Reference#key/value pairs. For Acme Bank: Amount//Reference//Date',
                    type: 'string',
                    example: '20250615156,50#202506159000001#note/debt payment march/internal_reference/A462JE81'
                )
            )
        ),
        tags: ['Webhooks'],
        parameters: [
            new OA\Parameter(
                name: 'bank',
                description: 'Bank identifier (e.g., foodics, acme)',
                in: 'path',
                required: true,
                schema: new OA\Schema(
                    type: 'string',
                    example: 'foodics'
                )
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Webhook stored successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'success',
                            type: 'boolean',
                            example: true
                        ),
                    ]
                )
            ),
        ]
    )]
    public function store(Request $request, string $bank): JsonResponse
    {
        $webhookDTO = WebhookDTO::fromRequest($request, $bank);

        $this->webhookService->storeWebhook($webhookDTO);

        return response()->json(['success' => true]);
    }
}
