<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenance_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained('assets')->cascadeOnDelete();
            $table->foreignId('maintenance_schedule_id')->nullable()->constrained('maintenance_schedules')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('vendor_name')->nullable();
            $table->date('maintenance_date');
            $table->string('maintenance_type'); // preventive, corrective, emergency, calibration, inspection
            $table->string('status')->default('scheduled'); // scheduled, in_progress, completed, cancelled, postponed
            $table->text('work_description');
            $table->text('action_taken')->nullable();
            $table->text('parts_used')->nullable();
            $table->decimal('actual_hours', 8, 2)->nullable();
            $table->decimal('actual_cost', 12, 2)->nullable();
            $table->string('technician_name')->nullable();
            $table->string('technician_contact')->nullable();
            $table->date('next_suggested_date')->nullable();
            $table->json('photos')->nullable();
            $table->json('documents')->nullable();
            $table->text('notes')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenance_logs');
    }
};