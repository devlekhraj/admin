<?php

declare(strict_types=1);

namespace App\Interfaces\Webhooks\Payment;

use Illuminate\Http\JsonResponse;

class PaymentWebhookController
{
    public function __invoke(): JsonResponse
    {
        return response()->json(['status' => 'ok']);
    }
}
