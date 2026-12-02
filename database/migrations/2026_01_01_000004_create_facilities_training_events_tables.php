<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('facilities')) {
            Schema::create('facilities', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('code', 30)->unique();
                $table->enum('type', ['training_room', 'meeting_room', 'auditorium', 'hall'])->default('meeting_room')->index();
                $table->foreignId('building_id')->nullable()->constrained()->nullOnDelete();
                $table->unsignedInteger('capacity')->default(10);
                $table->decimal('hourly_rate', 10, 2)->default(0);
                $table->decimal('daily_rate', 10, 2)->default(0);
                $table->json('equipment')->nullable();
                $table->enum('status', ['available', 'maintenance', 'unavailable'])->default('available')->index();
                $table->text('description')->nullable();
                $table->string('image_path')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('facility_bookings')) {
            Schema::create('facility_bookings', function (Blueprint $table) {
                $table->id();
                $table->foreignId('facility_id')->constrained()->cascadeOnDelete();
                $table->string('booking_reference', 30)->unique();
                $table->string('title');
                $table->text('purpose')->nullable();
                $table->string('organizer_name');
                $table->foreignId('organizer_user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->dateTime('start_datetime')->index();
                $table->dateTime('end_datetime')->index();
                $table->unsignedInteger('participants_count')->default(1);
                $table->string('setup_type', 60)->nullable();
                $table->json('equipment_needed')->nullable();
                $table->text('agenda')->nullable();
                $table->boolean('is_recurring')->default(false);
                $table->string('recurrence_pattern', 40)->nullable();
                $table->enum('status', ['pending', 'approved', 'rejected', 'cancelled', 'completed'])->default('pending')->index();
                $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('training_programs')) {
            Schema::create('training_programs', function (Blueprint $table) {
                $table->id();
                $table->string('code', 30)->unique();
                $table->string('title');
                $table->string('category', 80)->index();
                $table->text('description')->nullable();
                $table->text('objectives')->nullable();
                $table->foreignId('trainer_id')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('facility_id')->nullable()->constrained()->nullOnDelete();
                $table->date('start_date')->index();
                $table->date('end_date')->index();
                $table->string('schedule_details')->nullable();
                $table->unsignedInteger('max_participants')->default(30);
                $table->decimal('fee', 10, 2)->default(0);
                $table->enum('status', ['upcoming', 'active', 'completed', 'cancelled'])->default('upcoming')->index();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('training_participants')) {
            Schema::create('training_participants', function (Blueprint $table) {
                $table->id();
                $table->foreignId('training_program_id')->constrained()->cascadeOnDelete();
                $table->foreignId('employee_id')->nullable()->constrained()->nullOnDelete();
                $table->foreignId('guest_id')->nullable()->constrained()->nullOnDelete();
                $table->string('participant_name');
                $table->string('participant_email')->nullable();
                $table->string('participant_phone', 30)->nullable();
                $table->string('organization')->nullable();
                $table->enum('attendance_status', ['registered', 'attended', 'absent', 'completed'])->default('registered');
                $table->boolean('certificate_issued')->default(false);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('events')) {
            Schema::create('events', function (Blueprint $table) {
                $table->id();
                $table->string('code', 30)->unique();
                $table->string('title');
                $table->string('category', 80)->nullable();
                $table->text('description')->nullable();
                $table->string('organizer_name');
                $table->foreignId('organizer_id')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('facility_id')->nullable()->constrained()->nullOnDelete();
                $table->string('venue_name')->nullable();
                $table->dateTime('start_datetime')->index();
                $table->dateTime('end_datetime')->index();
                $table->unsignedInteger('expected_participants')->default(0);
                $table->text('agenda')->nullable();
                $table->enum('status', ['planned', 'active', 'completed', 'cancelled'])->default('planned')->index();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('event_participants')) {
            Schema::create('event_participants', function (Blueprint $table) {
                $table->id();
                $table->foreignId('event_id')->constrained()->cascadeOnDelete();
                $table->string('name');
                $table->string('email')->nullable();
                $table->string('phone', 30)->nullable();
                $table->string('organization')->nullable();
                $table->string('role', 60)->default('Attendee');
                $table->enum('attendance_status', ['invited', 'confirmed', 'attended', 'absent'])->default('invited');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('event_participants');
        Schema::dropIfExists('events');
        Schema::dropIfExists('training_participants');
        Schema::dropIfExists('training_programs');
        Schema::dropIfExists('facility_bookings');
        Schema::dropIfExists('facilities');
    }
};
