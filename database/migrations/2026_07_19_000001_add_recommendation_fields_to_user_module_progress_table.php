<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_module_progress', function (Blueprint $table) {
            $table->unsignedInteger('recommended_order')->nullable()->after('percentage');
            $table->text('recommended_reason')->nullable()->after('recommended_order');
        });
    }

    public function down(): void
    {
        Schema::table('user_module_progress', function (Blueprint $table) {
            $table->dropColumn(['recommended_order', 'recommended_reason']);
        });
    }
};