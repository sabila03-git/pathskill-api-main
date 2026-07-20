<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lessons', function (Blueprint $table) {
            // Penjelasan konsep (bisa panjang, boleh markdown)
            $table->longText('explanation')->nullable()->after('title');

            // Contoh penerapan konsep (kode, kasus nyata, dsb)
            $table->longText('example')->nullable()->after('explanation');

            // Fungsi/kegunaan konsep ini di dunia kerja industri
            $table->text('function_context')->nullable()->after('example');
        });
    }

    public function down(): void
    {
        Schema::table('lessons', function (Blueprint $table) {
            $table->dropColumn(['explanation', 'example', 'function_context']);
        });
    }
};