<?php

namespace App\Http\Controllers;

use App\Models\Record;
use App\Models\Category;
use App\Models\Document;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class RecordController extends Controller
{
    /**
     * Danh sách hồ sơ
     */
    public function index(Request $request)
    {
        $query = Record::with([
            'user',
            'category.parent.parent',
        ])->withCount('documents');

        if ($request->filled('keyword')) {
            $keyword = $request->keyword;

            $query->where(function ($q) use ($keyword) {
                $q->where('record_code', 'like', "%{$keyword}%")
                    ->orWhere('record_name', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $records = $query
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('records.index', compact('records'));
    }

    /**
     * Đề xuất mã hồ sơ tiếp theo: 001, 002, 003...
     */
    private function generateRecordCode(): string
    {
        $codes = Record::pluck('record_code');

        $maxNumber = 0;

        foreach ($codes as $code) {
            if (preg_match('/^\d+$/', $code)) {
                $maxNumber = max($maxNumber, (int) $code);
            }
        }

        return str_pad($maxNumber + 1, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Lấy danh mục cấp cuối
     */
    private function getLeafCategories()
    {
        return Category::whereDoesntHave('children')
            ->orderBy('category_code')
            ->get();
    }

    /**
     * Hiển thị form tạo hồ sơ
     */
    public function create()
    {
        $recordCode = $this->generateRecordCode();

        $categories = $this->getLeafCategories();

        $documents = Document::whereNull('record_id')
            ->orderByDesc('uploaded_at')
            ->get();

        return view('records.create', compact(
            'recordCode',
            'categories',
            'documents'
        ));
    }

    /**
     * Lưu hồ sơ mới và liên kết tài liệu
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'record_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('records', 'record_code'),
            ],
            'record_name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,category_id'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'term_period' => ['nullable', 'string', 'max:100'],
            'retention_period' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
            'document_ids' => ['nullable', 'array'],
            'document_ids.*' => [
                'required',
                'string',
                'distinct',
                'exists:documents,document_id',
            ],
        ], [
            'record_code.required' => 'Vui lòng nhập mã hồ sơ.',
            'record_code.unique' => 'Mã hồ sơ này đã tồn tại. Vui lòng chọn mã khác.',
            'record_name.required' => 'Vui lòng nhập tiêu đề hồ sơ.',
            'category_id.required' => 'Vui lòng chọn mã cấu trúc.',
            'category_id.exists' => 'Mã cấu trúc không hợp lệ.',
            'end_date.after_or_equal' => 'Thời gian kết thúc không được trước thời gian bắt đầu.',
            'document_ids.*.distinct' => 'Tài liệu bị chọn trùng.',
        ]);

        $category = Category::findOrFail($validated['category_id']);

        if ($category->children()->exists()) {
            return back()
                ->withErrors([
                    'category_id' => 'Vui lòng chọn mã cấu trúc ở cấp cuối.',
                ])
                ->withInput();
        }

        try {
            DB::transaction(function () use ($validated) {
                $documentIds = $validated['document_ids'] ?? [];

                if (!empty($documentIds)) {
                    $availableCount = Document::whereIn('document_id', $documentIds)
                        ->whereNull('record_id')
                        ->lockForUpdate()
                        ->count();

                    if ($availableCount !== count($documentIds)) {
                        throw new \RuntimeException(
                            'Một hoặc nhiều tài liệu đã được đưa vào hồ sơ khác. Vui lòng tải lại trang.'
                        );
                    }
                }

                $record = Record::create([
                    'record_id' => 'REC_' . Str::upper(Str::random(15)),
                    'record_code' => trim($validated['record_code']),
                    'record_name' => $validated['record_name'],
                    'category_id' => $validated['category_id'],
                    'start_date' => $validated['start_date'] ?? null,
                    'end_date' => $validated['end_date'] ?? null,
                    'term_period' => $validated['term_period'] ?? null,
                    'retention_period' => $validated['retention_period'] ?? null,
                    'description' => $validated['description'] ?? null,
                    'notes' => $validated['notes'] ?? null,
                    'status' => 'active',
                    'user_id' => auth()->user()->user_id,
                ]);

                // Ghi lịch sử tạo hồ sơ
                ActivityLogger::log(
                    'create',
                    'record',
                    $record->record_id,
                    $record->record_name,
                    null,
                    $record->toArray()
                );

                // Liên kết tài liệu vào hồ sơ
                if (!empty($documentIds)) {
                    Document::whereIn('document_id', $documentIds)
                        ->whereNull('record_id')
                        ->update([
                            'record_id' => $record->record_id,
                        ]);
                }
            });

            return redirect()
                ->route('records.index')
                ->with('success', 'Tạo hồ sơ thành công!');

        } catch (\RuntimeException $e) {
            return back()
                ->withErrors(['document_ids' => $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Hiển thị form chỉnh sửa hồ sơ
     */
    public function edit($id)
    {
        $record = Record::with([
            'category',
            'documents.category',
        ])->findOrFail($id);

        $categories = $this->getLeafCategories();

        // Chỉ lấy tài liệu chưa thuộc hồ sơ nào để bổ sung
        $documents = Document::whereNull('record_id')
            ->orderByDesc('uploaded_at')
            ->get();

        return view('records.edit', compact(
            'record',
            'categories',
            'documents'
        ));
    }

    /**
     * Cập nhật thông tin hồ sơ và bổ sung tài liệu
     */
    public function update(Request $request, $id)
    {
        $record = Record::findOrFail($id);

        // Lưu thông tin cũ trước khi cập nhật
        $oldValues = $record->only([
            'record_code',
            'record_name',
            'category_id',
            'start_date',
            'end_date',
            'term_period',
            'retention_period',
            'description',
            'notes',
            'status',
        ]);

        $validated = $request->validate([
            'record_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('records', 'record_code')
                    ->ignore($record->record_id, 'record_id'),
            ],
            'record_name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,category_id'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'term_period' => ['nullable', 'string', 'max:100'],
            'retention_period' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
            'document_ids' => ['nullable', 'array'],
            'document_ids.*' => [
                'required',
                'string',
                'distinct',
                'exists:documents,document_id',
            ],
        ], [
            'record_code.required' => 'Vui lòng nhập mã hồ sơ.',
            'record_code.unique' => 'Mã hồ sơ này đã tồn tại.',
            'record_name.required' => 'Vui lòng nhập tiêu đề hồ sơ.',
            'category_id.required' => 'Vui lòng chọn mã cấu trúc.',
            'category_id.exists' => 'Mã cấu trúc không hợp lệ.',
            'end_date.after_or_equal' => 'Thời gian kết thúc không được trước thời gian bắt đầu.',
            'document_ids.*.distinct' => 'Tài liệu bị chọn trùng.',
        ]);

        $category = Category::findOrFail($validated['category_id']);

        if ($category->children()->exists()) {
            return back()
                ->withErrors([
                    'category_id' => 'Vui lòng chọn mã cấu trúc ở cấp cuối.',
                ])
                ->withInput();
        }

        try {
            DB::transaction(function () use ($validated, $record, $oldValues) {
                $documentIds = $validated['document_ids'] ?? [];

                // Chỉ bổ sung tài liệu chưa thuộc hồ sơ nào.
                // Không gỡ các tài liệu đã có trong hồ sơ.
                if (!empty($documentIds)) {
                    $availableCount = Document::whereIn('document_id', $documentIds)
                        ->whereNull('record_id')
                        ->lockForUpdate()
                        ->count();

                    if ($availableCount !== count($documentIds)) {
                        throw new \RuntimeException(
                            'Một hoặc nhiều tài liệu đã được đưa vào hồ sơ khác. Vui lòng tải lại trang.'
                        );
                    }
                }

                $record->record_code = trim($validated['record_code']);
                $record->record_name = $validated['record_name'];
                $record->category_id = $validated['category_id'];
                $record->start_date = $validated['start_date'] ?? null;
                $record->end_date = $validated['end_date'] ?? null;
                $record->term_period = $validated['term_period'] ?? null;
                $record->retention_period = $validated['retention_period'] ?? null;
                $record->description = $validated['description'] ?? null;
                $record->notes = $validated['notes'] ?? null;

                $record->save();

                // Ghi lịch sử cập nhật hồ sơ
                ActivityLogger::log(
                    'update',
                    'record',
                    $record->record_id,
                    $record->record_name,
                    $oldValues,
                    $record->fresh()->only([
                        'record_code',
                        'record_name',
                        'category_id',
                        'start_date',
                        'end_date',
                        'term_period',
                        'retention_period',
                        'description',
                        'notes',
                        'status',
                    ])
                );

                // Liên kết thêm tài liệu mới
                if (!empty($documentIds)) {
                    Document::whereIn('document_id', $documentIds)
                        ->whereNull('record_id')
                        ->update([
                            'record_id' => $record->record_id,
                        ]);
                }
            });

            return redirect()
                ->route('records.show', $record->record_id)
                ->with('success', 'Cập nhật hồ sơ thành công!');

        } catch (\RuntimeException $e) {
            return back()
                ->withErrors(['document_ids' => $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Chi tiết hồ sơ
     */
    public function show($id)
    {
        $record = Record::with([
            'user',
            'category',
            'documents.category',
        ])->findOrFail($id);

        return view('records.show', compact('record'));
    }


    /**
     * Xóa hồ sơ
     */
    public function destroy($id)
    {
        try {
            DB::transaction(function () use ($id) {

                // Khóa hồ sơ trong quá trình xử lý
                $record = Record::where('record_id', $id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Không cho xóa nếu hồ sơ vẫn còn tài liệu
                if ($record->documents()->exists()) {
                    throw new \RuntimeException(
                        'Không thể xóa hồ sơ vì vẫn còn tài liệu bên trong. Vui lòng xử lý các tài liệu trước.'
                    );
                }

                // Lưu thông tin hồ sơ trước khi xóa để ghi lịch sử
                $oldValues = $record->only([
                    'record_id',
                    'record_code',
                    'record_name',
                    'record_type',
                    'category_id',
                    'start_date',
                    'end_date',
                    'term_period',
                    'retention_period',
                    'description',
                    'notes',
                    'status',
                    'user_id',
                ]);

                // Ghi lịch sử xóa
                ActivityLogger::log(
                    'delete',
                    'record',
                    $record->record_id,
                    $record->record_name,
                    $oldValues,
                    null
                );

                // Xóa hồ sơ
                $record->delete();
            });

            return redirect()
                ->route('records.index')
                ->with('success', 'Xóa hồ sơ thành công!');

        } catch (\RuntimeException $e) {
            return redirect()
                ->route('records.index')
                ->with('error', $e->getMessage());
        }
    }

}
