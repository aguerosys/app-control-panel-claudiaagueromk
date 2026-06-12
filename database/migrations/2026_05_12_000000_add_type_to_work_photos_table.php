<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('work_photos', function (Blueprint $table) {
            $table->string('type', 20)->default('work')->after('image_path');
            $table->index(['is_active', 'type', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::table('work_photos', function (Blueprint $table) {
            $table->dropIndex(['is_active', 'type', 'sort_order']);
            $table->dropColumn('type');
        });
    }
};
