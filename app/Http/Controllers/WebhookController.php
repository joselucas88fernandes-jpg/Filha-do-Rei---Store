<?php

namespace App\Http\Controllers;

use App\Services\MercadoPagoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\Order;

class WebhookController extends Controller
{
    protected $mercadoPagoService;

    public function __construct(MercadoPagoService $mercadoPagoService)
    {
        $this->mercadoPagoService = $mercadoPagoService;
    }

    /**
     * Handle Mercado Pago IPN (Instant Payment Notification).
     *
     * This method receives a notification from Mercado Pago, verifies the payment
     * status, and updates the corresponding order in the database. It logs
     * important events and errors for debugging purposes.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function handle(Request $request)
    {
        Log::info('Mercado Pago Webhook received', $request->all());

        if ($request->type === 'payment') {
            $payment = $this->mercadoPagoService->getPayment($request->data['id']);

            if ($payment) {
                $order = Order::where('payment_id', $payment->id)->first();

                if ($order) {
                    if ($payment->status === 'approved' && $order->status !== 'processing') {
                        $order->status = 'processing';
                        $order->save();
                        Log::info('Order status updated to processing for payment ID: ' . $payment->id);
                    }
                } else {
                    Log::warning('Order not found for payment ID: ' . $payment->id);
                }
            } else {
                Log::error('Payment not found for ID: ' . $request->data['id']);
            }
        }

        return response()->json(['status' => 'ok']);
    }
}
