@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold m-0">Quản lý đơn hàng (Admin)</h3>
        <a href="{{ url('/admin') }}" class="btn btn-outline-secondary btn-sm">← Quay lại Admin</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form method="GET" action="{{ route('admin.orders.index') }}" class="row g-2 mb-3">
        <div class="col-auto">
            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">-- Tất cả trạng thái --</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Chờ xác nhận</option>
                <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Đã xác nhận</option>
                <option value="shipping" {{ request('status') === 'shipping' ? 'selected' : '' }}>Đang giao hàng</option>
                <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Hoàn thành</option>
                <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Đã hủy</option>
            </select>
        </div>
    </form>

    @php
        $statusMap = [
            'pending'   => ['label' => 'Chờ xác nhận', 'badge' => 'bg-warning text-dark'],
            'confirmed' => ['label' => 'Đã xác nhận',  'badge' => 'bg-info text-dark'],
            'shipping'  => ['label' => 'Đang giao hàng', 'badge' => 'bg-primary'],
            'completed' => ['label' => 'Hoàn thành',   'badge' => 'bg-success'],
            'cancelled' => ['label' => 'Đã hủy',       'badge' => 'bg-secondary'],
        ];
    @endphp

    <div class="table-responsive bg-white rounded shadow-sm">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Mã đơn</th>
                    <th>Khách hàng</th>
                    <th>Ngày đặt</th>
                    <th>Tổng tiền</th>
                    <th>Trạng thái</th>
                    <th class="text-end">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    @php
                        $total = $order->total_amount ?? $order->total_price ?? 0;
                        $st = $statusMap[$order->status] ?? ['label' => $order->status, 'badge' => 'bg-secondary'];
                    @endphp
                    <tr>
                        <td class="fw-semibold">#{{ $order->id }}</td>
                        <td>
                            <div>{{ $order->receiver_name }} ({{ $order->receiver_phone }})</div>
                            <small class="text-muted">{{ $order->user_email }}</small>
                        </td>
                        <td>{{ \Carbon\Carbon::parse($order->created_at)->format('d/m/Y H:i') }}</td>
                        <td class="fw-semibold text-danger">{{ number_format($total, 0, ',', '.') }} đ</td>
                        <td><span class="badge {{ $st['badge'] }}">{{ $st['label'] }}</span></td>
                        <td class="text-end">
                            <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-primary">Xử lý / Chi tiết</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Chưa có đơn hàng nào.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $orders->withQueryString()->links() }}</div>
</div>
@endsection