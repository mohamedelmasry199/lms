<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('pdf_materials', 'description')) {
            Schema::table('pdf_materials', function (Blueprint $table) {
                $table->text('description')->nullable()->after('title');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('pdf_materials', 'description')) {
            Schema::table('pdf_materials', function (Blueprint $table) {
                $table->dropColumn('description');
            });
        }
    }
};
