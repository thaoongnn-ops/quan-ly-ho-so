@extends('layouts.app')

@section('content')
    <style>
        .activity-page {
            padding: 24px;
        }

        .activity-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
        }

        .activity-header h2 {
            margin: 0;
            font-size: 24px;
            color: #1f2937;
        }

        .activity-header p {
            margin: 6px 0 0;
            color: #6b7280;
            font-size: 14px;
        }

        .filter-card,
        .table-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .filter-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
        }

        .filter-group label {
            display: block;
            margin-bottom: 7px;
            font-size: 13px;
            font-weight: 600;
            color: #374151;
        }

        .filter-group input,
        .filter-group select {
            width: 100%;
            height: 40px;
            padding: 8px 10px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            background: #fff;
            font-size: 13px;
        }

        .filter-actions {
            display: flex;
            gap: 10px;
            margin-top: 18px;
        }

        .btn-filter,
        .btn-reset {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 38px;
            padding: 0 18px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            cursor: pointer;
        }

        .btn-filter {
            background: #2563eb !important;
            color: #ffffff !important;
            border: 1px solid #2563eb !important;
            font-weight: 600;
        }

        .btn-filter:hover {
            background: #1d4ed8 !important;
            border-color: #1d4ed8 !important;
            color: #ffffff !important;
        }

        .btn-reset {
            background: #f3f4f6;
            color: #374151;
            border: 1px solid #d1d5db;
        }

        .btn-reset:hover {
            background: #e5e7eb;
        }

        .table-card {
            padding: 0;
            overflow: hidden;
        }

        .table-heading {
            padding: 18px 20px;
            border-bottom: 1px solid #e5e7eb;
            font-weight: 600;
            color: #1f2937;
        }

        .activity-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        .activity-table th {
            background: #f9fafb;
            color: #4b5563;
            font-weight: 600;
            text-align: left;
            white-space: nowrap;
        }

        .activity-table th,
        .activity-table td {
            padding: 13px 15px;
            border-bottom: 1px solid #e5e7eb;
            vertical-align: middle;
        }

        .activity-table tbody tr:hover {
            background: #f9fafb;
        }

        .object-name {
            max-width: 260px;
            color: #1f2937;
            font-weight: 500;
            line-height: 1.5;
        }

        .object-id {
            display: block;
            margin-top: 4px;
            color: #9ca3af;
            font-size: 11px;
        }

        .action-badge,
        .type-badge {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .action-create {
            background: #dcfce7;
            color: #166534;
        }

        .action-update {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .action-delete {
            background: #fee2e2;
            color: #dc2626;
        }

        .type-badge {
            background: #f3f4f6;
            color: #4b5563;
        }

        .btn-detail {
            border: 1px solid #d1d5db;
            background: #fff;
            color: #374151;
            padding: 6px 10px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 12px;
        }

        .btn-detail:hover {
            background: #f3f4f6;
        }

        .empty-state {
            padding: 45px 20px;
            text-align: center;
            color: #9ca3af;
        }

        .pagination-wrapper {
            padding: 15px 20px;
        }

        .detail-modal {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 9999;
            background: rgba(0, 0, 0, 0.45);
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .detail-modal.show {
            display: flex;
        }

        .modal-content {
            width: 100%;
            max-width: 850px;
            max-height: 85vh;
            overflow-y: auto;
            background: #fff;
            border-radius: 10px;
            padding: 24px;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .modal-header h3 {
            margin: 0;
            font-size: 19px;
        }

        .modal-close {
            border: none;
            background: none;
            font-size: 25px;
            cursor: pointer;
            color: #6b7280;
        }

        .detail-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .detail-info div {
            padding: 10px;
            background: #f9fafb;
            border-radius: 6px;
        }

        .detail-info strong {
            display: block;
            margin-bottom: 5px;
            color: #6b7280;
        }

        .compare-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .compare-box {
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            overflow: hidden;
        }

        .compare-title {
            padding: 12px;
            font-weight: 600;
            background: #f9fafb;
            border-bottom: 1px solid #e5e7eb;
            font-size: 13px;
        }

        .compare-content {
            padding: 12px;
            font-size: 12px;
            line-height: 1.7;
            overflow-wrap: anywhere;
            white-space: pre-wrap;
        }

        @media (max-width: 900px) {
            .filter-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .table-card {
                overflow-x: auto;
            }
        }

        @media (max-width: 600px) {

            .filter-grid,
            .detail-info,
            .compare-grid {
                grid-template-columns: 1fr;
            }

            .activity-page {
                padding: 12px;
            }
        }
    </style>

    <div class="activity-page">

        <div class="activity-header">
            <div>
                <h2>Lịch sử cập nhật</h2>
                <p>Theo dõi các thao tác thêm mới, chỉnh sửa và xóa hồ sơ, tài liệu.</p>
            </div>
        </div>

        {{-- Bộ lọc --}}
        <div class="filter-card">
            <form action="{{ route('activity-logs.index') }}" method="GET">

                <div class="filter-grid">

                    <div class="filter-group">
                        <label>Tìm kiếm</label>
                        <input type="text" name="keyword" value="{{ request('keyword') }}"
                            placeholder="Tên hoặc mã hồ sơ, tài liệu...">
                    </div>

                    <div class="filter-group">
                        <label>Người thực hiện</label>
                        <select name="user_id">
                            <option value="">Tất cả người dùng</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->user_id }}" {{ request('user_id') == $user->user_id ? 'selected' : '' }}>
                                    {{ $user->full_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="filter-group">
                        <label>Thao tác</label>
                        <select name="action">
                            <option value="">Tất cả thao tác</option>
                            <option value="create" {{ request('action') == 'create' ? 'selected' : '' }}>
                                Thêm mới
                            </option>
                            <option value="update" {{ request('action') == 'update' ? 'selected' : '' }}>
                                Cập nhật
                            </option>
                            <option value="delete" {{ request('action') == 'delete' ? 'selected' : '' }}>
                                Xóa
                            </option>
                        </select>
                    </div>

                    <div class="filter-group">
                        <label>Loại đối tượng</label>
                        <select name="object_type">
                            <option value="">Tất cả đối tượng</option>
                            <option value="record" {{ request('object_type') == 'record' ? 'selected' : '' }}>
                                Hồ sơ
                            </option>
                            <option value="document" {{ request('object_type') == 'document' ? 'selected' : '' }}>
                                Tài liệu
                            </option>
                        </select>
                    </div>

                    <div class="filter-group">
                        <label>Từ ngày</label>
                        <input type="date" name="from_date" value="{{ request('from_date') }}">
                    </div>

                    <div class="filter-group">
                        <label>Đến ngày</label>
                        <input type="date" name="to_date" value="{{ request('to_date') }}">
                    </div>

                </div>

                <div class="filter-actions">
                    <button type="submit" class="btn-filter">
                        🔍 Tìm kiếm
                    </button>

                    <a href="{{ route('activity-logs.index') }}" class="btn-reset">
                        Làm mới
                    </a>
                </div>

            </form>
        </div>

        {{-- Bảng lịch sử --}}
        <div class="table-card">

            <div class="table-heading">
                Danh sách lịch sử cập nhật
                <span style="color:#9ca3af;font-weight:400;font-size:12px;">
                    ({{ $activityLogs->total() }} bản ghi)
                </span>
            </div>

            @if ($activityLogs->count() > 0)

                <table class="activity-table">
                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Đối tượng</th>
                            <th>Loại</th>
                            <th>Thao tác</th>
                            <th>Người thực hiện</th>
                            <th>Thời gian</th>
                            <th>Chi tiết</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($activityLogs as $index => $log)
                                    <tr>
                                        <td>
                                            {{ $activityLogs->firstItem() + $index }}
                                        </td>

                                        <td>
                                            <div class="object-name">
                                                {{ $log->object_name ?? 'Không có tên' }}
                                            </div>
                                            <span class="object-id">
                                                {{ $log->object_id ?? '—' }}
                                            </span>
                                        </td>

                                        <td>
                                            <span class="type-badge">
                                                {{ $log->object_type === 'record' ? 'Hồ sơ' : 'Tài liệu' }}
                                            </span>
                                        </td>

                                        <td>
                                            @if ($log->action === 'create')
                                                <span class="action-badge action-create">Thêm mới</span>
                                            @elseif ($log->action === 'update')
                                                <span class="action-badge action-update">Cập nhật</span>
                                            @elseif ($log->action === 'delete')
                                                <span class="action-badge action-delete">Xóa</span>
                                            @else
                                                <span class="action-badge">{{ $log->action }}</span>
                                            @endif
                                        </td>

                                        <td>
                                            {{ $log->user->full_name ?? 'Người dùng không tồn tại' }}
                                        </td>

                                        <td style="white-space:nowrap;">
                                            {{ $log->created_at?->format('d/m/Y H:i:s') }}
                                        </td>

                                        <td>
                                            <button type="button" class="btn-detail" onclick="showActivityDetail(
                                                            {{ \Illuminate\Support\Js::from([
                                'name' => $log->object_name,
                                'id' => $log->object_id,
                                'type' => $log->object_type,
                                'action' => $log->action,
                                'user' => $log->user->full_name ?? 'Không xác định',
                                'time' => $log->created_at?->format('d/m/Y H:i:s'),
                                'old' => $log->old_values,
                                'new' => $log->new_values,
                            ]) }}
                                                        )">
                                                Xem chi tiết
                                            </button>
                                        </td>
                                    </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="pagination-wrapper">
                    {{ $activityLogs->links() }}
                </div>

            @else

                <div class="empty-state">
                    <p>Chưa có lịch sử cập nhật phù hợp.</p>
                </div>

            @endif

        </div>
    </div>

    {{-- Modal chi tiết --}}
    <div class="detail-modal" id="activityDetailModal">
        <div class="modal-content">

            <div class="modal-header">
                <h3>Chi tiết lịch sử cập nhật</h3>
                <button type="button" class="modal-close" onclick="closeActivityDetail()">
                    &times;
                </button>
            </div>

            <div class="detail-info">
                <div>
                    <strong>Đối tượng</strong>
                    <span id="detailName"></span>
                </div>

                <div>
                    <strong>Mã đối tượng</strong>
                    <span id="detailId"></span>
                </div>

                <div>
                    <strong>Loại đối tượng</strong>
                    <span id="detailType"></span>
                </div>

                <div>
                    <strong>Thao tác</strong>
                    <span id="detailAction"></span>
                </div>

                <div>
                    <strong>Người thực hiện</strong>
                    <span id="detailUser"></span>
                </div>

                <div>
                    <strong>Thời gian</strong>
                    <span id="detailTime"></span>
                </div>
            </div>

            <div class="compare-grid">

                <div class="compare-box">
                    <div class="compare-title">
                        Dữ liệu trước khi thay đổi
                    </div>
                    <div class="compare-content" id="detailOld"></div>
                </div>

                <div class="compare-box">
                    <div class="compare-title">
                        Dữ liệu sau khi thay đổi
                    </div>
                    <div class="compare-content" id="detailNew"></div>
                </div>

            </div>

        </div>
    </div>

    <script>
        function showActivityDetail(data) {
            document.getElementById('detailName').textContent = data.name || '—';
            document.getElementById('detailId').textContent = data.id || '—';

            document.getElementById('detailType').textContent =
                data.type === 'record' ? 'Hồ sơ' : 'Tài liệu';

            const actionLabels = {
                create: 'Thêm mới',
                update: 'Cập nhật',
                delete: 'Xóa'
            };

            document.getElementById('detailAction').textContent =
                actionLabels[data.action] || data.action || '—';

            document.getElementById('detailUser').textContent = data.user || '—';
            document.getElementById('detailTime').textContent = data.time || '—';

            document.getElementById('detailOld').textContent =
                formatActivityValues(data.old);

            document.getElementById('detailNew').textContent =
                formatActivityValues(data.new);

            document.getElementById('activityDetailModal').classList.add('show');
        }

        function formatActivityValues(values) {
            if (!values || Object.keys(values).length === 0) {
                return 'Không có dữ liệu';
            }

            const labels = {
                record_id: 'Mã định danh hồ sơ',
                record_code: 'Mã hồ sơ',
                record_name: 'Tên hồ sơ',
                record_type: 'Loại hồ sơ',
                document_id: 'Mã tài liệu',
                document_name: 'Tên tài liệu',
                document_number: 'Số hiệu',
                document_type: 'Loại tài liệu',
                issuing_authority: 'Cơ quan ban hành',
                issue_date: 'Ngày ban hành',
                term_period: 'Nhiệm kỳ',
                category_id: 'Danh mục hồ sơ',
                start_date: 'Ngày bắt đầu',
                end_date: 'Ngày kết thúc',
                retention_period: 'Thời hạn bảo quản',
                description: 'Mô tả',
                summary: 'Trích yếu',
                notes: 'Ghi chú',
                file_type: 'Định dạng file',
                status: 'Trạng thái',
                user_id: 'Người tạo'
            };

            return Object.entries(values)
                .map(([key, value]) => {
                    const label = labels[key] || key;

                    let displayValue = value;

                    if (value === null || value === '') {
                        displayValue = '—';
                    } else if (typeof value === 'object') {
                        displayValue = JSON.stringify(value);
                    }

                    return label + ': ' + displayValue;
                })
                .join('\n');
        }

        function closeActivityDetail() {
            document.getElementById('activityDetailModal').classList.remove('show');
        }

        document.getElementById('activityDetailModal').addEventListener('click', function (event) {
            if (event.target === this) {
                closeActivityDetail();
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeActivityDetail();
            }
        });
    </script>
@endsection