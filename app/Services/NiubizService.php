<?php

namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Str;

class NiubizService
{
    protected Client $client;

    public function __construct()
    {
        $this->client = new Client(['base_uri' => env('NIUBIZ_SANDBOX_URL')]);
    }

    /**
     * Crea transacción en Niubiz (skeleton). Ajustar payload según doc.
     * Devuelve array con token/url.
     */
public function createTransaction(array $orderPayload): array
{
    if (env('NIUBIZ_MODE') === 'demo') {
        // Simulación de respuesta exitosa (sin conexión externa)
        return [
            'transaction' => [
                'id' => 'SIM-' . uniqid(),
                'status' => 'APPROVED',
                'token' => Str::random(16),
            ],
            'payment_url' => 'https://demo-payment.local/success',
        ];
    }

    // Si no está en modo demo, usa la API real
    $response = $this->client->post('/v1/transactions', [
        'auth' => [env('NIUBIZ_USER'), env('NIUBIZ_PASS')],
        'json' => $orderPayload,
        'timeout' => 20
    ]);

    return json_decode($response->getBody()->getContents(), true);
}


    public function buildOrderPayload(string $orderId, float $amount, string $currency = 'PEN', string $sessionId = null): array
    {
        return [
            "pointOfSale" => ["commerceCode" => env('NIUBIZ_MERCHANT')],
            "order" => [
                "id" => $orderId,
                "amount" => intval(round($amount * 100)), // cents if needed
                "currency" => $currency
            ],
            "session" => ["id" => $sessionId ?? (string) Str::uuid()],
            "antifraud" => [
                "merchantDefineData" => [
                    ["id" => 1, "value" => "Municipal Pool Booking: $orderId"]
                ]
            ],
        ];
    }
}
