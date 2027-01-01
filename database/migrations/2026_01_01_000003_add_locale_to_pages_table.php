<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            $table->string('locale', 5)->default('es')->after('slug');
            $table->string('translation_group')->nullable()->after('locale');
            $table->index(['locale', 'status']);
        });
    }

    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            $table->dropIndex(['locale', 'status']);
            $table->dropColumn(['locale', 'translation_group']);
        });
    }
};

