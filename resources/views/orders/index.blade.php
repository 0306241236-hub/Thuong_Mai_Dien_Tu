@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3 class="mb-4 fw-bold">Đơn hàng của tôi</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @php
        $statusMap = [
            'pending'   => ['label' => 'Chờ xác nhận', 'badge' => 'bg-warning text-dark'],
            'confirmed' => ['label' => 'Đã xác nhận',  'badge' => 'bg-info text-dark'],
            'shipping'  => ['label' => 'Đang giao hàng', 'badge' => 'bg-primary'],
            'completed' => ['label' => 'Hoàn thành',   'badge' => 'bg-success'],
            'cancelled' => ['label' => 'Đã hủy',       'badge' => 'bg-secondary'],
        ];
    @endphp

    @if($orders->isEmpty())
        <div class="card p-5 text-center border-0 shadow-sm">
            <p class="text-muted mb-3">Bạn chưa có đơn hàng nào.</p>
            <div>
                <a href="{{ url('/products') }}" class="btn btn-dark">Mua sắm ngay</a>
            </div>
        </div>
    @else
        <div class="table-responsive bg-white rounded shadow-sm">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Mã đơn</th>
                        <th>Ngày đặt</th>
                        <th>Người nhận</th>
                        <th>Tổng tiền</th>
                        <th>Trạng thái</th>
                        <th class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        @php
                            $total = $order->total_amount ?? $order->total_price ?? 0;
                            $st = $statusMap[$order->status] ?? ['label' => $order->status, 'badge' => 'bg-secondary'];
                        @endphp
                        <tr>
                            <td class="fw-semibold">#{{ $order->id }}</td>
                            <td>{{ \Carbon\Carbon::parse($order->created_at)->format('d/m/Y H:i') }}</td>
                            <td>
                                <div>{{ $order->receiver_name }}</div>
                                <small class="text-muted">{{ $order->receiver_phone }}</small>
                            </td>
                            <td class="fw-semibold text-danger">{{ number_format($total, 0, ',', '.') }} đ</td>
                            <td><span class="badge {{ $st['badge'] }}">{{ $st['label'] }}</span></td>
                            <td class="text-end">
                                <a href="{{ route('orders.show', $order->id) }}" class="btn btn-sm btn-outline-dark">Chi tiết</a>
                                @if($order->status === 'pending')
                                    <form action="{{ route('orders.cancel', $order->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Bạn chắc chắn muốn hủy đơn hàng #{{ $order->id }}?');">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hủy đơn</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $orders->links() }}</div>
    @endif
</div>
@endsection