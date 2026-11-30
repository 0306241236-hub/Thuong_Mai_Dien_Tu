<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class OrderController extends Controller
{
    /**
     * TM-13: Danh sách toàn bộ đơn hàng cho Admin
     */
    public function index(Request $request)
    {
        $query = DB::table('orders')
            ->leftJoin('users', 'orders.user_id', '=', 'users.id')
            ->select('orders.*', 'users.email as user_email');

        if ($request->filled('status')) {
            $query->where('orders.status', $request->status);
        }

        $orders = $query->orderByDesc('orders.created_at')->paginate(10);

        return view('admin.orders.index', compact('orders'));
    }

    /**
     * TM-13: Chi tiết đơn hàng cho Admin
     */
    public function show($id)
    {
        $order = DB::table('orders')
            ->leftJoin('users', 'orders.user_id', '=', 'users.id')
            ->select('orders.*', 'users.email as user_email')
            ->where('orders.id', $id)
            ->first();

        if (!$order) {
            abort(404);
        }

        $nameColumn = Schema::hasColumn('products', 'name') ? 'name' : 'title';
        $orderItemColumns = Schema::getColumnListing('order_items');
        $priceCol = null;

        foreach (['price', 'unit_price', 'price_at_purchase', 'sale_price'] as $col) {
            if (in_array($col, $orderItemColumns)) {
                $priceCol = $col;
                break;
            }
        }

        $orderItems = DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->where('order_items.order_id', $order->id)
            ->select(
                'order_items.product_id',
                'order_items.quantity',
                "products.{$nameColumn} as product_name",
                $priceCol ? "order_items.{$priceCol} as item_price" : 'products.price as item_price'
            )
            ->get();

        return view('admin.orders.show', compact('order', 'orderItems'));
    }

    /**
     * TM-13: Cập nhật trạng thái đơn hàng
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,shipping,completed,cancelled',
        ]);

        $order = DB::table('orders')->where('id', $id)->first();
        if (!$order) {
            abort(404);
        }

        if ($order->status === 'cancelled' || $order->status === 'completed') {
            return back()->with('error', 'Không thể thay đổi trạng thái của đơn hàng đã Hoàn thành hoặc Đã hủy!');
        }

        DB::transaction(function () use ($order, $request) {
            DB::table('orders')->where('id', $order->id)->update([
                'status'     => $request->status,
                'updated_at' => now(),
            ]);

            // Nếu Admin chuyển sang Hủy đơn -> hoàn lại tồn kho
            if ($request->status === 'cancelled' && Schema::hasColumn('products', 'stock')) {
                $items = DB::table('order_items')->where('order_id', $order->id)->get();
                foreach ($items as $item) {
                    DB::table('products')->where('id', $item->product_id)->increment('stock', $item->quantity);
                }
            }
        });

        return back()->with('success', 'Đã cập nhật trạng thái đơn hàng #' . $order->id . '!');
    }
}