<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenance_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained('assets')->cascadeOnDelete();
            $table->string('schedule_type'); // daily, weekly, monthly, quarterly, semi-annual, annual
            $table->date('next_maintenance_date');
            $table->integer('frequency_value'); // e.g., 30 days, 90 days, 365 days
            $table->string('frequency_unit'); // days, weeks, months, years
            $table->string('maintenance_type'); // preventive, corrective, emergency, calibration
            $table->text('description')->nullable();
            $table->string('assigned_to')->nullable(); // user/team/vendor
            $table->decimal('estimated_hours', 8, 2)->nullable();
            $table->decimal('estimated_cost', 12, 2)->nullable();
            $table->string('status')->default('active'); // active, paused, completed, cancelled
            $table->text('notes')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenance_schedules');
    }
};