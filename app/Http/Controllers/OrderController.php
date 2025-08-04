<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->get('search');
        
        $orders = Order::query();
        
        if ($search) {
            $orders->where(function($query) use ($search) {
                $query->where('payment_method', 'like', "%{$search}%")
                      ->orWhere('nama_kasir', 'like', "%{$search}%")
                      ->orWhere('order_type', 'like', "%{$search}%");
            });
        }
        
        $orders = $orders->orderBy('transaction_time', 'desc')->paginate(5);

        return view('pages.order.index', compact('orders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.order.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'payment_amount' => 'required|numeric',
            'sub_total' => 'required|numeric',
            'tax' => 'required|numeric',
            'discount' => 'required|numeric',
            'service_charge' => 'required|numeric',
            'total' => 'required|numeric',
            'payment_method' => 'required|string',
            'total_item' => 'required|integer',
            'id_kasir' => 'required|integer',
            'nama_kasir' => 'required|string',
            'transaction_time' => 'required|date',
            'order_type' => 'required|string',
        ]);

        Order::create($request->all());

        return redirect()->route('order.index')->with('success', 'Order berhasil dibuat!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $order = Order::findOrFail($id);
        return view('pages.order.show', compact('order'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $order = Order::findOrFail($id);
        return view('pages.order.edit', compact('order'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'payment_amount' => 'required|numeric',
            'sub_total' => 'required|numeric',
            'tax' => 'required|numeric',
            'discount' => 'required|numeric',
            'service_charge' => 'required|numeric',
            'total' => 'required|numeric',
            'payment_method' => 'required|string',
            'total_item' => 'required|integer',
            'id_kasir' => 'required|integer',
            'nama_kasir' => 'required|string',
            'transaction_time' => 'required|date',
            'order_type' => 'required|string',
        ]);

        $order = Order::findOrFail($id);
        $order->update($request->all());

        return redirect()->route('order.index')->with('success', 'Order berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $order = Order::findOrFail($id);
        $order->delete();

        return redirect()->route('order.index')->with('success', 'Order berhasil dihapus!');
    }
}
