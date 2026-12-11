<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('organization_registration_requests', function (Blueprint $table): void {
            $table->id();
            $table->string('organization_name', 160);
            $table->string('owner_name', 160);
            $table->string('email')->unique();
            $table->string('status', 32)->default('pending_email_verification')->index();
            $table->timestamp('email_verified_at')->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('organization_id')->nullable()->index();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('organization_registration_requests');
    }
};
