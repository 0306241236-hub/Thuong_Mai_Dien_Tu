<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class UserController extends Controller
{
    /**
     * TM-14: Danh sách & tìm kiếm người dùng
     */
    public function index(Request $request)
    {
        $query = DB::table('users');

        if ($request->filled('keyword')) {
            $kw = '%' . trim($request->keyword) . '%';
            $query->where(function ($q) use ($kw) {
                $q->where('email', 'like', $kw);
                if (Schema::hasColumn('users', 'full_name')) {
                    $q->orWhere('full_name', 'like', $kw);
                }
                if (Schema::hasColumn('users', 'name')) {
                    $q->orWhere('name', 'like', $kw);
                }
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $users = $query->orderByDesc('id')->paginate(10);

        $hasIsActive = Schema::hasColumn('users', 'is_active');
        $hasStatus   = Schema::hasColumn('users', 'status');

        return view('admin.users.index', compact('users', 'hasIsActive', 'hasStatus'));
    }

    /**
     * TM-14: Đổi vai trò (customer <-> admin)
     */
    public function updateRole(Request $request, $id)
    {
        $request->validate([
            'role' => 'required|in:customer,admin',
        ]);

        if ((int) $id === Auth::id()) {
            return back()->with('error', 'Không thể tự thay đổi vai trò của chính tài khoản đang đăng nhập!');
        }

        $user = DB::table('users')->where('id', $id)->first();
        if (!$user) {
            abort(404);
        }

        DB::table('users')->where('id', $id)->update([
            'role'       => $request->role,
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Đã cập nhật vai trò cho ' . $user->email . '!');
    }

    /**
     * TM-14: Khóa / Mở khóa tài khoản
     */
    public function toggleStatus($id)
    {
        if ((int) $id === Auth::id()) {
            return back()->with('error', 'Không thể tự khóa tài khoản của chính mình!');
        }

        $user = DB::table('users')->where('id', $id)->first();
        if (!$user) {
            abort(404);
        }

        // Xác định trạng thái hiện tại đang hoạt động hay đang khóa
        $currentlyActive = true;
        if (Schema::hasColumn('users', 'is_active')) {
            $currentlyActive = (bool) $user->is_active;
        } elseif (Schema::hasColumn('users', 'status')) {
            $currentlyActive = !in_array($user->status, ['locked', 'banned', 'inactive', 0, '0'], true);
        } elseif (Schema::hasColumn('users', 'is_locked')) {
            $currentlyActive = !(bool) $user->is_locked;
        }

        $willBeActive = !$currentlyActive;
        $updateData = ['updated_at' => now()];

        if (Schema::hasColumn('users', 'is_active')) {
            $updateData['is_active'] = $willBeActive ? 1 : 0;
        }
        if (Schema::hasColumn('users', 'status')) {
            $updateData['status'] = $willBeActive ? 'active' : 'locked';
        }
        if (Schema::hasColumn('users', 'is_locked')) {
            $updateData['is_locked'] = $willBeActive ? 0 : 1;
        }

        DB::table('users')->where('id', $id)->update($updateData);

        $msg = $willBeActive ? 'Đã mở khóa tài khoản ' : 'Đã khóa tài khoản ';
        return back()->with('success', $msg . $user->email . '!');
    }
}