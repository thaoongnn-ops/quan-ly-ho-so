@extends('layouts.app')

@section('title', 'Chi tiết tài liệu')

@section('content')
    <div class="document-detail-page">

        <div class="page-heading">
            <div>
                <h1>Chi tiết tài liệu</h1>
                <p>Thông tin đầy đủ của tài liệu trong hệ thống</p>
            </div>

            <a href="{{ route('documents.index') }}" class="back-button">
                ← Quay lại danh sách
            </a>
        </div>

        <div class="detail-card">

            <div class="detail-header">
                <div>
                    <span class="document-label">MÃ TÀI LIỆU</span>
                    <h2>{{ $document->document_id }}</h2>
                </div>

                <div class="header-actions">
                    <span class="status-badge">
                        {{ $document->status ?? 'Chưa xác định' }}
                    </span>

                    <a href="{{ route('documents.edit', $document->document_id) }}" class="edit-button">
                        ✎ Chỉnh sửa tài liệu
                    </a>
                </div>
            </div>

            <div class="section-title">
                <span>📄</span>
                Thông tin chung
            </div>

            <div class="info-grid">

                <div class="info-item full-width">
                    <label>Tên tài liệu</label>
                    <p>{{ $document->document_name ?: '—' }}</p>
                </div>

                <div class="info-item">
                    <label>Số hiệu văn bản</label>
                    <p>{{ $document->document_number ?: '—' }}</p>
                </div>

                <div class="info-item">
                    <label>Loại tài liệu</label>
                    <p>{{ $document->document_type ?: '—' }}</p>
                </div>

                <div class="info-item">
                    <label>Cơ quan ban hành</label>
                    <p>{{ $document->issuing_authority ?: '—' }}</p>
                </div>

                <div class="info-item">
                    <label>Ngày ban hành</label>
                    <p>
                        {{ $document->issue_date
        ? $document->issue_date->format('d/m/Y')
        : '—' }}
                    </p>
                </div>

                <div class="info-item">
                    <label>Nhiệm kỳ</label>
                    <p>{{ $document->term_period ?: '—' }}</p>
                </div>

                <div class="info-item">
                    <label>Nhóm hồ sơ</label>
                    <p>
                        @if ($document->category)
                            {{ $document->category->category_code }}
                            - {{ $document->category->category_name }}

                            @if ($document->category->parent)
                                <br>
                                <small>
                                    Nhóm cha:
                                    {{ $document->category->parent->category_code }}
                                    - {{ $document->category->parent->category_name }}
                                </small>
                            @endif
                        @else
                            —
                        @endif
                    </p>
                </div>

                <div class="info-item">
                    <label>Người tải lên</label>
                    <p>{{ $document->user->full_name ?? '—' }}</p>
                </div>

                <div class="info-item">
                    <label>Ngày tải lên</label>
                    <p>
                        {{ $document->uploaded_at
        ? $document->uploaded_at->format('d/m/Y H:i')
        : '—' }}
                    </p>
                </div>

            </div>

            <div class="section-title">
                <span>📝</span>
                Nội dung tài liệu
            </div>

            <div class="content-box">
                <label>Nội dung trích yếu</label>
                <p>{{ $document->summary ?: 'Chưa có nội dung trích yếu.' }}</p>
            </div>

            <div class="content-box">
                <label>Ghi chú</label>
                <p>{{ $document->notes ?: 'Không có ghi chú.' }}</p>
            </div>

            <div class="section-title">
                <span>👁️</span>
                Xem trước tài liệu
            </div>

            @if ($fileExists && strtolower(pathinfo($document->file_path, PATHINFO_EXTENSION)) === 'pdf')
                <div class="preview-container">
                    <iframe src="{{ route('documents.preview', $document->document_id) }}" title="Xem trước tài liệu PDF"
                        width="100%" height="750" style="border: none; border-radius: 12px;">
                    </iframe>
                </div>
            @else
                <div class="preview-empty">
                    <div style="font-size: 35px;">📄</div>
                    <strong>Chưa thể xem trước tài liệu này</strong>
                    <p>
                        @if (!$fileExists)
                            File tài liệu chưa có hoặc không tìm thấy.
                        @else
                            Hệ thống hiện chỉ hỗ trợ xem trước định dạng PDF.
                            Vui lòng tải file gốc để xem nội dung.
                        @endif
                    </p>
                </div>
            @endif

            <div class="file-box">
                @if ($fileExists)
                    <div class="file-info">
                        <div class="file-icon">📄</div>
                        <div>
                            <strong>{{ basename($document->file_path) }}</strong>
                            <p>
                                Định dạng:
                                {{ strtoupper(pathinfo($document->file_path, PATHINFO_EXTENSION)) }}
                            </p>
                        </div>
                    </div>

                    <a href="{{ route('documents.download', $document->document_id) }}" class="download-button">
                        ↓ Tải file gốc
                    </a>
                @else
                    <div class="file-info">
                        <div class="file-icon">📁</div>
                        <div>
                            <strong>Chưa có file đính kèm</strong>
                            <p>File gốc chưa được lưu trữ hoặc không tìm thấy.</p>
                        </div>
                    </div>
                @endif
            </div>

            <div class="detail-footer">
                <a href="{{ route('documents.index') }}" class="back-button">
                    ← Quay lại danh sách
                </a>
            </div>

        </div>
    </div>
