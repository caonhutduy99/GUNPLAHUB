<?php

namespace App\Http\Controllers;

use App\Exceptions\OrderException;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentWebhookController extends Controller
{
    /**
     * Endpoint dùng cho VNPay/MoMo sandbox. Khi triển khai thật cần thay token
     * bằng chữ ký HMAC hoặc cơ chế xác thực chính thức của từng cổng.
     */
    public function handle(Request $request, string $provider, OrderService $orders): JsonResponse
    {
        abort_unless(config('payments.sandbox'), 404);

        $expectedToken = (string) config('payments.webhook_token');
        if ($expectedToken !== '' && ! hash_equals($expectedToken, (string) $request->header('X-Webhook-Token'))) {
            return response()->json(['ok' => false, 'message' => 'Webhook token không hợp lệ.'], 401);
        }

        $payload = $request->all();
        $orderId = $payload['order_id'] ?? $payload['orderId'] ?? $payload['vnp_TxnRef'] ?? $payload['orderInfo'] ?? null;
        $orderId = is_string($orderId) ? preg_replace('/^GUNPLA/i', '', $orderId) : $orderId;
        $success = filter_var($payload['success'] ?? $payload['resultCode'] ?? $payload['vnp_ResponseCode'] ?? false, FILTER_VALIDATE_BOOLEAN)
            || in_array(strtolower((string) ($payload['status'] ?? '')), ['success', 'succeeded', 'paid'], true)
            || (string) ($payload['resultCode'] ?? '') === '0'
            || (string) ($payload['vnp_ResponseCode'] ?? '') === '00';

        if (! $orderId || ! $success) {
            return response()->json(['ok' => false, 'message' => 'Webhook chưa xác nhận giao dịch thành công.'], 422);
        }

        try {
            $payment = $orders->completeOnlinePayment(
                Order::findOrFail((int) $orderId),
                (string) ($payload['transaction_code'] ?? $payload['transId'] ?? $payload['vnp_TransactionNo'] ?? strtoupper($provider).'-'.now()->format('YmdHis'))
            );
        } catch (OrderException $exception) {
            return response()->json(['ok' => false, 'message' => $exception->getMessage()], 409);
        }

        return response()->json([
            'ok' => true,
            'payment_id' => $payment->id,
            'status' => $payment->status,
        ]);
    }
}
