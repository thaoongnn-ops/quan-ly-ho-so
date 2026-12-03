<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Tên bảng
    protected $table = 'users';

    // Khóa chính
    protected $primaryKey = 'user_id';

    // Khóa chính dạng chuỗi, không tự tăng
    public $incrementing = false;

    protected $keyType = 'string';

    // Bảng hiện tại không có updated_at
    public $timestamps = false;

    // Các trường được phép thêm/cập nhật
    protected $fillable = [
        'user_id',
        'role_id',
        'full_name',
        'email',
        'password',
        'status',
    ];

    // Không hiển thị mật khẩu
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id', 'role_id');
    }
}
