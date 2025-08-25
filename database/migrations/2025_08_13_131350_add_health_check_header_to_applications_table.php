<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->string('health_check_header_name')->nullable();
            $table->enum('health_check_header_value_source', ['environment', 'custom'])->default('environment');
            $table->string('health_check_header_value')->nullable()->after('health_check_header_value_source');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->dropColumn('health_check_header_name');
            $table->dropColumn('health_check_header_value_source');
            $table->dropColumn('health_check_header_value');
        });
    }
};
