<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('buildings')) {
            Schema::create('buildings', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('code', 20)->unique();
                $table->string('address')->nullable();
                $table->text('description')->nullable();
                $table->unsignedInteger('total_floors')->default(1);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('floors')) {
            Schema::create('floors', function (Blueprint $table) {
                $table->id();
                $table->foreignId('building_id')->constrained()->cascadeOnDelete();
                $table->string('name');
                $table->integer('floor_number');
                $table->text('description')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('rooms')) {
            Schema::create('rooms', function (Blueprint $table) {
                $table->id();
                $table->foreignId('building_id')->constrained()->cascadeOnDelete();
                $table->foreignId('floor_id')->constrained()->cascadeOnDelete();
                $table->string('room_number', 30)->unique();
                $table->string('name');
                $table->enum('room_type', ['single', 'double', 'twin', 'dormitory', 'suite', 'executive'])->default('single');
                $table->unsignedInteger('capacity')->default(1);
                $table->decimal('price_per_night', 10, 2)->default(0);
                $table->enum('status', ['available', 'reserved', 'occupied', 'checkout', 'cleaning', 'maintenance', 'out_of_service'])->default('available')->index();
                $table->json('amenities')->nullable();
                $table->text('description')->nullable();
                $table->string('image_path')->nullable();
                $table->boolean('is_published')->default(true);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('beds')) {
            Schema::create('beds', function (Blueprint $table) {
                $table->id();
                $table->foreignId('room_id')->constrained()->cascadeOnDelete();
                $table->string('bed_number', 30);
                $table->enum('status', ['available', 'reserved', 'occupied', 'maintenance'])->default('available')->index();
                $table->text('notes')->nullable();
                $table->timestamps();
                $table->unique(['room_id', 'bed_number']);
            });
        }

        if (! Schema::hasTable('guests')) {
            Schema::create('guests', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                $table->string('guest_code', 30)->unique();
                $table->string('full_name');
                $table->string('email')->nullable()->index();
                $table->string('phone', 30)->nullable();
                $table->string('organization')->nullable();
                $table->string('nationality', 60)->default('Ethiopian');
                $table->string('id_type', 40)->nullable();
                $table->string('id_number', 60)->nullable();
                $table->string('id_front_path')->nullable();
                $table->string('id_back_path')->nullable();
                $table->enum('status', ['active', 'vip', 'blacklisted'])->default('active');
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('reservations')) {
            Schema::create('reservations', function (Blueprint $table) {
                $table->id();
                $table->string('booking_reference', 30)->unique();
                $table->string('qr_token', 64)->unique();
                $table->foreignId('guest_id')->constrained()->cascadeOnDelete();
                $table->foreignId('room_id')->constrained()->cascadeOnDelete();
                $table->foreignId('bed_id')->nullable()->constrained()->nullOnDelete();
                $table->enum('booking_type', ['online', 'individual', 'group', 'walk_in', 'staff'])->default('online');
                $table->date('check_in_date')->index();
                $table->date('check_out_date')->index();
                $table->unsignedInteger('guests_count')->default(1);
                $table->decimal('total_amount', 12, 2)->default(0);
                $table->decimal('paid_amount', 12, 2)->default(0);
                $table->enum('status', ['pending', 'confirmed', 'checked_in', 'checked_out', 'cancelled', 'waitlisted'])->default('pending')->index();
                $table->text('special_requests')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('checked_in_at')->nullable();
                $table->foreignId('checked_in_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('checked_out_at')->nullable();
                $table->foreignId('checked_out_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('qr_scanned_at')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('cleaning_tasks')) {
            Schema::create('cleaning_tasks', function (Blueprint $table) {
                $table->id();
                $table->foreignId('room_id')->constrained()->cascadeOnDelete();
                $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('requested_by')->nullable()->constrained('users')->nullOnDelete();
                $table->enum('priority', ['low', 'normal', 'high', 'urgent'])->default('normal')->index();
                $table->enum('status', ['pending', 'in_progress', 'completed', 'verified'])->default('pending')->index();
                $table->text('notes')->nullable();
                $table->timestamp('started_at')->nullable();
                $table->timestamp('completed_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('cleaning_tasks');
        Schema::dropIfExists('reservations');
        Schema::dropIfExists('guests');
        Schema::dropIfExists('beds');
        Schema::dropIfExists('rooms');
        Schema::dropIfExists('floors');
        Schema::dropIfExists('buildings');
    }
};
