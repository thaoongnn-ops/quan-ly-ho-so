@extends('layouts.app')

@section('title', 'Trang chủ')

@section('content')

    <div class="welcome">
        <div>
            <h2>Xin chào, {{ auth()->user()->full_name }}! 👋</h2>
            <p>Chào mừng bạn đến với hệ thống quản lý hồ sơ và tài liệu.</p>
        </div>
        <div class="welcome-icon">📚</div>
    </div>

    <h3 class="section-title">Tổng quan hệ thống</h3>

    <div class="dashboard-cards">

        <div class="dashboard-card">
            <div class="card-icon blue">📄</div>
            <div class="card-info">
                <p>Tổng tài liệu</p>
                <h2>{{ number_format($totalDocuments) }}</h2>
            </div>
        </div>

        <div class="dashboard-card">
            <div class="card-icon purple">🗂️</div>
            <div class="card-info">
                <p>Danh mục hồ sơ</p>
                <h2>{{ number_format($totalCategories) }}</h2>
            </div>
        </div>

        <div class="dashboard-card">
            <div class="card-icon pink">📊</div>
            <div class="card-info">
                <p>Kết quả phân loại</p>
                <h2>{{ number_format($totalResults) }}</h2>
            </div>
        </div>

        <div class="dashboard-card">
            <div class="card-icon orange">👥</div>
            <div class="card-info">
                <p>Tài khoản người dùng</p>
                <h2>{{ number_format($totalUsers) }}</h2>
            </div>
        </div>

    </div>

    <div class="dashboard-section">

        <div class="section-heading">
            <div>
                <h3>Tài liệu được tải lên gần đây</h3>
                <p>Thông tin 5 tài liệu mới nhất trong hệ thống</p>
            </div>

            <a href="{{ route('documents.index') }}" class="view-all">
                Xem tất cả →
            </a>
        </div>

        <div class="table-wrapper">
            <table class="document-table">
                <thead>
                    <tr>
                        <th>Mã tài liệu</th>
                        <th>Tên tài liệu</th>
                        <th>Số hiệu</th>
                        <th>Loại tài liệu</th>
                        <th>Cơ quan ban hành</th>
                        <th>Ngày ban hành</th>
                        <th>Nhóm hồ sơ</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($recentDocuments as $document)
                                <tr>
                                    <td class="document-code">
                                        {{ $document->document_id }}
                                    </td>

                                    <td class="document-name">
                                        {{ $document->document_name }}
                                    </td>

                                    <td>
                                        {{ $document->document_number ?: '—' }}
                                    </td>

                                    <td>
                                        {{ $document->document_type ?: '—' }}
                                    </td>

                                    <td>
                                        {{ $document->issuing_authority ?: '—' }}
                                    </td>

                                    <td>
                                        {{ $document->issue_date
                        ? \Carbon\Carbon::parse($document->issue_date)->format('d/m/Y')
                        : '—' }}
                                    </td>

                                    <td>
                                        @if ($document->category_code)
                                            <span class="file-type">
                                                {{ $document->category_code }}
                                            </span>
                                            {{ $document->category_name }}
                                        @else
                                            Chưa phân loại
                                        @endif
                                    </td>

                                    <td>
                                        <a href="{{ route('documents.show', $document->document_id) }}" class="view-detail">
                                            Chi tiết
                                        </a>
                                    </td>
                                </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty-message">
                                Chưa có tài liệu nào trong hệ thống.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

@endsection

@push('styles')
    <style>
        .welcome {
            background: linear-gradient(120deg, #E5F0FF, #F1F6FF);
            border-radius: 22px;
            padding: 28px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 30px;
        }

        .welcome h2 {
            color: #31577F;
            font-size: 25px;
            margin: 0 0 10px;
        }

        .welcome p {
            color: #6D86A3;
            font-size: 16px;
            margin: 0;
        }

        .welcome-icon {
            font-size: 48px;
        }

        .section-title {
            color: #31577F;
            font-size: 21px;
            margin: 0 0 18px;
        }

        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .dashboard-card {
            background: white;
            border-radius: 20px;
            padding: 22px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: 0 5px 18px rgba(80, 120, 170, 0.07);
            min-width: 0;
        }

        .card-icon {
            width: 54px;
            height: 54px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            flex-shrink: 0;
        }

        .card-icon.blue {
            background: #E5F1FF;
        }

        .card-icon.purple {
            background: #F0EAFE;
        }

        .card-icon.pink {
            background: #FFEAF1;
        }

        .card-icon.orange {
            background: #FFF1E3;
        }

        .card-info p {
            color: #8193A9;
            font-size: 14px;
            margin: 0 0 7px;
        }

        .card-info h2 {
            color: #31577F;
            font-size: 27px;
            margin: 0;
        }

        .dashboard-section {
            background: white;
            padding: 25px;
            border-radius: 22px;
            box-shadow: 0 5px 18px rgba(80, 120, 170, 0.07);
        }

        .section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 20px;
        }

        .section-heading h3 {
            color: #31577F;
            font-size: 20px;
            margin: 0 0 7px;
        }

        .section-heading p {
            color: #8A9DB3;
            font-size: 14px;
            margin: 0;
        }

        .view-all,
        .view-detail {
            color: #477FBF;
            text-decoration: none;
            font-weight: 600;
            white-space: nowrap;
        }

        .view-detail {
            display: inline-block;
            background: #E8F2FF;
            padding: 7px 12px;
            border-radius: 8px;
            font-size: 13px;
        }

        .view-all:hover,
        .view-detail:hover {
            color: #31577F;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .document-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1200px;
        }

        .document-table th {
            background: #F1F6FD;
            color: #557596;
            font-size: 13px;
            font-weight: 600;
            padding: 15px 13px;
            text-align: left;
            white-space: nowrap;
        }

        .document-table td {
            color: #536B85;
            font-size: 14px;
            padding: 16px 13px;
            border-bottom: 1px solid #EDF2F8;
            vertical-align: middle;
        }

        .document-table tbody tr:hover {
            background: #F8FBFF;
        }

        .document-code {
            color: #477FBF !important;
            font-weight: 600;
            white-space: nowrap;
        }

        .document-name {
            min-width: 250px;
            max-width: 350px;
            line-height: 1.5;
        }

        .file-type {
            display: inline-block;
            background: #EAF2FF;
            color: #477FBF;
            padding: 5px 9px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            margin-right: 5px;
        }

        .empty-message {
            text-align: center;
            padding: 30px !important;
            color: #91A2B5 !important;
        }

        @media (max-width: 1200px) {
            .dashboard-cards {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 600px) {
            .dashboard-cards {
                grid-template-columns: 1fr;
            }

            .welcome {
                padding: 22px;
            }

            .welcome h2 {
                font-size: 21px;
            }

            .dashboard-section {
                padding: 16px;
            }

            .section-heading {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
@endpush