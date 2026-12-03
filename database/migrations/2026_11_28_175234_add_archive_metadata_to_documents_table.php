<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->string('document_number', 100)->nullable()
                ->comment('Số hiệu văn bản');

            $table->string('document_type', 100)->nullable()
                ->comment('Loại tài liệu');

            $table->string('issuing_authority', 255)->nullable()
                ->comment('Cơ quan ban hành');

            $table->date('issue_date')->nullable()
                ->comment('Ngày ban hành');

            $table->string('term_period', 100)->nullable()
                ->comment('Nhiệm kỳ');

            $table->text('summary')->nullable()
                ->comment('Nội dung trích yếu');

            $table->text('notes')->nullable()
                ->comment('Ghi chú');
        });
    }

    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->dropColumn([
                'document_number',
                'document_type',
                'issuing_authority',
                'issue_date',
                'term_period',
                'summary',
                'notes',
            ]);
        });
    }
};
