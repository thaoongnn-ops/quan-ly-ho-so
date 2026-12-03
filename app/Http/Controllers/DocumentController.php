<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Category;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class DocumentController extends Controller
{
    // Danh sách tài liệu và chức năng tìm kiếm
    public function index(Request $request)
    {
        $query = Document::with([
            'category.parent',
            'user'
        ]);

        // Tìm theo mã tài liệu, tên tài liệu, số hiệu
        if ($request->filled('keyword')) {
            $keyword = $request->keyword;

            $query->where(function ($q) use ($keyword) {
                $q->where('document_id', 'like', "%{$keyword}%")
                    ->orWhere('document_name', 'like', "%{$keyword}%")
                    ->orWhere('document_number', 'like', "%{$keyword}%");
            });
        }

        // Lọc theo nhóm loại tài liệu
        if ($request->filled('document_type')) {
            $documentTypeGroups = [
                'nghi_quyet_chi_thi' => [
                    'Nghị quyết',
                    'Chỉ thị',
                ],
                'quy_dinh_quy_che' => [
                    'Quy định',
                    'Quy chế phối hợp',
                ],
                'quyet_dinh' => [
                    'Quyết định',
                ],
                'bao_cao_ket_luan' => [
                    'Báo cáo',
                    'Báo cáo chính trị',
                    'Kết luận',
                ],
                'huong_dan_ke_hoach' => [
                    'Hướng dẫn',
                    'Kế hoạch',
                    'Chương trình hành động',
                ],
                'thong_bao_cong_van' => [
                    'Thông báo',
                    'Công văn',
                    'Tập lưu công văn',
                ],
                'phat_bieu_bai_viet' => [
                    'Phát biểu',
                    'Bài viết',
                    'Diễn văn',
                ],
                'other' => [
                    'Sách chính trị / Sổ tay',
                    'Sách điện tử',
                    'Hồ sơ Đại hội',
                    'Sổ sinh hoạt chi bộ',
                    'Luật',
                    'Luật / Bộ Luật',
                    'Thông tư',
                    'Sổ đăng ký văn bản',
                ],
            ];

            $selectedType = $request->document_type;

            if (isset($documentTypeGroups[$selectedType])) {
                $query->whereIn(
                    'document_type',
                    $documentTypeGroups[$selectedType]
                );
            }
        }

        // Lọc theo nhóm cơ quan ban hành
        if ($request->filled('issuing_authority')) {
            $authorityGroups = [
                'ban_chap_hanh' => ['%Ban Chấp hành Trung ương%'],
                'bo_chinh_tri' => ['%Bộ Chính trị%'],
                'ban_bi_thu' => ['%Ban Bí thư%'],
                'van_phong' => ['%Văn phòng Trung ương Đảng%'],
                'ban_to_chuc' => ['%Ban Tổ chức Trung ương%'],
                'ban_tuyen_giao' => [
                    '%Ban Tuyên giáo Trung ương%',
                    '%Ban Tuyên giáo và Dân vận Trung ương%',
                ],
                'dia_phuong' => [
                    '%Văn phòng Đảng ủy phường%',
                    '%Chi bộ%',
                ],
                'quoc_hoi' => ['%Quốc hội%'],
                'chinh_phu' => ['%Chính phủ%'],
            ];

            $selectedGroup = $request->issuing_authority;

            if (isset($authorityGroups[$selectedGroup])) {
                $query->where(function ($q) use ($authorityGroups, $selectedGroup) {
                    foreach ($authorityGroups[$selectedGroup] as $pattern) {
                        $q->orWhere('issuing_authority', 'like', $pattern);
                    }
                });
            } elseif ($selectedGroup === 'other') {
                $query->where(function ($q) {
                    $q->whereNull('issuing_authority')
                        ->orWhere(function ($sub) {
                            $sub->where('issuing_authority', 'not like', '%Ban Chấp hành Trung ương%')
                                ->where('issuing_authority', 'not like', '%Bộ Chính trị%')
                                ->where('issuing_authority', 'not like', '%Ban Bí thư%')
                                ->where('issuing_authority', 'not like', '%Văn phòng Trung ương Đảng%')
                                ->where('issuing_authority', 'not like', '%Ban Tổ chức Trung ương%')
                                ->where('issuing_authority', 'not like', '%Ban Tuyên giáo%')
                                ->where('issuing_authority', 'not like', '%Văn phòng Đảng ủy phường%')
                                ->where('issuing_authority', 'not like', '%Chi bộ%')
                                ->where('issuing_authority', 'not like', '%Quốc hội%')
                                ->where('issuing_authority', 'not like', '%Chính phủ%');
                        });
                });
            }
        }

        // Lọc theo nhiệm kỳ
        if ($request->filled('term_period')) {
            if ($request->term_period === '2020-2025') {
                $query->whereIn('term_period', [
                    '2020-2025',
                    '2020–2025'
                ]);
            } elseif ($request->term_period === '2025-2030') {
                $query->whereIn('term_period', [
                    '2025-2030',
                    '2025–2030'
                ]);
            }
        }

        // Lọc theo nhóm hồ sơ và toàn bộ nhóm con
        if ($request->filled('category_id')) {
            $selectedCategory = Category::find($request->category_id);

            $categoryIds = collect();

            if ($selectedCategory) {
                $categoryIds->push($selectedCategory->category_id);

                // Tìm tất cả nhóm con ở các cấp bên dưới
                $findChildren = function ($parentId) use (&$findChildren, &$categoryIds) {
                    $children = Category::where('parent_id', $parentId)
                        ->pluck('category_id');

                    foreach ($children as $childId) {
                        $categoryIds->push($childId);
                        $findChildren($childId);
                    }
                };

                $findChildren($selectedCategory->category_id);
            }

            $query->whereIn('category_id', $categoryIds->all());
        }

        $documents = $query
            ->orderByDesc('uploaded_at')
            ->paginate(10)
            ->withQueryString();

        $categories = Category::whereNull('parent_id')
            ->orderBy('category_code')
            ->get();

        // Danh sách nhiệm kỳ có trong dữ liệu
        $termPeriods = Document::whereNotNull('term_period')
            ->where('term_period', '!=', '')
            ->distinct()
            ->orderBy('term_period')
            ->pluck('term_period');

        return view('documents.index', compact(
            'documents',
            'categories',
            'termPeriods'
        ));
    }

    // Hiển thị form thêm tài liệu
    public function create()
    {
        $categories = Category::whereDoesntHave('children')
            ->orderBy('category_code')
            ->get();

        return view('documents.create', compact('categories'));
    }

    // Lưu tài liệu mới
    public function store(Request $request)
    {
        $validated = $request->validate([
            'document_name' => ['required', 'string', 'max:255'],
            'document_type' => ['nullable', 'string', 'max:100'],
            'document_number' => ['nullable', 'string', 'max:100'],
            'issuing_authority' => ['nullable', 'string', 'max:255'],
            'issue_date' => ['nullable', 'date'],
            'term_period' => ['nullable', 'string', 'max:100'],
            'category_id' => ['nullable', 'exists:categories,category_id'],
            'summary' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
            'file' => [
                'required',
                'file',
                'mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png',
                'max:20480',
            ],
        ], [
            'document_name.required' => 'Vui lòng nhập tên tài liệu.',
            'file.required' => 'Vui lòng chọn file tài liệu.',
            'file.mimes' => 'File không đúng định dạng cho phép.',
            'file.max' => 'Dung lượng file tối đa là 20MB.',
        ]);

        $filePath = null;

        try {
            // Tạo mã tài liệu tự động theo mã lớn nhất hiện có
            $maxId = Document::selectRaw(
                "MAX(CAST(SUBSTRING(document_id, 5) AS UNSIGNED)) as max_id"
            )->value('max_id');

            $nextId = (int) $maxId + 1;
            $documentId = 'DOC_' . str_pad($nextId, 3, '0', STR_PAD_LEFT);

            // Lưu file vào storage/app/documents
            $file = $request->file('file');
            $filePath = $file->store('documents', 'local');

            if (!$filePath) {
                throw new \Exception('Không thể lưu file tài liệu.');
            }

            $document = new Document();

            $document->document_id = $documentId;
            $document->user_id = auth()->user()->user_id;
            $document->document_name = $validated['document_name'];
            $document->document_type = $validated['document_type'] ?? null;
            $document->document_number = $validated['document_number'] ?? null;
            $document->issuing_authority = $validated['issuing_authority'] ?? null;
            $document->issue_date = $validated['issue_date'] ?? null;
            $document->term_period = $validated['term_period'] ?? null;
            $document->category_id = $validated['category_id'] ?? null;
            $document->summary = $validated['summary'] ?? null;
            $document->notes = $validated['notes'] ?? null;
            $document->file_path = $filePath;
            $document->file_type = strtolower($file->getClientOriginalExtension());
            $document->status = 'uploaded';

            $document->save();

        } catch (\Throwable $e) {
            if ($filePath) {
                Storage::disk('local')->delete($filePath);
            }

            Log::error('Lỗi thêm tài liệu: ' . $e->getMessage());

            return back()
                ->withInput()
                ->with('error', 'Thêm tài liệu thất bại. Vui lòng kiểm tra lại thông tin.');
        }

        // Ghi lịch sử thêm tài liệu
        ActivityLogger::log(
            'create',
            'document',
            $document->document_id,
            $document->document_name,
            null,
            [
                'document_name' => $document->document_name,
                'document_number' => $document->document_number,
                'document_type' => $document->document_type,
                'issuing_authority' => $document->issuing_authority,
                'issue_date' => $document->issue_date,
                'term_period' => $document->term_period,
                'category_id' => $document->category_id,
                'summary' => $document->summary,
                'notes' => $document->notes,
                'file_type' => $document->file_type,
                'status' => $document->status,
            ]
        );

        return redirect()
            ->route('documents.show', $document->document_id)
            ->with('success', 'Thêm tài liệu thành công.');
    }

    // Xem chi tiết tài liệu
    public function show(string $id)
    {
        $document = Document::with([
            'category.parent',
            'user'
        ])->findOrFail($id);

        // Kiểm tra file gốc có tồn tại trong thư mục lưu trữ không
        $fileExists = $document->file_path
            && Storage::disk('local')->exists($document->file_path);

        return view('documents.show', compact(
            'document',
            'fileExists'
        ));
    }

    // Mở giao diện chỉnh sửa tài liệu
    public function edit(string $id)
    {
        $document = Document::findOrFail($id);

        $categories = Category::whereDoesntHave('children')
            ->orderBy('category_code')
            ->get();

        return view('documents.edit', compact(
            'document',
            'categories'
        ));
    }

    // Cập nhật thông tin tài liệu
    public function update(Request $request, string $id)
    {
        $document = Document::findOrFail($id);

        $validated = $request->validate([
            'document_name' => ['required', 'string', 'max:255'],
            'document_type' => ['nullable', 'string', 'max:100'],
            'document_number' => ['nullable', 'string', 'max:100'],
            'issuing_authority' => ['nullable', 'string', 'max:255'],
            'issue_date' => ['nullable', 'date'],
            'term_period' => ['nullable', 'string', 'max:100'],
            'category_id' => ['nullable', 'exists:categories,category_id'],
            'summary' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
            'file' => [
                'nullable',
                'file',
                'mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png',
                'max:20480',
            ],
        ], [
            'document_name.required' => 'Vui lòng nhập tên tài liệu.',
            'file.mimes' => 'File không đúng định dạng cho phép.',
            'file.max' => 'Dung lượng file tối đa là 20MB.',
        ]);

        // Lưu thông tin cũ trước khi cập nhật
        $oldValues = $document->only([
            'document_name',
            'document_number',
            'document_type',
            'issuing_authority',
            'issue_date',
            'term_period',
            'category_id',
            'summary',
            'notes',
            'file_type',
            'status',
        ]);

        $oldFilePath = $document->file_path;
        $newFilePath = null;

        try {
            // Gán trực tiếp từng trường để bảo đảm dữ liệu được cập nhật
            $document->document_name = $validated['document_name'];
            $document->document_type = $validated['document_type'] ?? null;
            $document->document_number = $validated['document_number'] ?? null;
            $document->issuing_authority = $validated['issuing_authority'] ?? null;
            $document->issue_date = $validated['issue_date'] ?? null;
            $document->term_period = $validated['term_period'] ?? null;
            $document->category_id = $validated['category_id'] ?? null;
            $document->summary = $validated['summary'] ?? null;
            $document->notes = $validated['notes'] ?? null;

            // Nếu người dùng chọn file mới
            if ($request->hasFile('file')) {
                $file = $request->file('file');

                $newFilePath = $file->store('documents', 'local');

                if (!$newFilePath) {
                    throw new \Exception('Không thể lưu file mới.');
                }

                $document->file_path = $newFilePath;
                $document->file_type = strtolower(
                    $file->getClientOriginalExtension()
                );
            }

            // Lưu thay đổi vào database
            if (!$document->save()) {
                throw new \Exception('Không thể cập nhật dữ liệu tài liệu.');
            }

            // Đọc lại dữ liệu sau khi lưu để xác nhận
            $document->refresh();

            Log::info('Cập nhật tài liệu thành công', [
                'document_id' => $document->document_id,
                'document_number' => $document->document_number,
                'term_period' => $document->term_period,
            ]);

        } catch (\Throwable $e) {
            // Xóa file mới nếu cập nhật database thất bại
            if ($newFilePath) {
                Storage::disk('local')->delete($newFilePath);
            }

            Log::error('Lỗi cập nhật tài liệu: ' . $e->getMessage(), [
                'document_id' => $id,
            ]);

            return back()
                ->withInput()
                ->with('error', 'Cập nhật tài liệu thất bại. Vui lòng thử lại.');
        }

        // Ghi lịch sử cập nhật tài liệu
        ActivityLogger::log(
            'update',
            'document',
            $document->document_id,
            $document->document_name,
            $oldValues,
            $document->only([
                'document_name',
                'document_number',
                'document_type',
                'issuing_authority',
                'issue_date',
                'term_period',
                'category_id',
                'summary',
                'notes',
                'file_type',
                'status',
            ])
        );

        // Xóa file cũ sau khi database đã lưu thành công
        if (
            $newFilePath &&
            $oldFilePath &&
            $oldFilePath !== $newFilePath &&
            Storage::disk('local')->exists($oldFilePath)
        ) {
            try {
                Storage::disk('local')->delete($oldFilePath);
            } catch (\Throwable $e) {
                Log::warning('Không thể xóa file tài liệu cũ: ' . $e->getMessage());
            }
        }

        return redirect()
            ->route('documents.show', $document->document_id)
            ->with('success', 'Cập nhật tài liệu thành công.');
    }

    // Xóa tài liệu
    public function destroy(string $id)
    {
        $filePath = null;
        $documentName = null;

        try {
            DB::transaction(function () use ($id, &$filePath, &$documentName) {

                // Khóa bản ghi trong lúc xử lý để tránh thao tác đồng thời
                $document = Document::where('document_id', $id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Lưu đường dẫn file để xóa sau khi database xử lý thành công
                $filePath = $document->file_path;
                $documentName = $document->document_name;

                // Lưu thông tin cũ để ghi lịch sử
                $oldValues = $document->only([
                    'document_id',
                    'document_name',
                    'document_number',
                    'document_type',
                    'issuing_authority',
                    'issue_date',
                    'term_period',
                    'category_id',
                    'summary',
                    'notes',
                    'file_type',
                    'status',
                    'record_id',
                ]);

                // Ghi lịch sử xóa tài liệu
                ActivityLogger::log(
                    'delete',
                    'document',
                    $document->document_id,
                    $document->document_name,
                    $oldValues,
                    null
                );

                // Xóa bản ghi tài liệu khỏi database
                $document->delete();
            });

        } catch (\Throwable $e) {
            Log::error('Lỗi xóa tài liệu: ' . $e->getMessage(), [
                'document_id' => $id,
            ]);

            return redirect()
                ->route('documents.index')
                ->with('error', 'Xóa tài liệu thất bại. Vui lòng thử lại.');
        }

        // Chỉ xóa file vật lý sau khi database đã xóa thành công
        if ($filePath && Storage::disk('local')->exists($filePath)) {
            try {
                $deleted = Storage::disk('local')->delete($filePath);

                if (!$deleted) {
                    Log::warning('Không thể xóa file vật lý của tài liệu.', [
                        'document_id' => $id,
                        'file_path' => $filePath,
                    ]);

                    return redirect()
                        ->route('documents.index')
                        ->with('success', 'Đã xóa dữ liệu tài liệu nhưng không thể xóa file đính kèm. Vui lòng kiểm tra thư mục lưu trữ.');
                }

            } catch (\Throwable $e) {
                Log::warning('Lỗi khi xóa file vật lý: ' . $e->getMessage(), [
                    'document_id' => $id,
                    'file_path' => $filePath,
                ]);

                return redirect()
                    ->route('documents.index')
                    ->with('success', 'Đã xóa dữ liệu tài liệu nhưng không thể xóa file đính kèm. Vui lòng kiểm tra thư mục lưu trữ.');
            }
        }

        return redirect()
            ->route('documents.index')
            ->with('success', 'Xóa tài liệu "' . $documentName . '" thành công.');
    }

    // Tải file tài liệu gốc
    public function download(string $id)
    {
        $document = Document::findOrFail($id);

        if (
            !$document->file_path ||
            !Storage::disk('local')->exists($document->file_path)
        ) {
            abort(404, 'Không tìm thấy file tài liệu.');
        }

        return Storage::disk('local')->download(
            $document->file_path,
            basename($document->file_path)
        );
    }

    // Xem trước file PDF trực tiếp trên trình duyệt
    public function preview(string $id)
    {
        $document = Document::findOrFail($id);

        if (!$document->file_path) {
            abort(404, 'Tài liệu chưa có file đính kèm.');
        }

        $disk = Storage::disk('local');

        if (!$disk->exists($document->file_path)) {
            abort(404, 'Không tìm thấy file tài liệu.');
        }

        // Chỉ hỗ trợ xem trước PDF
        $extension = strtolower(
            pathinfo($document->file_path, PATHINFO_EXTENSION)
        );

        if ($extension !== 'pdf') {
            abort(415, 'Định dạng này chưa hỗ trợ xem trước.');
        }

        return response()->file(
            $disk->path($document->file_path),
            [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="'
                    . basename($document->file_path) . '"',
                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }
}
