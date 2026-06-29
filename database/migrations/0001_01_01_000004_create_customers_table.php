<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('owner_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('full_name')->index();
            $table->string('mobile', 30)->nullable()->unique();
            $table->string('phone', 30)->nullable();
            $table->string('email')->nullable()->index();
            $table->string('company_name')->nullable()->index();
            $table->string('job_title')->nullable();
            $table->string('city')->nullable()->index();
            $table->string('province')->nullable()->index();
            $table->text('address')->nullable();
            $table->string('source')->nullable()->index();
            $table->string('status')->default('active')->index();
            $table->string('importance')->default('medium')->index();
            $table->text('description')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('last_contacted_at')->nullable()->index();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'importance']);
            $table->index(['owner_id', 'status']);
            $table->index(['created_at', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
