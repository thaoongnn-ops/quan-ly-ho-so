@extends('layouts.app')

@section('title', 'Chi tiết hồ sơ')

@section('content')
    <div class="record-detail-page">

        <div class="page-heading">
            <div>
                <h1>Chi tiết hồ sơ</h1>
                <p>Xem thông tin và danh sách tài liệu thuộc hồ sơ.</p>
            </div>

            <a href="{{ route('records.index') }}" class="back-btn">
                ← Quay lại
            </a>
        </div>

        {{-- THÔNG TIN HỒ SƠ --}}
        <div class="detail-card">
            <div class="card-heading">
                <h2>Thông tin chung</h2>

                <div class="header-actions">
                    <span class="{{ $record->status === 'active' ? 'status-active' : 'status-inactive' }}">
                        {{ $record->status === 'active' ? 'Đang hoạt động' : 'Ngừng hoạt động' }}
                    </span>

                    <a href="{{ route('records.edit', $record->record_id) }}" class="btn-edit">
                        ✎ Chỉnh sửa hồ sơ
                    </a>
                </div>
            </div>

            <div class="info-grid">
                <div class="info-item">
                    <label>Mã hồ sơ</label>
                    <strong>{{ $record->record_code }}</strong>
                </div>

                <div class="info-item">
                    <label>Mã cấu trúc</label>
                    <strong>
                        {{ $record->category->category_code ?? '—' }}
                        @if($record->category)
                            - {{ $record->category->category_name }}
                        @endif
                    </strong>
                </div>

                <div class="info-item full-width">
                    <label>Tiêu đề hồ sơ</label>
                    <strong>{{ $record->record_name }}</strong>
                </div>

                <div class="info-item">
                    <label>Thời gian bắt đầu</label>
                    <strong>{{ $record->start_date?->format('d/m/Y') ?? '—' }}</strong>
                </div>

                <div class="info-item">
                    <label>Thời gian kết thúc</label>
                    <strong>{{ $record->end_date?->format('d/m/Y') ?? '—' }}</strong>
                </div>

                <div class="info-item">
                    <label>Nhiệm kỳ</label>
                    <strong>{{ $record->term_period ?? '—' }}</strong>
                </div>

                <div class="info-item">
                    <label>Thời hạn lưu trữ</label>
                    <strong>{{ $record->retention_period ?? '—' }}</strong>
                </div>

                <div class="info-item">
                    <label>Người tạo</label>
                    <strong>{{ $record->user->full_name ?? '—' }}</strong>
                </div>

                <div class="info-item">
                    <label>Ngày tạo</label>
                    <strong>{{ $record->created_at?->format('d/m/Y H:i') ?? '—' }}</strong>
                </div>

                <div class="info-item full-width">
                    <label>Mô tả hồ sơ</label>
                    <p>{{ $record->description ?: 'Chưa có mô tả.' }}</p>
                </div>

                <div class="info-item full-width">
                    <label>Ghi chú</label>
                    <p>{{ $record->notes ?: 'Không có ghi chú.' }}</p>
                </div>
            </div>
        </div>

        {{-- DANH SÁCH TÀI LIỆU --}}
        <div class="detail-card">
            <div class="card-heading">
                <div>
                    <h2>Tài liệu thuộc hồ sơ</h2>
                    <p>Danh sách các tài liệu đã được liên kết với hồ sơ này.</p>
                </div>

                <span class="total-badge">
                    {{ $record->documents->count() }} tài liệu
                </span>
            </div>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Mã tài liệu</th>
                            <th>Tên tài liệu</th>
                            <th>Số văn bản</th>
                            <th>Loại tài liệu</th>
                            <th>Mã cấu trúc</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($record->documents as $index => $document)
                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td>{{ $document->document_id }}</td>

                                <td class="document-name">
                                    {{ $document->document_name }}
                                </td>

                                <td>{{ $document->document_number ?? '—' }}</td>

                                <td>{{ $document->document_type ?? '—' }}</td>

                                <td>
                                    {{ $document->category->category_code ?? '—' }}
                                </td>

                                <td>
                                    <a href="{{ route('documents.show', $document->document_id) }}" class="btn-detail">
                                        Xem tài liệu
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="empty-state">
                                    Hồ sơ hiện chưa có tài liệu nào.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
@endsection

@push('styles')
    <style>
        .record-detail-page {
            color: #31577f;
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 24px;
        }

        .page-heading h1 {
            font-size: 25px;
            margin: 0 0 7px;
        }

        .page-heading p,
        .card-heading p {
            color: #8195ac;
            margin: 0;
        }

        .back-btn {
            text-decoration: none;
            color: #477fbf;
            background: #e8f2ff;
            padding: 11px 17px;
            border-radius: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        .detail-card {
            background: white;
            padding: 25px;
            border-radius: 18px;
            margin-bottom: 22px;
            box-shadow: 0 4px 15px rgba(70, 110, 160, .07);
        }

        .card-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 22px;
        }

        .card-heading h2 {
            font-size: 19px;
            margin: 0 0 6px;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
        }

        .info-item {
            display: flex;
            flex-direction: column;
            gap: 8px;
            min-width: 0;
        }

        .info-item.full-width {
            grid-column: 1 / -1;
        }

        .info-item label {
            color: #8195ac;
            font-size: 14px;
        }

        .info-item strong {
            font-size: 15px;
            overflow-wrap: anywhere;
        }

        .info-item p {
            margin: 0;
            line-height: 1.6;
            white-space: pre-line;
        }

        .status-active,
        .status-inactive,
        .total-badge {
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
        }

        .status-active {
            background: #e6f5ec;
            color: #36865a;
        }

        .status-inactive {
            background: #f1f2f4;
            color: #77818d;
        }

        .total-badge {
            background: #e8f2ff;
            color: #477fbf;
        }

        .btn-edit {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            text-decoration: none;
            color: white;
            background: #477fbf;
            padding: 9px 15px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            white-space: nowrap;
            transition: 0.2s;
        }

        .btn-edit:hover {
            background: #356dae;
            color: white;
        }

        .table-responsive {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        thead {
            background: #f1f6fd;
        }

        th {
            padding: 14px 12px;
            color: #54789e;
            font-size: 13px;
            text-align: left;
            white-space: nowrap;
        }

        td {
            padding: 14px 12px;
            border-bottom: 1px solid #edf2f8;
            font-size: 14px;
        }

        .document-name {
            min-width: 200px;
            font-weight: 600;
        }

        .btn-detail {
            display: inline-block;
            color: #477fbf;
            background: #e8f2ff;
            padding: 7px 11px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
        }

        .empty-state {
            text-align: center;
            padding: 35px;
            color: #8195ac;
        }

        @media (max-width: 700px) {
            .info-grid {
                grid-template-columns: 1fr;
            }

            .info-item.full-width {
                grid-column: auto;
            }

            .page-heading,
            .card-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .header-actions {
                width: 100%;
                flex-wrap: wrap;
            }
        }
    </style>
@endpush