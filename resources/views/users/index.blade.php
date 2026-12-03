@extends('layouts.app')

@section('content')
    <div class="page-container">

        <div class="page-heading">
            <div>
                <h1>Quản lý người dùng</h1>
                <p>Quản lý tài khoản và phân quyền truy cập hệ thống.</p>
            </div>

            <a href="{{ route('users.create') }}" class="btn-add">
                + Thêm người dùng
            </a>
        </div>

        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert-error">{{ session('error') }}</div>
        @endif

        <div class="statistics">
            <div class="stat-card">
                <div class="stat-label">Tổng người dùng</div>
                <div class="stat-value">{{ $users->total() }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Đang hoạt động</div>
                <div class="stat-value">
                    {{ \App\Models\User::where('status', 'active')->count() }}
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Đã khóa</div>
                <div class="stat-value">
                    {{ \App\Models\User::where('status', 'inactive')->count() }}
                </div>
            </div>
        </div>

        <div class="filter-card">
            <form action="{{ route('users.index') }}" method="GET">
                <div class="filter-grid">
                    <div class="filter-group">
                        <label>Từ khóa</label>
                        <input type="text" name="keyword" value="{{ request('keyword') }}"
                            placeholder="Mã người dùng, họ tên, email...">
                    </div>

                    <div class="filter-group">
                        <label>Vai trò</label>
                        <select name="role_id">
                            <option value="">Tất cả vai trò</option>
                            @foreach ($roles as $role)
                                                <option value="{{ $role->role_id }}" {{ request('role_id') == $role->role_id ? 'selected' : '' }}>
                                                    {{ $role->role_name === 'administrator' ? 'Quản trị viên' :
                                ($role->role_name === 'archive_manager' ? 'Quản lý tài liệu' : 'Nhân viên nhập liệu') }}
                                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="filter-group">
                        <label>Trạng thái</label>
                        <select name="status">
                            <option value="">Tất cả trạng thái</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>
                                Đang hoạt động
                            </option>
                            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>
                                Đã khóa
                            </option>
                        </select>
                    </div>

                    <div class="filter-actions">
                        <button type="submit" class="btn-filter">Tìm kiếm</button>
                        <a href="{{ route('users.index') }}" class="btn-reset">Làm mới</a>
                    </div>
                </div>
            </form>
        </div>

        <div class="table-card">
            <div class="table-heading">
                <h3>Danh sách tài khoản</h3>
                <span>{{ $users->total() }} người dùng</span>
            </div>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Mã người dùng</th>
                            <th>Họ và tên</th>
                            <th>Email</th>
                            <th>Vai trò</th>
                            <th>Trạng thái</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($users as $index => $user)
                            <tr>
                                <td>{{ $users->firstItem() + $index }}</td>
                                <td class="user-code">{{ $user->user_id }}</td>
                                <td class="user-name">{{ $user->full_name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    @php
                                        $roleName = $user->role?->role_name;
                                    @endphp

                                    @if ($roleName === 'administrator')
                                        <span class="role-badge role-admin">Quản trị viên</span>
                                    @elseif ($roleName === 'archive_manager')
                                        <span class="role-badge role-manager">Quản lý tài liệu</span>
                                    @else
                                        <span class="role-badge role-staff">Nhân viên nhập liệu</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($user->status === 'active')
                                        <span class="status-badge status-active">Đang hoạt động</span>
                                    @else
                                        <span class="status-badge status-inactive">Đã khóa</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="user-actions">
                                        <a href="{{ route('users.edit', $user->user_id) }}" class="btn-edit-user">
                                            Chỉnh sửa
                                        </a>

                                        @if ($user->user_id !== auth()->id())
                                            <form action="{{ route('users.toggle-status', $user->user_id) }}" method="POST"
                                                onsubmit="return confirm('Bạn có chắc chắn muốn {{ $user->status === 'active' ? 'khóa' : 'mở khóa' }} tài khoản này không?');">
                                                @csrf
                                                @method('PATCH')

                                                @if ($user->status === 'active')
                                                    <button type="submit" class="btn-lock-user">
                                                        Khóa
                                                    </button>
                                                @else
                                                    <button type="submit" class="btn-unlock-user">
                                                        Mở khóa
                                                    </button>
                                                @endif
                                            </form>
                                        @endif
                                    </div>
                                </td>
                        @empty
                                <tr>
                                    <td colspan="7" class="empty-state">
                                        Không tìm thấy người dùng phù hợp.
                                    </td>
                                </tr>
                            @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pagination-wrapper">
                {{ $users->links() }}
            </div>
        </div>
    </div>

    <style>
        .page-container {
            padding: 5px 0;
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 15px;
        }

        .page-heading h1 {
            color: #31577F;
            font-size: 25px;
            font-weight: 700;
            margin: 0 0 7px;
        }

        .page-heading p {
            color: #718096;
            font-size: 14px;
            margin: 0;
        }

        .btn-add {
            background: #31577F;
            color: white;
            padding: 11px 18px;
            border-radius: 9px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            white-space: nowrap;
        }

        .btn-add:hover {
            background: #244563;
        }

        .statistics {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 22px;
        }

        .stat-card,
        .filter-card,
        .table-card {
            background: white;
            border-radius: 14px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.05);
            border: 1px solid #E8EDF3;
        }

        .stat-card {
            padding: 20px 22px;
        }

        .stat-label {
            color: #718096;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .stat-value {
            color: #31577F;
            font-size: 27px;
            font-weight: 700;
        }

        .filter-card {
            padding: 20px;
            margin-bottom: 22px;
        }

        .filter-grid {
            display: grid;
            grid-template-columns: 2fr 1.2fr 1.2fr auto;
            gap: 15px;
            align-items: end;
        }

        .filter-group label {
            display: block;
            color: #475569;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .filter-group input,
        .filter-group select {
            width: 100%;
            height: 42px;
            padding: 0 12px;
            border: 1px solid #D8E0E9;
            border-radius: 8px;
            color: #334155;
            font-size: 13px;
            outline: none;
            background: white;
        }

        .filter-group input:focus,
        .filter-group select:focus {
            border-color: #477FBF;
        }

        .filter-actions {
            display: flex;
            gap: 8px;
        }

        .btn-filter,
        .btn-reset {
            height: 42px;
            padding: 0 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
        }

        .btn-filter {
            background: #31577F;
            color: white;
        }

        .btn-reset {
            background: #EDF2F7;
            color: #475569;
        }

        .table-card {
            overflow: hidden;
        }

        .table-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 22px;
            border-bottom: 1px solid #EDF1F5;
        }

        .table-heading h3 {
            color: #31577F;
            font-size: 17px;
            margin: 0;
        }

        .table-heading span {
            color: #718096;
            font-size: 13px;
        }

        .table-responsive {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 950px;
        }

        thead {
            background: #F5F8FC;
        }

        th {
            color: #475569;
            font-size: 12px;
            font-weight: 700;
            text-align: left;
            padding: 15px 14px;
            white-space: nowrap;
        }

        td {
            padding: 15px 14px;
            color: #475569;
            font-size: 13px;
            border-top: 1px solid #EDF1F5;
        }

        .user-code {
            color: #477FBF;
            font-weight: 600;
        }

        .user-name {
            color: #263B53;
            font-weight: 600;
        }

        .role-badge,
        .status-badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .role-admin {
            background: #EDE9FE;
            color: #6D28D9;
        }

        .role-manager {
            background: #DBEAFE;
            color: #1D4ED8;
        }

        .role-staff {
            background: #FEF3C7;
            color: #92400E;
        }

        .status-active {
            background: #DCFCE7;
            color: #15803D;
        }

        .status-inactive {
            background: #FEE2E2;
            color: #DC2626;
        }

        .action-placeholder {
            color: #94A3B8;
            font-size: 12px;
        }

        .empty-state {
            text-align: center;
            padding: 35px !important;
            color: #94A3B8;
        }

        .pagination-wrapper {
            padding: 18px 22px;
        }

        .alert-success,
        .alert-error {
            padding: 13px 18px;
            margin-bottom: 20px;
            border-radius: 10px;
            font-size: 14px;
        }

        .alert-success {
            background: #DCFCE7;
            color: #166534;
        }

        .alert-error {
            background: #FEE2E2;
            color: #B91C1C;
        }

        .btn-edit-user {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 7px;
            background: #DBEAFE;
            color: #1D4ED8;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
        }

        .btn-edit-user:hover {
            background: #BFDBFE;
        }

        @media (max-width: 1000px) {
            .filter-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 650px) {
            .page-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .statistics {
                grid-template-columns: 1fr;
            }

            .filter-grid {
                grid-template-columns: 1fr;
            }
        }

        .user-actions {
            display: flex;
            align-items: center;
            gap: 7px;
            flex-wrap: wrap;
        }

        .user-actions form {
            margin: 0;
        }

        .btn-lock-user,
        .btn-unlock-user {
            padding: 7px 12px;
            border: none;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            white-space: nowrap;
        }

        .btn-lock-user {
            background: #FEE2E2;
            color: #DC2626;
        }

        .btn-lock-user:hover {
            background: #FECACA;
        }

        .btn-unlock-user {
            background: #DCFCE7;
            color: #15803D;
        }

        .btn-unlock-user:hover {
            background: #BBF7D0;
        }
    </style>
@endsection