<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    // Hiển thị lịch sử cập nhật
    public function index(Request $request)
    {
        $query = ActivityLog::with('user');

        // Tìm theo tên đối tượng hoặc mã đối tượng
        if ($request->filled('keyword')) {
            $keyword = $request->keyword;

            $query->where(function ($q) use ($keyword) {
                $q->where('object_name', 'like', "%{$keyword}%")
                    ->orWhere('object_id', 'like', "%{$keyword}%");
            });
        }

        // Lọc theo người thực hiện
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Lọc theo thao tác
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        // Lọc theo loại đối tượng
        if ($request->filled('object_type')) {
            $query->where('object_type', $request->object_type);
        }

        // Lọc theo khoảng thời gian
        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        $activityLogs = $query
            ->orderByDesc('created_at')
            ->orderByDesc('log_id')
            ->paginate(15)
            ->withQueryString();

        // Danh sách người dùng để lọc
        $users = \App\Models\User::orderBy('full_name')->get();

        return view('activity-logs.index', compact(
            'activityLogs',
            'users'
        ));
    }
}
