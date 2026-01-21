<?php

namespace App\Http\Controllers;

use App\Services\MercadoPagoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller
{
    protected $mercadoPagoService;

    public function __construct(MercadoPagoService $mercadoPagoService)
    {
        $this->mercadoPagoService = $mercadoPagoService;
    }

    /**
     * Handle Mercado Pago IPN.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function handle(Request $request)
    {
        Log::info('Mercado Pago Webhook received', $request->all());

        // Implement logic to verify payment status and update order status
        // For example:
        // $payment = $this->mercadoPagoService->getPayment($request->id);
        // if ($payment->status === 'approved') {
        //     // Update order status in the database
        // }

        return response()->json(['status' => 'ok']);
    }
}
