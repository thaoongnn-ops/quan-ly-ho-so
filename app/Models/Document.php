<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Document extends Model
{
    protected $table = 'documents';

    protected $primaryKey = 'document_id';

    public $incrementing = false;

    protected $keyType = 'string';

    // Bảng documents sử dụng uploaded_at thay cho created_at
    const CREATED_AT = 'uploaded_at';

    // Không sử dụng updated_at
    const UPDATED_AT = null;

    protected $fillable = [
        'document_id',
        'user_id',
        'category_id',
        'record_id',
        'document_name',
        'document_number',
        'document_type',
        'issuing_authority',
        'issue_date',
        'term_period',
        'summary',
        'file_path',
        'source_url',
        'file_type',
        'extracted_content',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'issue_date' => 'date',
            'uploaded_at' => 'datetime',
        ];
    }

    // Danh mục phân loại tài liệu
    public function category(): BelongsTo
    {
        return $this->belongsTo(
            Category::class,
            'category_id',
            'category_id'
        );
    }

    // Người tải lên tài liệu
    public function user(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'user_id',
            'user_id'
        );
    }

    // Hồ sơ chứa tài liệu
    public function record(): BelongsTo
    {
        return $this->belongsTo(
            Record::class,
            'record_id',
            'record_id'
        );
    }
}
