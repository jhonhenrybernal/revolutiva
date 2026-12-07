<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('candidate_registrations', function (Blueprint $table): void {
            $table->foreignId('candidate_id')->unique()->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('user_id')->unique();
            $table->timestamp('consented_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('candidate_registrations');
    }
};
