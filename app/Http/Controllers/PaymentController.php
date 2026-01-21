<?php

namespace App\Http\Controllers;

use App\Services\MercadoPagoService;
use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Order;

class PaymentController extends Controller
{
    protected $mercadoPagoService;

    public function __construct(MercadoPagoService $mercadoPagoService)
    {
        $this->mercadoPagoService = $mercadoPagoService;
    }

    public function payment()
    {
        return view('frontend.pages.mercadopago');
    }

    public function process(Request $request)
    {
        $user = auth()->user();
        $cart = Cart::where('user_id', $user->id)->where('order_id', null)->get();
        $total_amount = Cart::where('user_id', $user->id)->where('order_id', null)->sum('amount');

        $paymentData = $this->mercadoPagoService->createPixPayment(
            $total_amount,
            'Order from E-Shop',
            $user->email,
            $user->name,
            '',
            'CPF',
            $request->cpf
        );

        if ($paymentData) {
            $order = new Order();
            $order->user_id = $user->id;
            $order->order_number = 'ORD-' . strtoupper(uniqid());
            $order->sub_total = $total_amount;
            $order->total_amount = $total_amount;
            $order->payment_method = 'mercadopago';
            $order->payment_id = $paymentData['id'];
            $order->payment_status = 'unpaid';
            $order->status = 'new';
            $order->first_name = $user->name;
            $order->last_name = '';
            $order->email = $user->email;
            $order->phone = '';
            $order->country = '';
            $order->post_code = '';
            $order->address1 = '';
            $order->address2 = '';
            $order->save();

            foreach ($cart as $item) {
                $item->order_id = $order->id;
                $item->save();
            }
        }

        return view('frontend.pages.pix-payment', compact('paymentData'));
    }

    public function cancel()
    {
        return redirect()->route('home')->with('error', 'Payment canceled.');
    }
}