@endsection

@push('styles')
    <style>
        .document-detail-page {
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

        .detail-card {
            background: #fff;
            border-radius: 22px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(91, 130, 175, 0.08);
        }

        .detail-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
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

        .detail-header h2 {
            font-size: 24px;
            margin: 7px 0 0;
            color: #477FBF;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .status-badge {
            padding: 9px 16px;
            border-radius: 20px;
            background: #EAF4FF;
            color: #477FBF;
            font-size: 14px;
            font-weight: 600;
            white-space: nowrap;
        }

        .section-title {
            font-size: 19px;
            font-weight: 700;
            color: #477FBF;
            margin: 28px 0 18px;
            padding-bottom: 12px;
            border-bottom: 1px solid #EAF1F9;
        }

        .section-title span {
            margin-right: 8px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px 30px;
        }

        .info-item label,
        .content-box label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #8BA0B9;
            margin-bottom: 8px;
        }

        .info-item p,
        .content-box p {
            font-size: 16px;
            color: #3D5876;
            margin: 0;
            line-height: 1.7;
            overflow-wrap: anywhere;
        }

        .info-item small {
            display: inline-block;
            margin-top: 6px;
            color: #8298B1;
            font-size: 13px;
        }

        .full-width {
            grid-column: 1 / -1;
        }

        .content-box {
            background: #F7FAFF;
            border: 1px solid #EAF1F9;
            border-radius: 14px;
            padding: 18px 20px;
            margin-bottom: 14px;
        }

        .file-box {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            padding: 20px;
            border-radius: 16px;
            background: #F7FAFF;
            border: 1px solid #E5EFFB;
        }

        .file-info {
            display: flex;
            align-items: center;
            gap: 15px;
            min-width: 0;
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

        .file-info strong {
            display: block;
            font-size: 15px;
            overflow-wrap: anywhere;
        }

        .file-info p {
            margin: 5px 0 0;
            font-size: 13px;
            color: #8BA0B9;
        }

        .back-button,
        .download-button {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            padding: 11px 18px;
            border-radius: 12px;
            text-decoration: none;
            font-size: 15px;
            font-weight: 600;
            transition: 0.2s;
            white-space: nowrap;
        }

        .back-button {
            background: #EDF4FC;
            color: #527BA8;
        }

        .back-button:hover {
            background: #DDEBFA;
            color: #31577F;
        }

        .download-button {
            background: #477FBF;
            color: #fff;
        }

        .download-button:hover {
            background: #356DAE;
            color: #fff;
        }

        .edit-button {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            padding: 9px 16px;
            border-radius: 12px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            background: #477FBF;
            color: #fff;
            transition: 0.2s;
            white-space: nowrap;
        }

        .edit-button:hover {
            background: #356DAE;
            color: #fff;
        }

        .detail-footer {
            display: flex;
            justify-content: flex-end;
            margin-top: 28px;
            padding-top: 20px;
            border-top: 1px solid #EAF1F9;
        }

        .preview-container {
            width: 100%;
            padding: 12px;
            background: #F0F5FC;
            border: 1px solid #E5EFFB;
            border-radius: 16px;
            overflow: hidden;
        }

        .preview-container iframe {
            display: block;
            background: #fff;
        }

        .preview-empty {
            padding: 35px 20px;
            text-align: center;
            background: #F7FAFF;
            border: 1px dashed #C9DDF5;
            border-radius: 16px;
            color: #527BA8;
        }

        .preview-empty strong {
            display: block;
            margin-top: 12px;
            font-size: 16px;
        }

        .preview-empty p {
            margin: 8px 0 0;
            color: #8298B1;
            font-size: 14px;
        }

        @media (max-width: 768px) {
            .page-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .detail-card {
                padding: 20px;
            }

            .detail-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .header-actions {
                width: 100%;
                flex-wrap: wrap;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }

            .full-width {
                grid-column: auto;
            }

            .file-box {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
@endpush