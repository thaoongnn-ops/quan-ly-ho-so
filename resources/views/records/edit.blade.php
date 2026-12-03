
@extends('layouts.app')

@section('title', 'Chỉnh sửa hồ sơ')

@section('content')
<div class="create-record-page">
    <div class="page-heading">
        <div>
            <h1>Chỉnh sửa hồ sơ</h1>
            <p>Cập nhật thông tin và bổ sung tài liệu vào hồ sơ</p>
        </div>

        <a href="{{ route('records.show', $record->record_id) }}" class="back-btn">
            ← Quay lại
        </a>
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

    <form action="{{ route('records.update', $record->record_id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- THÔNG TIN HỒ SƠ --}}
        <div class="form-card">
            <h2>Thông tin hồ sơ</h2>

            <div class="form-grid">
                <div class="form-group">
                    <label>Mã hồ sơ <span>*</span></label>
                    <input
                        type="text"
                        name="record_code"
                        value="{{ old('record_code', $record->record_code) }}"
                        maxlength="50"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Mã cấu trúc <span>*</span></label>
                    <select name="category_id" id="category_id" required>
                        <option value="">-- Chọn mã cấu trúc --</option>

                        @foreach ($categories as $category)
                            <option
                                value="{{ $category->category_id }}"
                                {{ old('category_id', $record->category_id) == $category->category_id ? 'selected' : '' }}
                            >
                                {{ $category->category_code }} - {{ $category->category_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group full-width">
                    <label>Tiêu đề hồ sơ <span>*</span></label>
                    <input
                        type="text"
                        name="record_name"
                        value="{{ old('record_name', $record->record_name) }}"
                        maxlength="255"
                        placeholder="Nhập tiêu đề hồ sơ"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Thời gian bắt đầu</label>
                    <input
                        type="date"
                        name="start_date"
                        value="{{ old('start_date', $record->start_date?->format('Y-m-d')) }}"
                    >
                </div>

                <div class="form-group">
                    <label>Thời gian kết thúc</label>
                    <input
                        type="date"
                        name="end_date"
                        value="{{ old('end_date', $record->end_date?->format('Y-m-d')) }}"
                    >
                </div>

                <div class="form-group">
                    <label>Nhiệm kỳ</label>
                    <input
                        type="text"
                        name="term_period"
                        value="{{ old('term_period', $record->term_period) }}"
                        maxlength="100"
                        placeholder="Ví dụ: 2020–2025"
                    >
                    <small>Nhập nhiệm kỳ hoặc giai đoạn tương ứng với hồ sơ.</small>
                </div>

                <div class="form-group">
                    <label>Thời hạn lưu trữ</label>
                    <select name="retention_period" id="retention_period">
                        <option value="">-- Chọn thời hạn lưu trữ --</option>

                        @foreach (['1-2 năm', '3-5 năm', '10 năm', '20 năm', '50 năm', 'Vĩnh viễn'] as $period)
                            <option
                                value="{{ $period }}"
                                {{ old('retention_period', $record->retention_period) == $period ? 'selected' : '' }}
                            >
                                {{ $period }}
                            </option>
                        @endforeach

                        @if ($record->retention_period && !in_array($record->retention_period, ['1-2 năm', '3-5 năm', '10 năm', '20 năm', '50 năm', 'Vĩnh viễn']))
                            <option value="{{ $record->retention_period }}" selected>
                                {{ $record->retention_period }}
                            </option>
                        @endif
                    </select>
                </div>

                <div class="form-group full-width">
                    <label>Mô tả hồ sơ</label>
                    <textarea
                        name="description"
                        rows="3"
                        placeholder="Mô tả khái quát nội dung hồ sơ..."
                    >{{ old('description', $record->description) }}</textarea>
                </div>

                <div class="form-group full-width">
                    <label>Ghi chú</label>
                    <textarea
                        name="notes"
                        rows="2"
                        placeholder="Thông tin bổ sung..."
                    >{{ old('notes', $record->notes) }}</textarea>
                </div>
            </div>
        </div>

        {{-- TÀI LIỆU ĐÃ THUỘC HỒ SƠ --}}
        <div class="form-card">
            <div class="document-heading">
                <div>
                    <h2>Tài liệu hiện có trong hồ sơ</h2>
                    <p>Các tài liệu này sẽ được giữ nguyên khi cập nhật hồ sơ.</p>
                </div>

                <div class="selected-count">
                    Tổng: <strong>{{ $record->documents->count() }}</strong> tài liệu
                </div>
            </div>

            <div class="document-list">
                @forelse ($record->documents as $document)
                    <div class="document-item existing-document">
                        <span class="document-info">
                            <strong>{{ $document->document_name }}</strong>

                            <small>
                                Mã: {{ $document->document_id }}

                                @if ($document->document_number)
                                    · Số văn bản: {{ $document->document_number }}
                                @endif
                            </small>
                        </span>

                        <span class="document-term">
                            <small>Nhiệm kỳ</small>
                            <strong>{{ $document->term_period ?: 'Chưa xác định' }}</strong>
                        </span>

                        <span class="existing-label">Đang thuộc hồ sơ</span>
                    </div>
                @empty
                    <div class="empty-documents">
                        Hồ sơ hiện chưa có tài liệu nào.
                    </div>
                @endforelse
            </div>
        </div>

        {{-- BỔ SUNG TÀI LIỆU --}}
        <div class="form-card">
            <div class="document-heading">
                <div>
                    <h2>Bổ sung tài liệu vào hồ sơ</h2>
                    <p>Chỉ hiển thị tài liệu chưa thuộc hồ sơ nào. Tài liệu hiện có sẽ không bị gỡ bỏ.</p>
                </div>

                <div class="selected-count">
                    Đã chọn thêm: <strong id="selectedCount">0</strong>
                </div>
            </div>

            <input
                type="text"
                id="documentSearch"
                class="document-search"
                placeholder="Tìm theo mã, tên tài liệu hoặc nhiệm kỳ..."
            >

            <div class="document-list" id="documentList">
                @forelse ($documents as $document)
                    <label
                        class="document-item"
                        data-search="{{ strtolower($document->document_id . ' ' . $document->document_name . ' ' . ($document->document_number ?? '') . ' ' . ($document->term_period ?? '')) }}"
                        data-category="{{ $document->category_id }}"
                    >
                        <input
                            type="checkbox"
                            name="document_ids[]"
                            value="{{ $document->document_id }}"
                            {{ in_array($document->document_id, old('document_ids', [])) ? 'checked' : '' }}
                        >

                        <span class="document-info">
                            <strong>{{ $document->document_name }}</strong>

                            <small>
                                Mã: {{ $document->document_id }}

                                @if ($document->document_number)
                                    · Số văn bản: {{ $document->document_number }}
                                @endif
                            </small>
                        </span>

                        <span class="document-term">
                            <small>Nhiệm kỳ</small>
                            <strong>{{ $document->term_period ?: 'Chưa xác định' }}</strong>
                        </span>

                        <span class="suggestion-label">
                            ✓ Trùng mã cấu trúc
                        </span>
                    </label>
                @empty
                    <div class="empty-documents">
                        Hiện không còn tài liệu nào chưa được đưa vào hồ sơ.
                    </div>
                @endforelse
            </div>

            <div
                id="noDocumentResult"
                class="empty-documents"
                style="display: none;"
            >
                Không tìm thấy tài liệu phù hợp.
            </div>
        </div>

        {{-- NÚT THAO TÁC --}}
        <div class="form-actions">
            <a href="{{ route('records.show', $record->record_id) }}" class="cancel-btn">
                Hủy
            </a>

            <button type="submit" class="save-btn">
                Lưu thay đổi
            </button>
        </div>
    </form>
</div>
@endsection

@push('styles')
<style>
.create-record-page {
    color: #31577f;
    font-size: 16px;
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
    margin: 0 0 6px;
    color: #31577f;
}

.page-heading p,
.document-heading p {
    margin: 0;
    color: #7890aa;
}

.back-btn,
.cancel-btn {
    text-decoration: none;
    color: #477fbf;
    background: #e8f2ff;
    padding: 11px 17px;
    border-radius: 12px;
    font-weight: 600;
}

.form-card {
    background: white;
    border-radius: 20px;
    padding: 25px;
    margin-bottom: 22px;
    box-shadow: 0 5px 20px rgba(73, 117, 165, .07);
}

.form-card h2 {
    font-size: 19px;
    margin: 0 0 22px;
    color: #31577f;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 20px;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.form-group.full-width {
    grid-column: 1 / -1;
}

.form-group label {
    font-weight: 600;
}

.form-group label span {
    color: #e36b79;
}

.form-group input,
.form-group select,
.form-group textarea,
.document-search {
    width: 100%;
    box-sizing: border-box;
    border: 1px solid #dce8f5;
    background: #fbfdff;
    border-radius: 11px;
    padding: 12px 14px;
    font: inherit;
    color: #31577f;
    outline: none;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus,
.document-search:focus {
    border-color: #83b3e9;
    box-shadow: 0 0 0 3px #e8f2ff;
}

.form-group small {
    color: #8298af;
}

.document-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-bottom: 18px;
}

.document-heading h2 {
    margin-bottom: 6px;
}

.selected-count {
    background: #e8f2ff;
    padding: 10px 14px;
    border-radius: 12px;
    white-space: nowrap;
}

.document-search {
    margin-bottom: 13px;
}

.document-list {
    max-height: 440px;
    overflow-y: auto;
    border: 1px solid #e5edf6;
    border-radius: 13px;
}

.document-item {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 14px;
    border-bottom: 1px solid #edf2f8;
    cursor: pointer;
}

.document-item:last-child {
    border-bottom: 0;
}

.document-item:hover {
    background: #f7faff;
}

.document-item input {
    width: 17px;
    height: 17px;
    accent-color: #477fbf;
    flex-shrink: 0;
}

.document-info {
    display: flex;
    flex-direction: column;
    gap: 5px;
    flex: 1;
    min-width: 0;
}

.document-info strong {
    overflow-wrap: anywhere;
}

.document-info small {
    color: #8298af;
    line-height: 1.6;
}

.document-term {
    width: 150px;
    display: flex;
    flex-direction: column;
    gap: 5px;
    flex-shrink: 0;
}

.document-term small {
    color: #8298af;
    font-size: 12px;
}

.document-term strong {
    color: #477fbf;
    font-size: 14px;
}

.suggestion-label {
    display: none;
    font-size: 12px;
    color: #36865a;
    background: #e6f5ec;
    border-radius: 20px;
    padding: 5px 9px;
    white-space: nowrap;
}

.document-item.suggested {
    background: #f0f9f3;
}

.document-item.suggested .suggestion-label {
    display: inline-block;
}

.existing-document {
    cursor: default;
    background: #fbfdff;
}

.existing-document:hover {
    background: #fbfdff;
}

.existing-label {
    font-size: 12px;
    color: #36865a;
    background: #e6f5ec;
    border-radius: 20px;
    padding: 6px 10px;
    white-space: nowrap;
}

.empty-documents {
    padding: 25px;
    text-align: center;
    color: #8298af;
}

.form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 12px;
    margin-bottom: 30px;
}

.save-btn {
    border: 0;
    background: #477fbf;
    color: white;
    padding: 12px 24px;
    border-radius: 12px;
    font: inherit;
    font-weight: 600;
    cursor: pointer;
}

.save-btn:hover {
    background: #356da9;
}

.alert-error {
    background: #fff0f0;
    border: 1px solid #f4cccc;
    color: #a94442;
    padding: 15px 20px;
    border-radius: 12px;
    margin-bottom: 20px;
}

.alert-error ul {
    margin: 8px 0 0;
}

@media (max-width: 700px) {
    .form-grid {
        grid-template-columns: 1fr;
    }

    .form-group.full-width {
        grid-column: auto;
    }

    .page-heading,
    .document-heading {
        align-items: flex-start;
        flex-direction: column;
    }

    .document-item {
        flex-wrap: wrap;
    }

    .document-term {
        width: auto;
        min-width: 120px;
    }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const categorySelect = document.getElementById('category_id');
    const searchInput = document.getElementById('documentSearch');
    const documentList = document.getElementById('documentList');
    const items = Array.from(document.querySelectorAll('#documentList .document-item'));
    const selectedCount = document.getElementById('selectedCount');
    const noResult = document.getElementById('noDocumentResult');

    function updateDocuments() {
        const keyword = searchInput.value.toLowerCase().trim();
        const selectedCategory = categorySelect.value;

        let visibleCount = 0;

        items.forEach(function (item) {
            const matchesCategory =
                selectedCategory !== '' &&
                item.dataset.category === selectedCategory;

            item.classList.toggle('suggested', matchesCategory);
        });

        const sortedItems = [...items].sort(function (a, b) {
            const aMatch = a.classList.contains('suggested');
            const bMatch = b.classList.contains('suggested');

            if (aMatch && !bMatch) return -1;
            if (!aMatch && bMatch) return 1;

            return items.indexOf(a) - items.indexOf(b);
        });

        sortedItems.forEach(function (item) {
            const matchesSearch = item.dataset.search.includes(keyword);

            item.style.display = matchesSearch ? 'flex' : 'none';

            if (matchesSearch) {
                visibleCount++;
            }

            documentList.appendChild(item);
        });

        noResult.style.display = visibleCount === 0 ? 'block' : 'none';
    }

    function updateCount() {
        selectedCount.textContent = document.querySelectorAll(
            '#documentList input[type="checkbox"]:checked'
        ).length;
    }

    categorySelect.addEventListener('change', updateDocuments);
    searchInput.addEventListener('input', updateDocuments);

    document.querySelectorAll('#documentList input[type="checkbox"]').forEach(function (checkbox) {
        checkbox.addEventListener('change', updateCount);
    });

    updateDocuments();
    updateCount();
});
</script>
@endpush
