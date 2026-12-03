@extends('layouts.app')

@section('content')
    <div class="create-container">

        <div class="page-heading">
            <div>
                <h1>Thêm người dùng</h1>
                <p>Nhập thông tin tài khoản và thiết lập vai trò truy cập hệ thống.</p>
            </div>

            <a href="{{ route('users.index') }}" class="btn-back">
                ← Quay lại
            </a>
        </div>

        <div class="form-card">
            <div class="form-heading">
                <h3>Thông tin tài khoản</h3>
                <p>Các trường có dấu <span class="required">*</span> là bắt buộc.</p>
            </div>

            <form action="{{ route('users.store') }}" method="POST">
                @csrf

                <div class="form-grid">

                    <div class="form-group full-width">
                        <label>Họ và tên <span class="required">*</span></label>
                        <input type="text" name="full_name" value="{{ old('full_name') }}"
                            placeholder="Nhập họ và tên người dùng">
                        @error('full_name')
                            <small class="error-message">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group full-width">
                        <label>Địa chỉ email <span class="required">*</span></label>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="example@email.com">
                        @error('email')
                            <small class="error-message">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Mật khẩu <span class="required">*</span></label>
                        <input type="password" name="password" placeholder="Nhập mật khẩu">
                        @error('password')
                            <small class="error-message">{{ $message }}</small>
                        @enderror
                        <small class="input-note">Mật khẩu tối thiểu 8 ký tự.</small>
                    </div>

                    <div class="form-group">
                        <label>Xác nhận mật khẩu <span class="required">*</span></label>
                        <input type="password" name="password_confirmation" placeholder="Nhập lại mật khẩu">
                    </div>

                    <div class="form-group full-width">
                        <label>Vai trò <span class="required">*</span></label>
                        <select name="role_id">
                            <option value="">-- Chọn vai trò --</option>

                            @foreach ($roles as $role)
                                                <option value="{{ $role->role_id }}" {{ old('role_id') == $role->role_id ? 'selected' : '' }}>
                                                    {{ $role->role_name === 'administrator' ? 'Quản trị viên' :
                                ($role->role_name === 'archive_manager' ? 'Quản lý tài liệu' : 'Nhân viên nhập liệu') }}
                                                </option>
                            @endforeach
                        </select>
                        @error('role_id')
                            <small class="error-message">{{ $message }}</small>
                        @enderror
                    </div>

                </div>

                <div class="form-footer">
                    <a href="{{ route('users.index') }}" class="btn-cancel">
                        Hủy
                    </a>

                    <button type="submit" class="btn-submit">
                        Lưu người dùng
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