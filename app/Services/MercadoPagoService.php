<?php

namespace App\Services;

use MercadoPago\SDK;
use MercadoPago\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MercadoPagoService
{
    /**
     * MercadoPagoService constructor.
     */
    public function __construct()
    {
        SDK::setAccessToken(config('services.mercadopago.token'));
    }

    /**
     * Create a PIX payment.
     *
     * @param float $transaction_amount
     * @param string $description
     * @param string $email
     * @param string $first_name
     * @param string $last_name
     * @param string $identification_type
     * @param string $identification_number
     * @return array
     */
    public function createPixPayment(float $transaction_amount, string $description, string $email, string $first_name, string $last_name, string $identification_type, string $identification_number): array
    {
        try {
            $payment = new Payment();
            $payment->transaction_amount = $transaction_amount;
            $payment->description = $description;
            $payment->payment_method_id = 'pix';
            $payment->payer = [
                'email' => $email,
                'first_name' => $first_name,
                'last_name' => $last_name,
                'identification' => [
                    'type' => $identification_type,
                    'number' => $identification_number,
                ],
            ];
            $payment->save();

            if ($payment->id) {
                return [
                    'id' => $payment->id,
                    'ticket_url' => $payment->point_of_interaction->transaction_data->ticket_url,
                    'qr_code_base64' => $payment->point_of_interaction->transaction_data->qr_code_base64,
                ];
            }
        } catch (\Exception $e) {
            Log::error('Error creating PIX payment: ' . $e->getMessage());
        }

        return [];
    }

    /**
     * Get a payment by its ID.
     *
     * @param int $paymentId
     * @return \MercadoPago\Payment|null
     */
    public function getPayment(int $paymentId): ?Payment
    {
        try {
            return Payment::find_by_id($paymentId);
        } catch (\Exception $e) {
            Log::error('Error retrieving payment: ' . $e->getMessage());
        }

        return null;
    }
}
