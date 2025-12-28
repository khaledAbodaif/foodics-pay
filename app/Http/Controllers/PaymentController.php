<?php

namespace App\Http\Controllers;

use App\Contracts\Services\WalletServiceInterface;
use App\DTOs\PaymentRequestDTO;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class PaymentController extends Controller
{
    public function __construct(
        private readonly WalletServiceInterface $walletService
    ) {}

    /**
     * Send payment request.
     *
     * Generates payment XML for the specified bank and returns it.
     */
    #[OA\Post(
        path: '/api/v1/payments/{bank}',
        description: 'Generates payment XML for the specified bank based on the payment request data.',
        summary: 'Send payment',
        requestBody: new OA\RequestBody(
            description: 'Payment request data',
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'reference', type: 'string', example: 'PAY-2025-001'),
                    new OA\Property(property: 'amount', type: 'number', format: 'float', example: 156.50),
                    new OA\Property(property: 'currency', type: 'string', example: 'SAR'),
                    new OA\Property(property: 'senderAccountNumber', type: 'string', example: '1234567890'),
                    new OA\Property(property: 'receiverBankCode', type: 'string', example: 'ACME'),
                    new OA\Property(property: 'receiverAccountNumber', type: 'string', example: '9876543210'),
                    new OA\Property(property: 'beneficiaryName', type: 'string', example: 'John Doe'),
                    new OA\Property(property: 'notes', type: 'array', items: new OA\Items(type: 'string'), example: ['Payment for invoice 123']),
                    new OA\Property(property: 'paymentType', type: 'string', example: '1', nullable: true),
                    new OA\Property(property: 'chargeDetails', type: 'string', example: 'SHA', nullable: true),
                ]
            )
        ),
        tags: ['Payments'],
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
                description: 'Payment XML generated successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'xml',
                            type: 'string',
                            example: '<?xml version="1.0" encoding="utf-8"?><PaymentRequestMessage>...</PaymentRequestMessage>'
                        ),
                    ]
                )
            ),
            new OA\Response(
                response: 400,
                description: 'error message'
            ),
            new OA\Response(
                response: 422,
                description: 'Validation error'
            ),
        ]
    )]
    public function store(PaymentRequestDTO $paymentRequestDTO, string $bank): JsonResponse
    {
        try {
            $xml = $this->walletService->sendMoney($paymentRequestDTO, $bank);

            return response()->json([
                'success' => true,
                'xml' => $xml,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);

        }

    }
}
