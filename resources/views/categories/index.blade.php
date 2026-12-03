@extends('layouts.app')

@section('page-heading', 'Danh mục hồ sơ')

@section('content')
    <div class="category-page">

        <div class="category-header">
            <div>
                <h2>Danh mục hồ sơ</h2>
                <p>Danh sách các nhóm danh mục được tổ chức theo cấu trúc phân cấp.</p>
            </div>

            <div class="category-total">
                {{ $categories->count() }} nhóm chính
            </div>
        </div>

        <div class="category-search">
            <input type="text" id="categorySearch" placeholder="Tìm theo mã hoặc tên danh mục..." autocomplete="off">
        </div>

        <div class="category-card">
            <div class="category-card-heading">
                <span>CẤU TRÚC DANH MỤC</span>
                <span>MÃ DANH MỤC</span>
            </div>

            <div id="categoryTree">
                @forelse ($categories as $category)
                    @include('categories.partials.tree-item', [
                        'category' => $category,
                        'level' => 0
                    ])
                @empty
                    <div class="category-empty">
                        Chưa có danh mục hồ sơ.
                    </div>
                @endforelse
            </div>

            <div id="searchEmpty" class="category-empty" style="display: none;">
                Không tìm thấy danh mục phù hợp.
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .category-page {
            padding: 5px 0 25px;
        }

        .category-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 22px;
        }

        .category-header h2 {
            margin: 0 0 7px;
            font-size: 21px;
            color: #243b53;
        }

        .category-header p {
            margin: 0;
            color: #718096;
            font-size: 14px;
        }

        .category-total {
            padding: 9px 14px;
            background: #eaf3ff;
            color: #477fbf;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
        }

        .category-search {
            margin-bottom: 18px;
        }

        .category-search input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #dce5ef;
            border-radius: 8px;
            outline: none;
            font-size: 14px;
            background: #fff;
        }

        .category-search input:focus {
            border-color: #477fbf;
            box-shadow: 0 0 0 3px rgba(71, 127, 191, 0.1);
        }

        .category-card {
            background: #fff;
            border: 1px solid #e5edf5;
            border-radius: 10px;
            overflow: hidden;
        }

        .category-card-heading {
            display: flex;
            justify-content: space-between;
            padding: 15px 20px;
            background: #f5f8fc;
            color: #718096;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .4px;
        }

        .category-node {
            border-top: 1px solid #edf1f5;
        }

        .category-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            min-height: 54px;
            padding: 9px 20px;
        }

        .category-row:hover {
            background: #f8fbff;
        }

        .category-info {
            display: flex;
            align-items: center;
            gap: 9px;
            min-width: 0;
        }

        .category-toggle {
            width: 23px;
            height: 23px;
            border: none;
            background: transparent;
            color: #6b829b;
            cursor: pointer;
            font-size: 13px;
            flex-shrink: 0;
        }

        .category-toggle:disabled {
            cursor: default;
            opacity: 0;
        }

        .category-name {
            color: #334e68;
            font-size: 14px;
            overflow-wrap: anywhere;
        }

        .category-name.root {
            font-weight: 700;
            color: #315f91;
        }

        .category-code {
            color: #477fbf;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
        }

        .category-count {
            color: #8493a5;
            font-size: 12px;
            margin-left: 5px;
            white-space: nowrap;
        }

        .category-children {
            display: block;
        }

        .category-children.collapsed {
            display: none;
        }

        .category-empty {
            padding: 30px 15px;
            text-align: center;
            color: #8493a5;
            font-size: 14px;
        }

        .category-node.hidden-by-search {
            display: none;
        }

        @media (max-width: 600px) {
            .category-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .category-row {
                padding-left: 12px;
                padding-right: 12px;
            }
        }
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const searchInput = document.getElementById('categorySearch');
            const emptyMessage = document.getElementById('searchEmpty');
            const nodes = Array.from(
                document.querySelectorAll('#categoryTree .category-node')
            );

            // Mở hoặc thu gọn danh mục con
            document.querySelectorAll('.category-toggle:not(:disabled)').forEach(function (button) {
                button.addEventListener('click', function () {
                    const node = button.closest('.category-node');
                    const children = node.querySelector(':scope > .category-children');

                    if (!children) return;

                    const collapsed = children.classList.toggle('collapsed');
                    button.textContent = collapsed ? '▶' : '▼';
                });
            });

            // Chuẩn hóa từ khóa để tìm kiếm dễ hơn
            function normalizeText(text) {
                return text
                    .toLowerCase()
                    .normalize('NFD')
                    .replace(/[\u0300-\u036f]/g, '')
                    .replace(/đ/g, 'd')
                    .trim();
            }

            // Tìm kiếm theo mã và tên danh mục
            searchInput.addEventListener('input', function () {
                const keyword = normalizeText(this.value);

                // Xóa trạng thái lọc cũ
                nodes.forEach(function (node) {
                    node.classList.remove('hidden-by-search');
                });

                // Nếu không nhập từ khóa, hiển thị lại toàn bộ cây
                if (keyword === '') {
                    nodes.forEach(function (node) {
                        const children = node.querySelector(':scope > .category-children');
                        const button = node.querySelector(':scope > .category-row .category-toggle');

                        if (children) {
                            children.classList.remove('collapsed');
                        }

                        if (button && !button.disabled) {
                            button.textContent = '▼';
                        }
                    });

                    emptyMessage.style.display = 'none';
                    return;
                }

                // Kiểm tra từng danh mục
                nodes.forEach(function (node) {
                    const row = node.querySelector(':scope > .category-row');

                    const codeElement = row?.querySelector('.category-code');
                    const nameElement = row?.querySelector('.category-name');

                    const code = normalizeText(codeElement?.textContent || '');
                    const name = normalizeText(nameElement?.textContent || '');

                    node.dataset.match = (
                        code.includes(keyword) || name.includes(keyword)
                    ) ? '1' : '0';
                });

                // Giữ lại danh mục khớp và các cấp cha của nó
                nodes.forEach(function (node) {
                    let matched = node.dataset.match === '1';

                    // Kiểm tra các danh mục con
                    const descendants = node.querySelectorAll('.category-node');

                    descendants.forEach(function (child) {
                        if (child.dataset.match === '1') {
                            matched = true;
                        }
                    });

                    if (!matched) {
                        node.classList.add('hidden-by-search');
                    }
                });

                // Tự động mở các nhánh có kết quả
                nodes.forEach(function (node) {
                    if (!node.classList.contains('hidden-by-search')) {
                        const children = node.querySelector(':scope > .category-children');
                        const button = node.querySelector(':scope > .category-row .category-toggle');

                        if (children) {
                            children.classList.remove('collapsed');
                        }

                        if (button && !button.disabled) {
                            button.textContent = '▼';
                        }
                    }
                });

                // Kiểm tra kết quả
                const hasResults = nodes.some(function (node) {
                    return !node.classList.contains('hidden-by-search');
                });

                emptyMessage.style.display = hasResults ? 'none' : 'block';
            });
        });
    </script>
@endpush