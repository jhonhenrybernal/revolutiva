<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('convocations', function (Blueprint $table): void {
            $table->id();
            $table->string('title', 180);
            $table->string('public_slug', 190)->unique();
            $table->text('description');
            $table->string('area', 120)->nullable();
            $table->string('location', 180)->nullable();
            $table->string('work_mode', 40)->nullable();
            $table->string('contract_type', 80)->nullable();
            $table->string('seniority', 80)->nullable();
            $table->text('requirements')->nullable();
            $table->string('status', 20)->default('draft')->index();
            $table->timestamp('opens_at')->nullable();
            $table->timestamp('closes_at')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->timestamps();
        });

        Schema::create('convocation_assessments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('convocation_id')->constrained()->cascadeOnDelete();
            $table->string('name', 160);
            $table->json('form_data');
            $table->string('source_template_key', 100)->nullable();
            $table->unsignedBigInteger('source_template_id')->nullable();
            $table->string('source_template_name', 160)->nullable();
            $table->unsignedSmallInteger('position')->default(1);
            $table->timestamps();
            $table->unique(['convocation_id', 'position']);
        });

        Schema::create('applications', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('candidate_id')->constrained()->cascadeOnDelete();
            $table->foreignId('convocation_id')->constrained()->cascadeOnDelete();
            $table->string('status', 30)->default('in_progress')->index();
            $table->string('source', 40)->default('public_link');
            $table->timestamp('applied_at')->useCurrent();
            $table->timestamp('consented_at')->nullable();
            $table->timestamps();
            $table->unique(['candidate_id', 'convocation_id']);
        });

        Schema::create('assessment_assignments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('application_id')->constrained()->cascadeOnDelete();
            $table->foreignId('convocation_assessment_id')->constrained()->cascadeOnDelete();
            $table->string('status', 30)->default('pending')->index();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();
            $table->unique(['application_id', 'convocation_assessment_id'], 'assessment_assignment_unique');
        });

        Schema::create('assessment_attempts', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('assessment_assignment_id')->constrained()->cascadeOnDelete();
            $table->string('status', 30)->default('in_progress');
            $table->timestamp('started_at')->useCurrent();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();
            $table->index(['assessment_assignment_id', 'status']);
        });

        Schema::create('assessment_responses', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('assessment_attempt_id')->constrained()->cascadeOnDelete();
            $table->string('field_name', 190);
            $table->json('response')->nullable();
            $table->timestamps();
            $table->unique(['assessment_attempt_id', 'field_name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assessment_responses');
        Schema::dropIfExists('assessment_attempts');
        Schema::dropIfExists('assessment_assignments');
        Schema::dropIfExists('applications');
        Schema::dropIfExists('convocation_assessments');
        Schema::dropIfExists('convocations');
    }
};
