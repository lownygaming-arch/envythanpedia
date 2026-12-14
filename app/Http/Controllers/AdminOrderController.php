<?php

namespace App\Http\Controllers;

use App\Models\Order;

class AdminOrderController extends Controller
{
    // Menampilkan seluruh pesanan
    public function index()
    {
        $orders = Order::with([
            'details',
            'payments.paymentMethod'
        ])
        ->latest()
        ->paginate(15);

        return view('admin.orders.index', compact('orders'));
    }

    // Menampilkan detail pesanan
    public function show($id)
    {
        $order = Order::with([
            'details',
            'payments.paymentMethod',
            'statusHistories'
        ])->findOrFail($id);

        return view('admin.orders.show', compact('order'));
    }
}
