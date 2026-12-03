<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('records', function (Blueprint $table) {
            $table->string('category_id', 20)
                ->nullable()
                ->after('record_type');

            $table->string('retention_period', 100)
                ->nullable()
                ->after('end_date');

            $table->text('notes')
                ->nullable()
                ->after('description');

            $table->foreign('category_id')
                ->references('category_id')
                ->on('categories')
                ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('records', function (Blueprint $table) {
            $table->dropForeign(['category_id']);

            $table->dropColumn([
                'category_id',
                'retention_period',
                'notes',
            ]);
        });
    }
};