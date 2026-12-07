<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assessment_templates', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 160);
            $table->json('form_data');
            $table->string('source_template_key', 100)->nullable();
            $table->foreignId('source_template_id')->nullable()->constrained('assessment_templates')->nullOnDelete();
            $table->string('source_template_name', 160)->nullable();
            $table->unsignedBigInteger('created_by');
            $table->timestamps();

            $table->index(['created_by', 'updated_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assessment_templates');
    }
};
