<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('asset_transfers', function (Blueprint $table) {
            $table->id();
            $table->integer('asset_id');
            $table->integer('from_location_id')->nullable();
            $table->integer('to_location_id')->nullable();
            $table->integer('from_department_id')->nullable();
            $table->integer('to_department_id')->nullable();
            $table->date('transfer_date');
            $table->text('transfer_reason')->nullable();
            $table->integer('approved_by')->nullable(); // FK ke users
            $table->timestamp('approval_date')->nullable();
            $table->string('transfer_document')->nullable(); // path/URL
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asset_transfers');
    }
};