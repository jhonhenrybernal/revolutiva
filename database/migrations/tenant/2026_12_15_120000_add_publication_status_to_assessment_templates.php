<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('assessment_templates', function (Blueprint $table): void {
            $table->string('status', 20)->default('draft')->index();
        });
    }

    public function down(): void
    {
        Schema::table('assessment_templates', function (Blueprint $table): void {
            $table->dropIndex(['status']);
            $table->dropColumn('status');
        });
    }
};
