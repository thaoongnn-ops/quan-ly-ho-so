@extends('layouts.app')

@section('title', 'Quản lý hồ sơ')

@section('content')
    <div class="records-page">

        <div class="page-heading">
            <div>
                <h1>Quản lý hồ sơ</h1>
                <p>Quản lý và theo dõi các hồ sơ lưu trữ trong hệ thống.</p>
            </div>

            <a href="{{ route('records.create') }}" class="btn-create">
                <span>＋</span> Tạo hồ sơ mới
            </a>
        </div>

        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert-error">
                {{ session('error') }}
            </div>
        @endif

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">📁</div>
                <div>
                    <p>Tổng số hồ sơ</p>
                    <h2>{{ $records->total() }}</h2>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">📄</div>
                <div>
                    <p>Tổng số tài liệu trong hồ sơ</p>
                    <h2>{{ \App\Models\Document::whereNotNull('record_id')->count() }}</h2>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">✓</div>
                <div>
                    <p>Hồ sơ đang hoạt động</p>
                    <h2>{{ \App\Models\Record::where('status', 'active')->count() }}</h2>
                </div>
            </div>
        </div>

        <div class="filter-card">
            <form action="{{ route('records.index') }}" method="GET">
                <div class="filter-grid">

                    <div class="filter-group">
                        <label>Từ khóa</label>
                        <input type="text" name="keyword" value="{{ request('keyword') }}"
                            placeholder="Nhập mã hoặc tên hồ sơ...">
                    </div>

                    <div class="filter-group">
                        <label>Trạng thái</label>
                        <select name="status">
                            <option value="">Tất cả trạng thái</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>
                                Đang hoạt động
                            </option>
                            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>
                                Ngừng hoạt động
                            </option>
                        </select>
                    </div>

                </div>

                <div class="filter-actions">
                    <button type="submit" class="btn-search">🔍 Tìm kiếm</button>
                    <a href="{{ route('records.index') }}" class="btn-reset">Làm mới</a>
                </div>
            </form>
        </div>

        <div class="table-card">
            <div class="table-heading">
                <div>
                    <h3>Danh sách hồ sơ</h3>
                    <p>Danh sách hồ sơ được quản lý trong hệ thống.</p>
                </div>
                <span class="total-badge">{{ $records->total() }} hồ sơ</span>
            </div>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Mã hồ sơ</th>
                            <th>Tên hồ sơ</th>
                            <th>Nhóm</th>
                            <th>Nhiệm kỳ</th>
                            <th>Thời gian</th>
                            <th>Số tài liệu</th>
                            <th>Người tạo</th>
                            <th>Trạng thái</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($records as $index => $record)
                            @php
                                $category = $record->category;

                                // Lấy mã nhóm A-F từ danh mục cha cao nhất
                                $groupCode = $category?->category_code;

                                while ($category?->parent) {
                                    $category = $category->parent;
                                    $groupCode = $category->category_code;
                                }
                            @endphp

                            <tr>
                                <td>{{ $records->firstItem() + $index }}</td>

                                <td>
                                    <span class="record-code">
                                        {{ $record->record_code }}
                                    </span>
                                </td>

                                <td class="record-name">
                                    {{ $record->record_name }}
                                </td>

                                <td>
                                    @if($groupCode)
                                        <span class="group-badge">
                                            {{ $groupCode }}
                                        </span>
                                    @else
                                        —
                                    @endif
                                </td>

                                <td>
                                    {{ $record->term_period ?: '—' }}
                                </td>

                                <td>
                                    @if($record->start_date || $record->end_date)
                                        {{ $record->start_date?->format('d/m/Y') ?? '...' }}
                                        -
                                        {{ $record->end_date?->format('d/m/Y') ?? '...' }}
                                    @else
                                        —
                                    @endif
                                </td>

                                <td>
                                    <span class="document-count">
                                        {{ $record->documents_count }}
                                    </span>
                                </td>

                                <td>{{ $record->user->full_name ?? '—' }}</td>

                                <td>
                                    @if($record->status === 'active')
                                        <span class="status-active">Đang hoạt động</span>
                                    @else
                                        <span class="status-inactive">Ngừng hoạt động</span>
                                    @endif
                                </td>

                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('records.show', $record->record_id) }}" class="btn-detail">
                                            Chi tiết
                                        </a>

@if (in_array(auth()->user()->role?->role_name, ['administrator', 'archive_manager']))
    <form action="{{ route('records.destroy', $record->record_id) }}" method="POST"
        onsubmit="return confirm('Bạn có chắc chắn muốn xóa hồ sơ này? Chỉ hồ sơ chưa có tài liệu mới được phép xóa.');">
        @csrf
        @method('DELETE')

        <button type="submit" class="btn-delete">
            Xóa
        </button>
    </form>
@endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="empty-state">
                                    <div>📂</div>
                                    <strong>Chưa có hồ sơ nào</strong>
                                    <p>Hãy tạo hồ sơ mới để bắt đầu quản lý tài liệu.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($records->hasPages())
                <div class="pagination">
                    {{ $records->links() }}
                </div>
            @endif
        </div>

    </div>
