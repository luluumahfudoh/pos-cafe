<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PosController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        $products = Product::with('category')->where('stock', '>', 0)->get();

        return view('pos.index', compact('categories', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:100',
            'pay_amount' => 'required|integer|min:0',
            'cart' => 'required|json',
        ]);

        $cart = json_decode($request->cart, true);

        if (empty($cart)) {
            return back()->with('error', 'Keranjang belanja masih kosong!');
        }

        try {
            $order = DB::transaction(function () use ($request, $cart) {
                $totalPrice = 0;
                $orderItemsData = [];

                foreach ($cart as $item) {
                    $product = Product::lockForUpdate()->findOrFail($item['id']);

                    if ($product->stock < $item['qty']) {
                        throw new \Exception("Stok {$product->name} tidak mencukupi (Sisa: {$product->stock}).");
                    }

                    $subtotal = $product->price * $item['qty'];
                    $totalPrice += $subtotal;

                    // Kurangi stok produk secara otomatis
                    $product->decrement('stock', $item['qty']);

                    $orderItemsData[] = [
                        'product_id' => $product->id,
                        'quantity' => $item['qty'],
                        'subtotal' => $subtotal,
                    ];
                }

                if ($request->pay_amount < $totalPrice) {
                    throw new \Exception('Nominal pembayaran kurang dari total belanja!');
                }

                $order = Order::create([
                    'invoice_code' => 'INV-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4)),
                    'user_id' => Auth::id(),
                    'customer_name' => $request->customer_name,
                    'total_price' => $totalPrice,
                    'pay_amount' => $request->pay_amount,
                    'change_amount' => $request->pay_amount - $totalPrice,
                ]);

                foreach ($orderItemsData as $detail) {
                    $detail['order_id'] = $order->id;
                    OrderItem::create($detail);
                }

                return $order;
            });

            return redirect()->route('orders.show', $order->id)
                ->with('success', 'Transaksi berhasil! Stok menu otomatis terupdate.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function history()
    {
        $orders = Order::with(['user', 'items.product'])->latest()->paginate(10);
        return view('orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['user', 'items.product']);
        return view('orders.show', compact('order'));
    }
}