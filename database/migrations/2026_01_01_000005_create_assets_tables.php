<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('asset_categories')) {
            Schema::create('asset_categories', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('code', 20)->unique();
                $table->text('description')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('assets')) {
            Schema::create('assets', function (Blueprint $table) {
                $table->id();
                $table->string('asset_code', 30)->unique();
                $table->string('qr_token', 64)->unique();
                $table->string('name');
                $table->foreignId('asset_category_id')->constrained()->restrictOnDelete();
                $table->string('serial_number', 80)->nullable();
                $table->unsignedInteger('quantity')->default(1);
                $table->date('purchase_date')->nullable();
                $table->decimal('purchase_cost', 12, 2)->default(0);
                $table->enum('condition', ['new', 'good', 'fair', 'poor', 'damaged'])->default('good');
                $table->enum('status', ['available', 'assigned', 'maintenance', 'retired'])->default('available')->index();
                $table->string('current_location')->nullable();
                $table->foreignId('assigned_employee_id')->nullable()->constrained('employees')->nullOnDelete();
                $table->text('description')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('asset_movements')) {
            Schema::create('asset_movements', function (Blueprint $table) {
                $table->id();
                $table->foreignId('asset_id')->constrained()->cascadeOnDelete();
                $table->enum('movement_type', ['assign', 'transfer', 'return', 'maintenance', 'audit'])->index();
                $table->string('from_location')->nullable();
                $table->string('to_location')->nullable();
                $table->foreignId('from_employee_id')->nullable()->constrained('employees')->nullOnDelete();
                $table->foreignId('to_employee_id')->nullable()->constrained('employees')->nullOnDelete();
                $table->string('condition_at_movement', 30)->nullable();
                $table->text('notes')->nullable();
                $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('moved_at')->useCurrent();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('asset_movements');
        Schema::dropIfExists('assets');
        Schema::dropIfExists('asset_categories');
    }
};
