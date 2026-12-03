@extends('layouts.app')

@section('title', 'Quản lý tài liệu')

@section('content')

    <div class="page-heading">
        <div>
            <h2>Quản lý tài liệu</h2>
            <p>Quản lý, tìm kiếm và tra cứu thông tin tài liệu trong hệ thống.</p>

            <div style="margin-top: 16px;">
                <a href="{{ route('documents.create') }}" class="add-document-btn">
                    + Thêm tài liệu
                </a>
            </div>
        </div>
        <div class="total-count">
            Tổng số: {{ $documents->total() }} tài liệu
        </div>
    </div>

    {{-- Thông báo kết quả --}}
    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert-error">
            {{ session('error') }}
        </div>
    @endif

    <div class="filter-card">
        <form action="{{ route('documents.index') }}" method="GET">

            <div class="filter-grid">

                <div class="filter-item">
                    <label>Từ khóa</label>
                    <input type="text" name="keyword" value="{{ request('keyword') }}"
                        placeholder="Mã, tên hoặc số hiệu tài liệu...">
                </div>

                <div class="filter-item">
                    <label>Loại tài liệu</label>
                    <select name="document_type">
                        <option value="">Tất cả loại tài liệu</option>

                        <option value="nghi_quyet_chi_thi" @selected(request('document_type') == 'nghi_quyet_chi_thi')>
                            Nghị quyết, chỉ thị
                        </option>

                        <option value="quy_dinh_quy_che" @selected(request('document_type') == 'quy_dinh_quy_che')>
                            Quy định, quy chế
                        </option>

                        <option value="quyet_dinh" @selected(request('document_type') == 'quyet_dinh')>
                            Quyết định
                        </option>

                        <option value="bao_cao_ket_luan" @selected(request('document_type') == 'bao_cao_ket_luan')>
                            Báo cáo, kết luận
                        </option>

                        <option value="huong_dan_ke_hoach" @selected(request('document_type') == 'huong_dan_ke_hoach')>
                            Hướng dẫn, kế hoạch
                        </option>

                        <option value="thong_bao_cong_van" @selected(request('document_type') == 'thong_bao_cong_van')>
                            Thông báo, công văn
                        </option>

                        <option value="phat_bieu_bai_viet" @selected(request('document_type') == 'phat_bieu_bai_viet')>
                            Phát biểu, bài viết
                        </option>

                        <option value="other" @selected(request('document_type') == 'other')>
                            Tài liệu khác
                        </option>
                    </select>
                </div>

                <div class="filter-item">
                    <label>Cơ quan ban hành</label>
                    <select name="issuing_authority">
                        <option value="">Tất cả cơ quan</option>

                        <option value="ban_chap_hanh" @selected(request('issuing_authority') == 'ban_chap_hanh')>
                            Ban Chấp hành Trung ương
                        </option>

                        <option value="bo_chinh_tri" @selected(request('issuing_authority') == 'bo_chinh_tri')>
                            Bộ Chính trị
                        </option>

                        <option value="ban_bi_thu" @selected(request('issuing_authority') == 'ban_bi_thu')>
                            Ban Bí thư
                        </option>

                        <option value="van_phong" @selected(request('issuing_authority') == 'van_phong')>
                            Văn phòng Trung ương Đảng
                        </option>

                        <option value="ban_to_chuc" @selected(request('issuing_authority') == 'ban_to_chuc')>
                            Ban Tổ chức Trung ương
                        </option>

                        <option value="ban_tuyen_giao" @selected(request('issuing_authority') == 'ban_tuyen_giao')>
                            Ban Tuyên giáo và Dân vận Trung ương
                        </option>

                        <option value="dia_phuong" @selected(request('issuing_authority') == 'dia_phuong')>
                            Cơ quan Đảng cấp địa phương
                        </option>

                        <option value="quoc_hoi" @selected(request('issuing_authority') == 'quoc_hoi')>
                            Quốc hội
                        </option>

                        <option value="chinh_phu" @selected(request('issuing_authority') == 'chinh_phu')>
                            Chính phủ và Thủ tướng Chính phủ
                        </option>

                        <option value="other" @selected(request('issuing_authority') == 'other')>
                            Các cơ quan, tổ chức khác
                        </option>
                    </select>
                </div>

                <div class="filter-item">
                    <label>Nhiệm kỳ</label>
                    <select name="term_period">
                        <option value="">Tất cả nhiệm kỳ</option>

                        <option value="2020-2025" @selected(request('term_period') == '2020-2025')>
                            2020 – 2025
                        </option>

                        <option value="2025-2030" @selected(request('term_period') == '2025-2030')>
                            2025 – 2030
                        </option>
                    </select>
                </div>

                <div class="filter-item">
                    <label>Nhóm hồ sơ</label>
                    <select name="category_id">
                        <option value="">Tất cả nhóm hồ sơ</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->category_id }}"
                                @selected(request('category_id') == $category->category_id)>
                                {{ $category->category_code }} - {{ $category->category_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

            </div>

            <div class="filter-actions">
                <button type="submit" class="btn-search">🔍 Tìm kiếm</button>
                <a href="{{ route('documents.index') }}" class="btn-reset">Làm mới</a>
            </div>

        </form>
    </div>

    <div class="table-card">

        <div class="table-heading">
            <div>
                <h3>Danh sách tài liệu</h3>
                <p>Thông tin tài liệu được lưu trữ trong hệ thống.</p>
            </div>
        </div>

        <div class="table-responsive">
            <table class="document-list">
                <thead>
                    <tr>
                        <th>Mã tài liệu</th>
                        <th>Tên tài liệu</th>
                        <th>Số hiệu</th>
                        <th>Loại tài liệu</th>
                        <th>Cơ quan ban hành</th>
                        <th>Ngày ban hành</th>
                        <th>Nhiệm kỳ</th>
                        <th>Nhóm hồ sơ</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($documents as $document)
                                <tr>
                                    <td class="document-code">
                                        {{ $document->document_id }}
                                    </td>

                                    <td class="document-name">
                                        {{ $document->document_name }}
                                    </td>

                                    <td>{{ $document->document_number ?: '—' }}</td>

                                    <td>{{ $document->document_type ?: '—' }}</td>

                                    <td>{{ $document->issuing_authority ?: '—' }}</td>

                                    <td>
                                        {{ $document->issue_date
                        ? $document->issue_date->format('d/m/Y')
                        : '—' }}
                                    </td>

                                    <td>
                                        {{ $document->term_period ?: '—' }}
                                    </td>

                                    <td>
                                        @if ($document->category)
                                            <span class="category-badge">
                                                {{ $document->category->category_code }}
                                            </span>
                                            {{ $document->category->category_name }}
                                        @else
                                            —
                                        @endif
                                    </td>

                                    <td>
                                        <div class="document-actions">
                                            <a href="{{ route('documents.show', $document->document_id) }}" class="btn-detail">
                                                Chi tiết
                                            </a>

@if (in_array(auth()->user()->role?->role_name, ['administrator', 'archive_manager']))
    <form action="{{ route('documents.destroy', $document->document_id) }}" method="POST"
        onsubmit="return confirm('Bạn có chắc chắn muốn xóa tài liệu này không? File đính kèm cũng sẽ bị xóa.');">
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
                            <td colspan="9" class="empty-row">
                                Không tìm thấy tài liệu phù hợp.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrapper">
            {{ $documents->onEachSide(2)->links() }}
        </div>

    </div>

@endsection

@push('styles')
    <style>
        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 24px;
        }

        .page-heading h2 {
            color: #31577F;
            font-size: 25px;
            margin: 0 0 8px;
        }

        .page-heading p {
            color: #8193A9;
            font-size: 15px;
            margin: 0;
        }

        .total-count {
            background: #E8F2FF;
            color: #477FBF;
            padding: 12px 18px;
            border-radius: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        .filter-card,
        .table-card {
            background: white;
            border-radius: 20px;
            padding: 24px;
            box-shadow: 0 5px 18px rgba(80, 120, 170, 0.07);
            margin-bottom: 24px;
        }

        .filter-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .filter-item label {
            display: block;
            color: #557596;
            font-size: 15px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        .filter-item input,
        .filter-item select {
            width: 100%;
            height: 44px;
            padding: 0 13px;
            border: 1px solid #DCE7F4;
            border-radius: 10px;
            background: #FBFDFF;
            color: #536B85;
            font-size: 14px;
            outline: none;
        }

        .filter-item input:focus,
        .filter-item select:focus {
            border-color: #83B4EB;
            box-shadow: 0 0 0 3px rgba(131, 180, 235, 0.15);
        }

        .filter-actions {
            display: flex;
            gap: 12px;
            margin-top: 20px;
        }

        .btn-search,
        .btn-reset {
            border: none;
            border-radius: 10px;
            padding: 11px 20px;
            font-size: 14px;
            cursor: pointer;
            text-decoration: none;
        }

        .btn-search {
            background: #6C9FD5;
            color: white;
        }

        .btn-reset {
            background: #EEF3F9;
            color: #557596;
        }

        .table-heading {
            margin-bottom: 20px;
        }

        .table-heading h3 {
            color: #31577F;
            font-size: 20px;
            margin: 0 0 7px;
        }

        .table-heading p {
            color: #8A9DB3;
            font-size: 14px;
            margin: 0;
        }

        .table-responsive {
            overflow-x: auto;
        }

        .document-list {
            width: 100%;
            min-width: 1150px;
            border-collapse: collapse;
        }

        .document-list th {
            background: #F1F6FD;
            color: #557596;
            font-size: 13px;
            padding: 15px 12px;
            text-align: left;
            white-space: nowrap;
        }

        .document-list td {
            color: #536B85;
            font-size: 14px;
            padding: 15px 12px;
            border-bottom: 1px solid #EDF2F8;
            vertical-align: middle;
        }

        .document-list tbody tr:hover {
            background: #F8FBFF;
        }

        .document-code {
            color: #477FBF !important;
            font-weight: 600;
            white-space: nowrap;
        }

        .document-name {
            min-width: 220px;
            font-weight: 500;
        }

        .category-badge {
            display: inline-block;
            background: #E8F2FF;
            color: #477FBF;
            padding: 5px 8px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 600;
            margin-right: 5px;
        }

        .btn-detail {
            display: inline-block;
            padding: 7px 13px;
            border-radius: 8px;
            background: #E8F2FF;
            color: #477FBF;
            text-decoration: none;
            white-space: nowrap;
        }

        .btn-detail:hover {
            background: #D7E9FF;
        }

        /* Nút thao tác tài liệu */
        .document-actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .document-actions form {
            margin: 0;
        }

        .btn-delete {
            display: inline-block;
            padding: 7px 13px;
            border: none;
            border-radius: 8px;
            background: #FEE2E2;
            color: #DC2626;
            font-size: 14px;
            cursor: pointer;
            white-space: nowrap;
        }

        .btn-delete:hover {
            background: #FECACA;
        }

        /* Thông báo */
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

        .empty-row {
            text-align: center;
            padding: 35px !important;
            color: #91A2B5 !important;
        }

        /* Phân trang */
        .pagination-wrapper {
            margin-top: 22px;
            overflow-x: auto;
        }

        .pagination-wrapper nav {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .pagination-wrapper nav>div:first-child {
            color: #8193A9;
            font-size: 13px;
        }

        .pagination-wrapper nav>div:last-child {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }

        .pagination-wrapper nav>div:last-child>div:first-child {
            display: none;
        }

        .pagination-wrapper nav>div:last-child>div:last-child {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 5px;
        }

        .pagination-wrapper a,
        .pagination-wrapper span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 34px;
            height: 34px;
            padding: 0 10px;
            border-radius: 9px;
            font-size: 13px !important;
            line-height: 1 !important;
            text-decoration: none;
            white-space: nowrap;
        }

        .pagination-wrapper a {
            color: #477FBF;
            background: #F1F6FD;
        }

        .pagination-wrapper a:hover {
            background: #DCEBFC;
        }

        .pagination-wrapper span[aria-current="page"] {
            color: white;
            background: #477FBF;
        }

        .pagination-wrapper span[aria-disabled="true"] {
            color: #AAB8C8;
            background: #F5F7FA;
        }

        .pagination-wrapper svg {
            width: 16px !important;
            height: 16px !important;
        }

        .add-document-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 11px 18px;
            background: #477FBF;
            color: #fff;
            border-radius: 10px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: 0.2s;
        }

        .add-document-btn:hover {
            background: #356DAE;
            color: #fff;
        }

        @media (max-width: 800px) {
            .filter-grid {
                grid-template-columns: 1fr;
            }

            .page-heading {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
@endpush