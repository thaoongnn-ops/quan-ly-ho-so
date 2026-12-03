<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\RecordController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\UserController;

// Trang đăng nhập
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

// Đăng xuất
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Khu vực cần đăng nhập
Route::middleware('auth')->group(function () {

    // ========================================
    // DASHBOARD
    // ========================================

    Route::get('/dashboard', function () {

        $totalDocuments = DB::table('documents')->count();
        $totalCategories = DB::table('categories')->count();
        $totalResults = DB::table('classification_results')->count();
        $totalUsers = DB::table('users')->count();

        $recentDocuments = DB::table('documents')
            ->leftJoin(
                'categories',
                'documents.category_id',
                '=',
                'categories.category_id'
            )
            ->select(
                'documents.document_id',
                'documents.document_name',
                'documents.document_number',
                'documents.document_type',
                'documents.issuing_authority',
                'documents.issue_date',
                'documents.file_type',
                'categories.category_code',
                'categories.category_name'
            )
            ->orderByDesc('documents.uploaded_at')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'totalDocuments',
            'totalCategories',
            'totalResults',
            'totalUsers',
            'recentDocuments'
        ));

    })->name('dashboard');


    // ========================================
    // QUẢN LÝ TÀI LIỆU
    // Cả 3 vai trò được xem, thêm, sửa
    // ========================================

    Route::get('/documents', [DocumentController::class, 'index'])
        ->name('documents.index');

    Route::get('/documents/create', [DocumentController::class, 'create'])
        ->name('documents.create');

    Route::post('/documents', [DocumentController::class, 'store'])
        ->name('documents.store');

    Route::get('/documents/{id}/edit', [DocumentController::class, 'edit'])
        ->name('documents.edit');

    Route::put('/documents/{id}', [DocumentController::class, 'update'])
        ->name('documents.update');

    Route::get('/documents/{id}/download', [DocumentController::class, 'download'])
        ->name('documents.download');

    Route::get('/documents/{id}/preview', [DocumentController::class, 'preview'])
        ->name('documents.preview');

    Route::get('/documents/{id}', [DocumentController::class, 'show'])
        ->name('documents.show');

    // Chỉ quản trị viên và quản lý tài liệu được xóa
    Route::middleware('role:administrator,archive_manager')->group(function () {

        Route::delete('/documents/{id}', [DocumentController::class, 'destroy'])
            ->name('documents.destroy');

    });


    // ========================================
    // QUẢN LÝ HỒ SƠ
    // Cả 3 vai trò được xem, thêm, sửa
    // ========================================

    Route::get('/records', [RecordController::class, 'index'])
        ->name('records.index');

    Route::get('/records/create', [RecordController::class, 'create'])
        ->name('records.create');

    Route::post('/records', [RecordController::class, 'store'])
        ->name('records.store');

    Route::get('/records/{id}/edit', [RecordController::class, 'edit'])
        ->name('records.edit');

    Route::put('/records/{id}', [RecordController::class, 'update'])
        ->name('records.update');

    Route::get('/records/{id}', [RecordController::class, 'show'])
        ->name('records.show');

    // Chỉ quản trị viên và quản lý tài liệu được xóa
    Route::middleware('role:administrator,archive_manager')->group(function () {

        Route::delete('/records/{id}', [RecordController::class, 'destroy'])
            ->name('records.destroy');

    });


    // ========================================
    // DANH MỤC HỒ SƠ
    // Cả 3 vai trò được xem
    // ========================================

    Route::get('/categories', [CategoryController::class, 'index'])
        ->name('categories.index');


    // ========================================
    // LỊCH SỬ CẬP NHẬT
    // Chỉ quản trị viên và quản lý tài liệu
    // ========================================

    Route::middleware('role:administrator,archive_manager')->group(function () {

        Route::get('/activity-logs', [ActivityLogController::class, 'index'])
            ->name('activity-logs.index');

    });


    // ========================================
    // QUẢN LÝ NGƯỜI DÙNG
    // Chỉ quản trị viên
    // ========================================

    Route::middleware('admin')->group(function () {

        Route::get('/users', [UserController::class, 'index'])
            ->name('users.index');

        Route::get('/users/create', [UserController::class, 'create'])
            ->name('users.create');

        Route::post('/users', [UserController::class, 'store'])
            ->name('users.store');

        Route::get('/users/{id}/edit', [UserController::class, 'edit'])
            ->name('users.edit');

        Route::put('/users/{id}', [UserController::class, 'update'])
            ->name('users.update');

        Route::patch('/users/{id}/status', [UserController::class, 'toggleStatus'])
            ->name('users.toggle-status');

    });

});


// Trang chủ chuyển đến đăng nhập
Route::get('/', function () {
    return redirect()->route('login');
});
