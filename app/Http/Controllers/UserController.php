<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Danh sách người dùng
     */
    public function index(Request $request)
    {
        $query = User::with('role');

        if ($request->filled('keyword')) {
            $keyword = $request->keyword;

            $query->where(function ($q) use ($keyword) {
                $q->where('user_id', 'like', "%{$keyword}%")
                    ->orWhere('full_name', 'like', "%{$keyword}%")
                    ->orWhere('email', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('role_id')) {
            $query->where('role_id', $request->role_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $users = $query->orderBy('user_id')
            ->paginate(10)
            ->withQueryString();

        $roles = Role::orderBy('role_id')->get();

        return view('users.index', compact('users', 'roles'));
    }

    /**
     * Hiển thị form thêm người dùng
     */
    public function create()
    {
        $roles = Role::orderBy('role_id')->get();

        return view('users.create', compact('roles'));
    }

    /**
     * Lưu người dùng mới
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role_id' => ['required', 'exists:roles,role_id'],
        ], [
            'full_name.required' => 'Vui lòng nhập họ và tên.',
            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Email không hợp lệ.',
            'email.unique' => 'Email này đã được sử dụng.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
            'password.min' => 'Mật khẩu phải có ít nhất 8 ký tự.',
            'password.confirmed' => 'Mật khẩu xác nhận không khớp.',
            'role_id.required' => 'Vui lòng chọn vai trò.',
            'role_id.exists' => 'Vai trò không hợp lệ.',
        ]);

        $user = DB::transaction(function () use ($validated) {

            $lastNumber = User::where('user_id', 'like', 'USER_%')
                ->selectRaw("MAX(CAST(SUBSTRING(user_id, 6) AS UNSIGNED)) as max_number")
                ->value('max_number');

            $nextNumber = ((int) $lastNumber) + 1;

            $user = User::create([
                'user_id' => 'USER_' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT),
                'full_name' => $validated['full_name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'role_id' => $validated['role_id'],
                'status' => 'active',
            ]);

            \App\Services\ActivityLogger::log(
                'create',
                'user',
                $user->user_id,
                $user->full_name,
                null,
                [
                    'user_id' => $user->user_id,
                    'full_name' => $user->full_name,
                    'email' => $user->email,
                    'role_id' => $user->role_id,
                    'status' => $user->status,
                ]
            );

            return $user;
        });

        return redirect()->route('users.index')
            ->with('success', 'Thêm người dùng thành công!');
    }

    /**
     * Hiển thị form chỉnh sửa người dùng
     */
    public function edit($id)
    {
        $user = User::with('role')
            ->where('user_id', $id)
            ->firstOrFail();

        $roles = Role::orderBy('role_id')->get();

        return view('users.edit', compact('user', 'roles'));
    }

    /**
     * Cập nhật thông tin người dùng
     */
    public function update(Request $request, $id)
    {
        $user = User::where('user_id', $id)->firstOrFail();

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->user_id, 'user_id'),
            ],
            'role_id' => ['required', 'exists:roles,role_id'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ], [
            'full_name.required' => 'Vui lòng nhập họ và tên.',
            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Email không hợp lệ.',
            'email.unique' => 'Email này đã được sử dụng.',
            'role_id.required' => 'Vui lòng chọn vai trò.',
            'role_id.exists' => 'Vai trò không hợp lệ.',
            'status.required' => 'Vui lòng chọn trạng thái.',
            'password.min' => 'Mật khẩu phải có ít nhất 8 ký tự.',
            'password.confirmed' => 'Mật khẩu xác nhận không khớp.',
        ]);

        try {
            DB::transaction(function () use ($user, $validated) {

                $lockedUser = User::where('user_id', $user->user_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $isSelf = Auth::id() === $lockedUser->user_id;

                // Không cho tự khóa tài khoản
                if ($isSelf && $validated['status'] !== 'active') {
                    throw new \RuntimeException(
                        'Không thể khóa tài khoản đang đăng nhập.'
                    );
                }

                // Không cho tự hạ quyền quản trị viên
                if (
                    $isSelf &&
                    $lockedUser->role?->role_name === 'administrator' &&
                    $validated['role_id'] !== $lockedUser->role_id
                ) {
                    throw new \RuntimeException(
                        'Không thể tự thay đổi vai trò quản trị viên của tài khoản đang đăng nhập.'
                    );
                }

                // Kiểm tra nếu quản trị viên bị khóa hoặc bị hạ quyền
                $isRemovingActiveAdmin =
                    $lockedUser->role?->role_name === 'administrator' &&
                    $lockedUser->status === 'active' &&
                    (
                        $validated['status'] !== 'active' ||
                        $validated['role_id'] !== $lockedUser->role_id
                    );

                if ($isRemovingActiveAdmin) {

                    $activeAdminCount = User::where('role_id', $lockedUser->role_id)
                        ->where('status', 'active')
                        ->lockForUpdate()
                        ->count();

                    if ($activeAdminCount <= 1) {
                        throw new \RuntimeException(
                            'Không thể khóa hoặc hạ quyền quản trị viên cuối cùng đang hoạt động.'
                        );
                    }
                }

                $oldValues = [
                    'full_name' => $lockedUser->full_name,
                    'email' => $lockedUser->email,
                    'role_id' => $lockedUser->role_id,
                    'status' => $lockedUser->status,
                ];

                $lockedUser->full_name = $validated['full_name'];
                $lockedUser->email = $validated['email'];
                $lockedUser->role_id = $validated['role_id'];
                $lockedUser->status = $validated['status'];

                if (!empty($validated['password'])) {
                    $lockedUser->password = $validated['password'];
                }

                $lockedUser->save();

                \App\Services\ActivityLogger::log(
                    'update',
                    'user',
                    $lockedUser->user_id,
                    $lockedUser->full_name,
                    $oldValues,
                    [
                        'full_name' => $lockedUser->full_name,
                        'email' => $lockedUser->email,
                        'role_id' => $lockedUser->role_id,
                        'status' => $lockedUser->status,
                    ]
                );
            });

            return redirect()->route('users.index')
                ->with('success', 'Cập nhật người dùng thành công!');

        } catch (\RuntimeException $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Khóa / mở khóa tài khoản
     */
    public function toggleStatus($id)
    {
        if (Auth::user()?->role?->role_name !== 'administrator') {
            abort(403);
        }

        try {
            DB::transaction(function () use ($id) {

                $user = User::where('user_id', $id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Không cho tự khóa tài khoản đang đăng nhập
                if (
                    Auth::id() === $user->user_id &&
                    $user->status === 'active'
                ) {
                    throw new \RuntimeException(
                        'Không thể khóa tài khoản đang đăng nhập.'
                    );
                }

                // Không cho khóa quản trị viên cuối cùng
                if (
                    $user->role?->role_name === 'administrator' &&
                    $user->status === 'active'
                ) {
                    $activeAdminCount = User::where('role_id', $user->role_id)
                        ->where('status', 'active')
                        ->lockForUpdate()
                        ->count();

                    if ($activeAdminCount <= 1) {
                        throw new \RuntimeException(
                            'Không thể khóa quản trị viên cuối cùng đang hoạt động.'
                        );
                    }
                }

                $oldValues = [
                    'status' => $user->status,
                ];

                $user->status = $user->status === 'active'
                    ? 'inactive'
                    : 'active';

                $user->save();

                \App\Services\ActivityLogger::log(
                    'update',
                    'user',
                    $user->user_id,
                    $user->full_name,
                    $oldValues,
                    ['status' => $user->status]
                );
            });

            return redirect()->route('users.index')
                ->with('success', 'Cập nhật trạng thái tài khoản thành công!');

        } catch (\RuntimeException $e) {
            return redirect()->route('users.index')
                ->with('error', $e->getMessage());
        }
    }
}
