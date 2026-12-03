<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->bigIncrements('log_id');

            // Người thực hiện thao tác
            $table->string('user_id', 20)->nullable();

            // Thông tin thao tác
            $table->string('action', 50);
            // create, update, delete

            $table->string('object_type', 50);
            // record, document

            $table->string('object_id', 20)->nullable();
            $table->string('object_name', 255)->nullable();

            // Dữ liệu trước và sau khi thay đổi
            $table->longText('old_values')->nullable();
            $table->longText('new_values')->nullable();

            // Thời gian ghi nhận
            $table->timestamp('created_at')->useCurrent();

            $table->index('user_id');
            $table->index(['object_type', 'object_id']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
