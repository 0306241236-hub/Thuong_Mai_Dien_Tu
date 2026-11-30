@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold m-0">Quản lý người dùng (Admin)</h3>
        <a href="{{ url('/admin') }}" class="btn btn-outline-secondary btn-sm">← Quay lại Admin</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <!-- Bộ lọc & Tìm kiếm -->
    <form method="GET" action="{{ route('admin.users.index') }}" class="row g-2 mb-3">
        <div class="col-md-4">
            <input type="text" name="keyword" class="form-control form-control-sm"
                   placeholder="Tìm theo tên hoặc email..." value="{{ request('keyword') }}">
        </div>
        <div class="col-auto">
            <select name="role" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">-- Tất cả vai trò --</option>
                <option value="customer" {{ request('role') === 'customer' ? 'selected' : '' }}>Khách hàng (Customer)</option>
                <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Quản trị viên (Admin)</option>
            </select>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-sm btn-dark">Tìm kiếm</button>
            @if(request()->filled('keyword') || request()->filled('role'))
                <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-secondary">Xóa lọc</a>
            @endif
        </div>
    </form>

    <div class="table-responsive bg-white rounded shadow-sm">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Họ tên</th>
                    <th>Email</th>
                    <th>Số điện thoại</th>
                    <th>Địa chỉ</th>
                    <th>Vai trò</th>
                    
                    @if($hasIsActive || $hasStatus)
                        <th>Trạng thái</th>
                    @endif
                    <th>Ngày tạo</th>
                    <th class="text-end">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $u)
                    @php
                        $displayName = $u->full_name ?? $u->name ?? 'Chưa cập nhật';
                        $isCurrentUser = ($u->id === auth()->id());
                        $isActiveUser = true;
                        if ($hasIsActive) {
                            $isActiveUser = (bool) $u->is_active;
                        } elseif ($hasStatus) {
                            $isActiveUser = ($u->status === 'active' || $u->status == 1);
                        }
                    @endphp
                    <tr>
                        <td class="fw-semibold">#{{ $u->id }}</td>
                        <td>
                            {{ $displayName }}
                            @if($isCurrentUser)
                                <span class="badge bg-secondary ms-1">Bạn</span>
                            @endif
                        </td>
                        <td>{{ $u->email }}</td>
                        <td>{{ !empty($u->phone) ? $u->phone : '-' }}</td>
                        <td>{{ !empty($u->address) ? $u->address : 'Chưa cập nhật' }}</td>
                        <td>
                            @if($u->role === 'admin')
                                <span class="badge bg-danger">Admin</span>
                            @else
                                <span class="badge bg-info text-dark">Customer</span>
                            @endif
                        </td>
                        @if($hasIsActive || $hasStatus)
                            <td>
                                @if($isActiveUser)
                                    <span class="badge bg-success">Hoạt động</span>
                                @else
                                    <span class="badge bg-secondary">Đã khóa</span>
                                @endif
                            </td>
                        @endif
                        <td>{{ $u->created_at ? \Carbon\Carbon::parse($u->created_at)->format('d/m/Y') : '-' }}</td>
                        <td class="text-end">
                            @if(!$isCurrentUser)
                                <!-- Đổi vai trò -->
                                <form action="{{ route('admin.users.updateRole', $u->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="role" value="{{ $u->role === 'admin' ? 'customer' : 'admin' }}">
                                    <button type="submit" class="btn btn-sm btn-outline-primary"
                                            onclick="return confirm('Đổi vai trò của {{ $u->email }}?')">
                                        {{ $u->role === 'admin' ? 'Hạ xuống Customer' : 'Cấp quyền Admin' }}
                                    </button>
                                </form>

                                <!-- Khóa / Mở khóa -->
                                @if($hasIsActive || $hasStatus)
                                    <form action="{{ route('admin.users.toggleStatus', $u->id) }}" method="POST" class="d-inline ms-1">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm {{ $isActiveUser ? 'btn-outline-danger' : 'btn-outline-success' }}"
                                                onclick="return confirm('{{ $isActiveUser ? 'Khóa' : 'Mở khóa' }} tài khoản {{ $u->email }}?')">
                                            {{ $isActiveUser ? 'Khóa' : 'Mở khóa' }}
                                        </button>
                                    </form>
                                @endif
                            @else
                                <span class="text-muted small">Tài khoản hiện tại</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center py-4 text-muted">Không tìm thấy người dùng nào.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">{{ $users->withQueryString()->links() }}</div>
</div>
@endsection