@endsection

@push('styles')
    <style>
        .records-page {
            color: #31577F;
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .page-heading h1 {
            font-size: 25px;
            font-weight: 700;
            margin: 0 0 7px;
        }

        .page-heading p,
        .table-heading p {
            color: #8195AC;
            margin: 0;
            font-size: 15px;
        }

        .btn-create {
            background: #477FBF;
            color: white;
            text-decoration: none;
            padding: 12px 18px;
            border-radius: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        .btn-create:hover {
            background: #356BA9;
            color: white;
        }

        .alert-success,
        .alert-error {
            padding: 13px 16px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 14px;
            font-weight: 600;
        }

        .alert-success {
            color: #16804A;
            background: #E6F5EC;
        }

        .alert-error {
            color: #DC2626;
            background: #FEF2F2;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 22px;
        }

        .stat-card {
            display: flex;
            align-items: center;
            gap: 16px;
            background: white;
            padding: 22px;
            border-radius: 18px;
            box-shadow: 0 4px 15px rgba(70, 110, 160, .07);
        }

        .stat-icon {
            width: 52px;
            height: 52px;
            border-radius: 15px;
            background: #E8F2FF;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .stat-card p {
            margin: 0 0 6px;
            color: #8296AD;
            font-size: 14px;
        }

        .stat-card h2 {
            margin: 0;
            font-size: 25px;
            font-weight: 700;
        }

        .filter-card,
        .table-card {
            background: white;
            border-radius: 18px;
            padding: 22px;
            box-shadow: 0 4px 15px rgba(70, 110, 160, .07);
            margin-bottom: 22px;
        }

        .filter-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 16px;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .filter-group label {
            font-size: 15px;
            font-weight: 600;
        }

        .filter-group input,
        .filter-group select {
            width: 100%;
            height: 43px;
            padding: 0 12px;
            border: 1px solid #DCE7F3;
            border-radius: 10px;
            outline: none;
            color: #31577F;
            background: #FCFDFF;
            font-size: 14px;
        }

        .filter-group input:focus,
        .filter-group select:focus {
            border-color: #77A8DF;
        }

        .filter-actions {
            display: flex;
            gap: 10px;
            margin-top: 18px;
        }

        .btn-search,
        .btn-reset {
            border: none;
            border-radius: 10px;
            padding: 10px 18px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-search {
            background: #477FBF;
            color: white;
        }

        .btn-reset {
            background: #EEF3F9;
            color: #587493;
        }

        .table-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .table-heading h3 {
            font-size: 19px;
            font-weight: 700;
            margin: 0 0 6px;
        }

        .total-badge {
            background: #E8F2FF;
            color: #477FBF;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }

        .table-responsive {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1150px;
        }

        thead {
            background: #F1F6FD;
        }

        th {
            color: #54789E;
            font-size: 13px;
            font-weight: 700;
            padding: 14px 12px;
            text-align: left;
            white-space: nowrap;
        }

        td {
            padding: 15px 12px;
            border-bottom: 1px solid #EDF2F8;
            font-size: 14px;
            vertical-align: middle;
        }

        .record-code {
            color: #477FBF;
            font-weight: 700;
            white-space: nowrap;
        }

        .record-name {
            min-width: 200px;
            font-weight: 600;
        }

        .group-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 8px;
            background: #E8F2FF;
            color: #477FBF;
            font-size: 13px;
            font-weight: 700;
            white-space: nowrap;
        }

        .document-count {
            display: inline-flex;
            min-width: 30px;
            justify-content: center;
            background: #E8F2FF;
            color: #477FBF;
            padding: 5px 9px;
            border-radius: 8px;
            font-weight: 700;
        }

        .status-active,
        .status-inactive {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            white-space: nowrap;
        }

        .status-active {
            background: #E6F5EC;
            color: #36865A;
        }

        .status-inactive {
            background: #F1F2F4;
            color: #77818D;
        }

        .btn-detail {
            display: inline-block;
            color: #477FBF;
            background: #E8F2FF;
            padding: 7px 11px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
        }

        .action-buttons {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .action-buttons form {
            margin: 0;
        }

        .btn-delete {
            display: inline-block;
            color: #DC2626;
            background: #FEF2F2;
            border: none;
            padding: 7px 11px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            white-space: nowrap;
        }

        .btn-delete:hover {
            background: #FEE2E2;
        }

        .empty-state {
            text-align: center;
            padding: 55px 15px;
            color: #8195AC;
        }

        .empty-state div {
            font-size: 35px;
            margin-bottom: 10px;
        }

        .empty-state strong {
            display: block;
            color: #54789E;
            font-size: 17px;
        }

        .empty-state p {
            margin: 7px 0 0;
        }

        .pagination {
            margin-top: 20px;
        }

        @media (max-width: 900px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }

            .filter-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
            .page-heading {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
@endpush