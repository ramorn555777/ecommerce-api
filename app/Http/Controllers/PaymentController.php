<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        return response()->json(Payment::with('order')->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'order_id' => 'required|exists:orders,id',
        ]);

        $order = Order::findOrFail($data['order_id']);

        $payment = Payment::create([
            'payment_method' => $order->payment_method,
            'amount' => $order->total_amount,
            'payment_status' => 'pending',
            'order_id' => $order->id,
        ]);

        return response()->json([
            'message' => 'Payment created successfully.',
            'payment' => $payment,
        ], 201);
    }
}
