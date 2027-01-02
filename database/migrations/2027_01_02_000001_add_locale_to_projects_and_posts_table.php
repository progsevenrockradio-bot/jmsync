<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->string('locale', 5)->default('es')->after('slug');
            $table->string('translation_group')->nullable()->after('locale');
            $table->index(['locale', 'published']);
        });

        Schema::table('posts', function (Blueprint $table) {
            $table->string('locale', 5)->default('es')->after('slug');
            $table->string('translation_group')->nullable()->after('locale');
            $table->index(['locale', 'published']);
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropIndex(['locale', 'published']);
            $table->dropColumn(['locale', 'translation_group']);
        });

        Schema::table('posts', function (Blueprint $table) {
            $table->dropIndex(['locale', 'published']);
            $table->dropColumn(['locale', 'translation_group']);
        });
    }
};

