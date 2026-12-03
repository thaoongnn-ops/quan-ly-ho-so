@extends('layouts.app')

@section('content')
    @php
        $isSelf = auth()->id() === $user->user_id;
    @endphp

    <div class="create-container">

        <div class="page-heading">
            <div>
                <h1>Chỉnh sửa người dùng</h1>
                <p>Cập nhật thông tin và quyền truy cập của tài khoản.</p>
            </div>

            <a href="{{ route('users.index') }}" class="btn-back">
                ← Quay lại
            </a>
        </div>

        <div class="form-card">
            <div class="form-heading">
                <h3>Thông tin tài khoản</h3>
                <p>Mã người dùng: <strong>{{ $user->user_id }}</strong></p>
            </div>

            <form action="{{ route('users.update', $user->user_id) }}" method="POST">
                @csrf
                @method('PUT')

                @if (session('error'))
                    <div class="alert-error">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert-error">
                        Vui lòng kiểm tra lại thông tin đã nhập.
                    </div>
                @endif

                <div class="form-grid">

                    <div class="form-group full-width">
                        <label>Họ và tên <span class="required">*</span></label>
                        <input type="text" name="full_name" value="{{ old('full_name', $user->full_name) }}"
                            placeholder="Nhập họ và tên">

                        @error('full_name')
                            <small class="error-message">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group full-width">
                        <label>Địa chỉ email <span class="required">*</span></label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}"
                            placeholder="example@email.com">

                        @error('email')
                            <small class="error-message">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Vai trò <span class="required">*</span></label>

                        @if ($isSelf)
                            <input type="hidden" name="role_id" value="{{ $user->role_id }}">
                            <input type="text" value="Quản trị viên" disabled>
                            <small class="input-note">
                                Không thể thay đổi vai trò của tài khoản đang đăng nhập.
                            </small>
                        @else
                            <select name="role_id">
                                <option value="">-- Chọn vai trò --</option>

                                @foreach ($roles as $role)
                                                <option value="{{ $role->role_id }}" {{ old('role_id', $user->role_id) == $role->role_id ? 'selected' : '' }}>
                                                    {{ $role->role_name === 'administrator'
                                    ? 'Quản trị viên'
                                    : ($role->role_name === 'archive_manager'
                                        ? 'Quản lý tài liệu'
                                        : 'Nhân viên nhập liệu') }}
                                                </option>
                                @endforeach
                            </select>
                        @endif

                        @error('role_id')
                            <small class="error-message">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Trạng thái <span class="required">*</span></label>

                        @if ($isSelf)
                            <input type="hidden" name="status" value="active">
                            <input type="text" value="Đang hoạt động" disabled>
                            <small class="input-note">
                                Không thể tự khóa tài khoản đang đăng nhập.
                            </small>
                        @else
                            <select name="status">
                                <option value="active" {{ old('status', $user->status) == 'active' ? 'selected' : '' }}>
                                    Đang hoạt động
                                </option>

                                <option value="inactive" {{ old('status', $user->status) == 'inactive' ? 'selected' : '' }}>
                                    Đã khóa
                                </option>
                            </select>
                        @endif

                        @error('status')
                            <small class="error-message">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Mật khẩu mới</label>
                        <input type="password" name="password" placeholder="Để trống nếu không đổi mật khẩu">

                        @error('password')
                            <small class="error-message">{{ $message }}</small>
                        @enderror

                        <small class="input-note">
                            Nếu thay đổi, mật khẩu phải có ít nhất 8 ký tự.
                        </small>
                    </div>

                    <div class="form-group">
                        <label>Xác nhận mật khẩu mới</label>
                        <input type="password" name="password_confirmation" placeholder="Nhập lại mật khẩu mới">
                    </div>

                </div>

                <div class="form-footer">
                    <a href="{{ route('users.index') }}" class="btn-cancel">
                        Hủy
                    </a>

                    <button type="submit" class="btn-submit">
                        Lưu thay đổi
                    </button>
                </div>
            </form>
        </div>
    </div>

    <style>
        .create-container {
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

        .btn-back {
            padding: 10px 16px;
            background: #EDF2F7;
            color: #475569;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
        }

        .form-card {
            background: white;
            border: 1px solid #E8EDF3;
            border-radius: 14px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        .form-heading {
            padding: 22px 25px;
            border-bottom: 1px solid #EDF1F5;
        }

        .form-heading h3 {
            color: #31577F;
            font-size: 17px;
            margin: 0 0 7px;
        }

        .form-heading p {
            color: #718096;
            font-size: 13px;
            margin: 0;
        }

        .form-heading strong {
            color: #477FBF;
        }

        .required {
            color: #DC2626;
        }

        .form-grid {
            padding: 25px;
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 22px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .full-width {
            grid-column: 1 / -1;
        }

        .form-group label {
            color: #475569;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            height: 44px;
            padding: 0 13px;
            border: 1px solid #D8E0E9;
            border-radius: 8px;
            color: #334155;
            font-size: 13px;
            outline: none;
            background: white;
            box-sizing: border-box;
        }

        .form-group input:focus,
        .form-group select:focus {
            border-color: #477FBF;
            box-shadow: 0 0 0 3px rgba(71, 127, 191, 0.1);
        }

        .form-group input:disabled {
            background: #F1F5F9;
            color: #64748B;
            cursor: not-allowed;
        }

        .input-note {
            margin-top: 7px;
            color: #94A3B8;
            font-size: 11px;
        }

        .error-message {
            color: #DC2626;
            font-size: 12px;
            margin-top: 6px;
        }

        .alert-error {
            margin: 20px 25px 0;
            padding: 12px 15px;
            background: #FEF2F2;
            border: 1px solid #FECACA;
            border-radius: 8px;
            color: #B91C1C;
            font-size: 13px;
        }

        .form-footer {
            padding: 18px 25px;
            border-top: 1px solid #EDF1F5;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .btn-cancel,
        .btn-submit {
            padding: 11px 20px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            border: none;
        }

        .btn-cancel {
            background: #EDF2F7;
            color: #475569;
        }

        .btn-submit {
            background: #31577F;
            color: white;
        }

        .btn-submit:hover {
            background: #244563;
        }

        @media (max-width: 650px) {
            .page-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .full-width {
                grid-column: auto;
            }
        }
    </style>
@endsection