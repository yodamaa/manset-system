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
        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            $table->string('asset_code')->unique();
            $table->string('name');
            $table->integer('category_id')->nullable();
            $table->integer('location_id')->nullable();
            $table->integer('department_id')->nullable();
            $table->string('brand_manufacturer')->nullable();
            $table->string('model_type')->nullable();
            $table->string('serial_number')->unique()->nullable();
            $table->date('purchase_date')->nullable();
            $table->decimal('purchase_price', 12, 2)->default(0.00);
            $table->string('supplier')->nullable();
            $table->integer('warranty_period')->nullable(); // in months
            $table->date('warranty_expiry_date')->nullable();
            $table->enum('condition', ['new', 'good', 'fair', 'poor', 'damaged'])->default('good');
            $table->enum('status', ['available', 'assigned', 'under_maintenance', 'retired'])->default('available');
            $table->text('description')->nullable();
            $table->json('photos')->nullable();
            $table->json('attachments')->nullable(); // invoice, warranty docs, manuals
            
            // assignment fields
            $table->integer('user_id')->nullable(); // assigned employee
            $table->timestamp('assigned_at')->nullable();
            $table->date('expected_return_date')->nullable();
            $table->enum('condition_at_assignment', ['new', 'good', 'fair', 'poor', 'damaged'])->nullable();
            $table->text('assignment_notes')->nullable();
            
            // depreciation fields
            $table->enum('depreciation_method', ['straight_line', 'declining_balance'])->nullable();
            $table->decimal('salvage_value', 12, 2)->default(0.00);
            $table->decimal('book_value', 12, 2)->default(0.00);
            $table->decimal('initial_value', 12, 2)->default(0.00);
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};