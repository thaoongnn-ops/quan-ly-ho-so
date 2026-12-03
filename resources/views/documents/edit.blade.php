
@extends('layouts.app')

@section('title', 'Chỉnh sửa tài liệu')

@section('content')
    <div class="document-edit-page">

        <div class="page-heading">
            <div>
                <h1>Chỉnh sửa tài liệu</h1>
                <p>Cập nhật thông tin và file tài liệu trong hệ thống</p>
            </div>

            <a href="{{ route('documents.show', $document->document_id) }}" class="back-button">
                ← Quay lại chi tiết
            </a>
        </div>

        <form action="{{ route('documents.update', $document->document_id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="edit-card">

                <div class="document-header">
                    <div>
                        <span class="document-label">MÃ TÀI LIỆU</span>
                        <h2>{{ $document->document_id }}</h2>
                    </div>

                    <span class="status-badge">
                        {{ $document->status ?? 'Chưa xác định' }}
                    </span>
                </div>

                @if ($errors->any())
                    <div class="alert-error">
                        <strong>Vui lòng kiểm tra lại thông tin:</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="section-title">📄 Thông tin chung</div>

                <div class="form-grid">

                    <div class="form-group full-width">
                        <label>Tên tài liệu <span>*</span></label>
                        <input type="text"
                               name="document_name"
                               value="{{ old('document_name', $document->document_name) }}"
                               required>
                    </div>

                    <div class="form-group">
                        <label>Loại tài liệu</label>
                        <input type="text"
                               name="document_type"
                               value="{{ old('document_type', $document->document_type) }}"
                               placeholder="Ví dụ: Nghị quyết, Báo cáo...">
                    </div>

                    <div class="form-group">
                        <label>Số hiệu văn bản</label>
                        <input type="text"
                               name="document_number"
                               value="{{ old('document_number', $document->document_number) }}"
                               placeholder="Ví dụ: 01-NQ/TW">
                    </div>

                    <div class="form-group">
                        <label>Cơ quan ban hành</label>
                        <input type="text"
                               name="issuing_authority"
                               value="{{ old('issuing_authority', $document->issuing_authority) }}"
                               placeholder="Nhập cơ quan ban hành">
                    </div>

                    <div class="form-group">
                        <label>Ngày ban hành</label>
                        <input type="date"
                               name="issue_date"
                               value="{{ old('issue_date', $document->issue_date ? $document->issue_date->format('Y-m-d') : '') }}">
                    </div>

                    <div class="form-group">
                        <label>Nhiệm kỳ</label>
                        <input type="text"
                               name="term_period"
                               value="{{ old('term_period', $document->term_period) }}"
                               placeholder="Ví dụ: 2025-2030">
                    </div>

                    <div class="form-group">
                        <label>Mã cấu trúc / Nhóm hồ sơ</label>
                        <select name="category_id">
                            <option value="">-- Chưa xác định --</option>

                            @foreach ($categories as $category)
                                <option value="{{ $category->category_id }}"
                                    {{ old('category_id', $document->category_id) == $category->category_id ? 'selected' : '' }}>
                                    {{ $category->category_code }} - {{ $category->category_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>

                <div class="section-title">📝 Nội dung tài liệu</div>

                <div class="form-group">
                    <label>Nội dung trích yếu</label>
                    <textarea name="summary"
                              rows="4"
                              placeholder="Nhập nội dung trích yếu...">{{ old('summary', $document->summary) }}</textarea>
                </div>

                <div class="form-group">
                    <label>Ghi chú</label>
                    <textarea name="notes"
                              rows="3"
                              placeholder="Nhập ghi chú nếu có...">{{ old('notes', $document->notes) }}</textarea>
                </div>

                <div class="section-title">📎 File tài liệu</div>

                <div class="current-file">
                    <div class="file-icon">📄</div>
                    <div class="file-details">
                        <strong>File hiện tại</strong>

                        @if ($document->file_path)
                            <p>{{ basename($document->file_path) }}</p>
                        @else
                            <p>Chưa có file đính kèm</p>
                        @endif
                    </div>
                </div>

                <div class="form-group upload-group">
                    <label>Thay thế file mới</label>
                    <input type="file"
                           name="file"
                           accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png">

                    <small>
                        Không bắt buộc. Nếu không chọn file mới, hệ thống sẽ giữ nguyên file hiện tại.
                        Dung lượng tối đa 20MB.
                    </small>
                </div>

                <div class="form-actions">
                    <a href="{{ route('documents.show', $document->document_id) }}"
                       class="cancel-button">
                        Hủy
                    </a>

                    <button type="submit" class="save-button">
                        ✓ Lưu thay đổi
                    </button>
                </div>

            </div>
        </form>
    </div>
@endsection

@push('styles')
<style>
    .document-edit-page {
        color: #31577F;
    }

    .page-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 24px;
    }

    .page-heading h1 {
        font-size: 25px;
        font-weight: 700;
        margin: 0 0 7px;
    }

    .page-heading p {
        color: #8298B1;
        font-size: 16px;
        margin: 0;
    }

    .edit-card {
        background: #fff;
        border-radius: 22px;
        padding: 30px;
        box-shadow: 0 5px 20px rgba(91, 130, 175, 0.08);
    }

    .document-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-bottom: 24px;
        margin-bottom: 25px;
        border-bottom: 1px solid #EAF1F9;
    }

    .document-label {
        font-size: 13px;
        font-weight: 700;
        color: #8BA4C1;
        letter-spacing: 1px;
    }

    .document-header h2 {
        font-size: 24px;
        margin: 7px 0 0;
        color: #477FBF;
    }

    .status-badge {
        padding: 9px 16px;
        border-radius: 20px;
        background: #EAF4FF;
        color: #477FBF;
        font-size: 14px;
        font-weight: 600;
    }

    .section-title {
        font-size: 19px;
        font-weight: 700;
        color: #477FBF;
        margin: 28px 0 18px;
        padding-bottom: 12px;
        border-bottom: 1px solid #EAF1F9;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px 24px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .full-width {
        grid-column: 1 / -1;
    }

    .form-group label {
        display: block;
        font-size: 15px;
        font-weight: 600;
        color: #527395;
        margin-bottom: 9px;
    }

    .form-group label span {
        color: #E57373;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #DCE8F5;
        border-radius: 11px;
        background: #FBFDFF;
        color: #31577F;
        font-size: 15px;
        font-family: inherit;
        outline: none;
        transition: 0.2s;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        border-color: #80AEE0;
        box-shadow: 0 0 0 3px rgba(71, 127, 191, 0.10);
        background: #fff;
    }

    .form-group textarea {
        resize: vertical;
        line-height: 1.6;
    }

    .form-group small {
        display: block;
        color: #8BA0B9;
        font-size: 13px;
        margin-top: 8px;
    }

    .current-file {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 18px;
        border-radius: 14px;
        background: #F7FAFF;
        border: 1px solid #E5EFFB;
        margin-bottom: 20px;
    }

    .file-icon {
        width: 48px;
        height: 48px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #E5F0FF;
        border-radius: 14px;
        font-size: 23px;
    }

    .file-details strong {
        font-size: 15px;
    }

    .file-details p {
        color: #8298B1;
        font-size: 14px;
        margin: 5px 0 0;
        overflow-wrap: anywhere;
    }

    .upload-group {
        padding: 18px;
        border: 1px dashed #BBD2ED;
        border-radius: 14px;
        background: #FAFCFF;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 30px;
        padding-top: 22px;
        border-top: 1px solid #EAF1F9;
    }

    .back-button,
    .cancel-button,
    .save-button {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        padding: 11px 19px;
        border-radius: 11px;
        text-decoration: none;
        font-size: 15px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        transition: 0.2s;
    }

    .back-button,
    .cancel-button {
        background: #EDF4FC;
        color: #527BA8;
    }

    .back-button:hover,
    .cancel-button:hover {
        background: #DDEBFA;
        color: #31577F;
    }

    .save-button {
        background: #477FBF;
        color: #fff;
    }

    .save-button:hover {
        background: #356DAE;
    }

    .alert-error,
    .alert-success {
        padding: 15px 18px;
        border-radius: 12px;
        margin-bottom: 20px;
        font-size: 14px;
    }

    .alert-error {
        color: #A94442;
        background: #FFF1F0;
        border: 1px solid #F5D0CD;
    }

    .alert-error ul {
        margin: 8px 0 0;
        padding-left: 20px;
    }

    .alert-success {
        color: #28734A;
        background: #EFFAF3;
        border: 1px solid #CDEBD7;
    }

    @media (max-width: 768px) {
        .page-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .edit-card {
            padding: 20px;
        }

        .form-grid {
            grid-template-columns: 1fr;
        }

        .full-width {
            grid-column: auto;
        }

        .form-actions {
            flex-direction: column-reverse;
        }

        .form-actions a,
        .form-actions button {
            width: 100%;
        }
    }
</style>
@endpush
