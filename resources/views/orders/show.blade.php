@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold m-0">Chi tiết đơn hàng #{{ $order->id }}</h3>
        <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary btn-sm">← Quay lại danh sách</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @php
        $statusLabels = [
            'pending'   => 'Chờ xác nhận',
            'confirmed' => 'Đã xác nhận',
            'shipping'  => 'Đang giao hàng',
            'completed' => 'Hoàn thành',
            'cancelled' => 'Đã hủy',
        ];
        $total = $order->total_amount ?? $order->total_price ?? 0;
    @endphp

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <p class="mb-1"><strong>Người nhận:</strong> {{ $order->receiver_name }}</p>
                    <p class="mb-1"><strong>Số điện thoại:</strong> {{ $order->receiver_phone }}</p>
                    <p class="mb-1"><strong>Địa chỉ giao hàng:</strong> {{ $order->shipping_address }}</p>
                    @if(!empty($order->note))
                        <p class="mb-0"><strong>Ghi chú:</strong> {{ $order->note }}</p>
                    @endif
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="mb-1"><strong>Ngày đặt:</strong> {{ \Carbon\Carbon::parse($order->created_at)->format('d/m/Y H:i') }}</p>
                    <p class="mb-2"><strong>Trạng thái:</strong> <span class="badge bg-dark">{{ $statusLabels[$order->status] ?? $order->status }}</span></p>
                    @if($order->status === 'pending')
                        <form action="{{ route('orders.cancel', $order->id) }}" method="POST" onsubmit="return confirm('Xác nhận hủy đơn hàng này?');">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-sm">Hủy đơn hàng</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Sản phẩm</th>
                        <th class="text-center">Số lượng</th>
                        <th class="text-end">Đơn giá</th>
                        <th class="text-end">Thành tiền</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orderItems as $item)
                        <tr>
                            <td>{{ $item->product_name }}</td>
                            <td class="text-center">{{ $item->quantity }}</td>
                            <td class="text-end">{{ number_format($item->item_price, 0, ',', '.') }} đ</td>
                            <td class="text-end fw-semibold">{{ number_format($item->item_price * $item->quantity, 0, ',', '.') }} đ</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="table-light">
                    <tr>
                        <th colspan="3" class="text-end">Tổng cộng:</th>
                        <th class="text-end text-danger fs-5">{{ number_format($total, 0, ',', '.') }} đ</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection