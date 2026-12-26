<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('notes') || Schema::hasColumn('notes', 'summary')) {
            return;
        }

        Schema::table('notes', function (Blueprint $table) {
            $table->json('summary')->nullable()->after('page_count');
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('notes') || ! Schema::hasColumn('notes', 'summary')) {
            return;
        }

        Schema::table('notes', function (Blueprint $table) {
            $table->dropColumn('summary');
        });
    }
};
