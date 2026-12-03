@extends('layouts.app')

@section('content')
    <style>
        .create-container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 25px;
        }

        .create-header {
            margin-bottom: 25px;
        }

        .create-header h2 {
            color: #315F91;
            font-size: 25px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .create-header p {
            color: #718096;
            margin: 0;
        }

        .create-card {
            background: #fff;
            border: 1px solid #DFEAF5;
            border-radius: 18px;
            padding: 28px;
            box-shadow: 0 5px 18px rgba(75, 125, 170, 0.07);
        }

        .form-section-title {
            color: #477FBF;
            font-size: 17px;
            font-weight: 700;
            margin: 8px 0 22px;
            padding-bottom: 12px;
            border-bottom: 1px solid #E6EEF7;
        }

        .form-section-title:not(:first-of-type) {
            margin-top: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            color: #40566F;
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .form-control {
            display: block;
            width: 100%;
            min-height: 44px;
            padding: 10px 13px;
            border: 1px solid #D6E2EF;
            border-radius: 10px;
            font-size: 14px;
            color: #334155;
            background: #FBFDFF;
            box-sizing: border-box;
            transition: 0.2s;
        }

        .form-control:focus {
            outline: none;
            border-color: #79A9D8;
            box-shadow: 0 0 0 3px rgba(121, 169, 216, 0.15);
            background: #fff;
        }

        textarea.form-control {
            min-height: 105px;
            resize: vertical;
        }

        .required {
            color: #DC6B75;
        }

        .form-note {
            color: #8493A5;
            font-size: 12px;
            margin-top: 7px;
            line-height: 1.5;
        }

        .error-message {
            color: #D14F5B;
            font-size: 13px;
            margin-top: 5px;
        }

        .alert-error {
            background: #FFF1F2;
            color: #BE4451;
            border: 1px solid #F6CDD1;
            border-radius: 10px;
            padding: 13px 16px;
            margin-bottom: 22px;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 28px;
            padding-top: 22px;
            border-top: 1px solid #E6EEF7;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 11px 22px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-back {
            background: #EDF3F9;
            color: #58718B;
        }

        .btn-back:hover {
            background: #DFEAF5;
            color: #40566F;
        }

        .btn-submit {
            background: #477FBF;
            color: #fff;
        }

        .btn-submit:hover {
            background: #356DAE;
            color: #fff;
        }

        @media (max-width: 650px) {
            .create-container {
                padding: 15px;
            }

            .create-card {
                padding: 18px;
            }

            .form-actions {
                flex-direction: column-reverse;
            }

            .form-actions .btn {
                width: 100%;
            }
        }
    </style>

    <div class="create-container">
        <div class="create-header">
            <h2>Thêm tài liệu mới</h2>
            <p>Nhập thông tin và tải lên file tài liệu lưu trữ.</p>
        </div>

        <div class="create-card">

            @if ($errors->any())
                <div class="alert-error">
                    <strong>Vui lòng kiểm tra lại thông tin:</strong>
                    <ul style="margin: 8px 0 0; padding-left: 20px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('documents.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <h3 class="form-section-title">Thông tin tài liệu</h3>

                <div class="form-group">
                    <label for="document_name">Tên tài liệu <span class="required">*</span></label>
                    <input type="text" id="document_name" name="document_name" class="form-control"
                        value="{{ old('document_name') }}" placeholder="Nhập tên tài liệu..." required>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="document_type">Loại tài liệu</label>
                            <input type="text" id="document_type" name="document_type" class="form-control"
                                value="{{ old('document_type') }}" placeholder="Ví dụ: Nghị quyết, Quyết định...">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="document_number">Số hiệu văn bản</label>
                            <input type="text" id="document_number" name="document_number" class="form-control"
                                value="{{ old('document_number') }}" placeholder="Ví dụ: 01-NQ/ĐH">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="issuing_authority">Cơ quan ban hành</label>
                            <input type="text" id="issuing_authority" name="issuing_authority" class="form-control"
                                value="{{ old('issuing_authority') }}" placeholder="Nhập cơ quan ban hành...">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="issue_date">Ngày ban hành</label>
                            <input type="date" id="issue_date" name="issue_date" class="form-control"
                                value="{{ old('issue_date') }}">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="term_period">Nhiệm kỳ</label>
                            <input type="text" id="term_period" name="term_period" class="form-control"
                                value="{{ old('term_period') }}" placeholder="Ví dụ: 2025–2030">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="category_id">Danh mục phân loại</label>
                            <select id="category_id" name="category_id" class="form-control">
                                <option value="">-- Chưa chọn danh mục --</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->category_id }}" {{ old('category_id') == $category->category_id ? 'selected' : '' }}>
                                        {{ $category->category_code }} - {{ $category->category_name }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="form-note">
                                Chọn danh mục đã được xác định từ trước; hệ thống không tự động phân loại AI.
                            </div>
                        </div>
                    </div>
                </div>

                <h3 class="form-section-title">Nội dung và file đính kèm</h3>

                <div class="form-group">
                    <label for="summary">Tóm tắt nội dung</label>
                    <textarea id="summary" name="summary" class="form-control"
                        placeholder="Nhập nội dung tóm tắt...">{{ old('summary') }}</textarea>
                </div>

                <div class="form-group">
                    <label for="notes">Ghi chú</label>
                    <textarea id="notes" name="notes" class="form-control"
                        placeholder="Nhập ghi chú nếu có...">{{ old('notes') }}</textarea>
                </div>

                <div class="form-group">
                    <label for="file">File tài liệu <span class="required">*</span></label>
                    <input type="file" id="file" name="file" class="form-control"
                        accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png" required>
                    <div class="form-note">
                        Định dạng: PDF, Word, Excel, JPG, PNG. Dung lượng tối đa 20MB.
                    </div>
                </div>

                <div class="form-actions">
                    <a href="{{ route('documents.index') }}" class="btn btn-back">
                        Quay lại
                    </a>

                    <button type="submit" class="btn btn-submit">
                        Lưu tài liệu
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection