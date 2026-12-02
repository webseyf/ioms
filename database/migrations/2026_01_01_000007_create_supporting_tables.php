<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('documents')) {
            Schema::create('documents', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->enum('category', ['employee', 'guest', 'training', 'event', 'asset', 'finance', 'organization'])->index();
                $table->string('file_path');
                $table->string('file_name');
                $table->string('mime_type', 100)->nullable();
                $table->unsignedBigInteger('file_size')->default(0);
                $table->string('documentable_type')->nullable()->index();
                $table->unsignedBigInteger('documentable_id')->nullable()->index();
                $table->enum('access_level', ['public', 'staff', 'restricted', 'private'])->default('staff');
                $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
                $table->text('description')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('system_notifications')) {
            Schema::create('system_notifications', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->string('title');
                $table->text('message');
                $table->string('type', 40)->default('info');
                $table->string('action_url')->nullable();
                $table->timestamp('read_at')->nullable()->index();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('conversations')) {
            Schema::create('conversations', function (Blueprint $table) {
                $table->id();
                $table->string('subject')->nullable();
                $table->enum('type', ['direct', 'group'])->default('direct');
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('conversation_participants')) {
            Schema::create('conversation_participants', function (Blueprint $table) {
                $table->foreignId('conversation_id')->constrained()->cascadeOnDelete();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->timestamp('last_read_at')->nullable();
                $table->primary(['conversation_id', 'user_id']);
            });
        }

        if (! Schema::hasTable('messages')) {
            Schema::create('messages', function (Blueprint $table) {
                $table->id();
                $table->foreignId('conversation_id')->constrained()->cascadeOnDelete();
                $table->foreignId('sender_id')->constrained('users')->cascadeOnDelete();
                $table->text('body');
                $table->string('attachment_path')->nullable();
                $table->string('attachment_name')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('leads')) {
            Schema::create('leads', function (Blueprint $table) {
                $table->id();
                $table->string('reference_code', 30)->unique();
                $table->string('name');
                $table->string('email')->nullable();
                $table->string('phone', 30)->nullable();
                $table->string('organization')->nullable();
                $table->enum('source', ['website', 'walk_in', 'phone', 'email', 'vip'])->default('website');
                $table->enum('interest', ['accommodation', 'training', 'meeting_room', 'event', 'general'])->default('general');
                $table->enum('status', ['new', 'contacted', 'qualified', 'proposal_sent', 'converted', 'lost'])->default('new')->index();
                $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
                $table->date('follow_up_date')->nullable();
                $table->text('message')->nullable();
                $table->text('internal_notes')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('website_contents')) {
            Schema::create('website_contents', function (Blueprint $table) {
                $table->id();
                $table->string('section', 60)->index();
                $table->string('key')->unique();
                $table->string('title')->nullable();
                $table->string('subtitle')->nullable();
                $table->text('body')->nullable();
                $table->string('image_path')->nullable();
                $table->json('meta')->nullable();
                $table->unsignedInteger('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('website_contents');
        Schema::dropIfExists('leads');
        Schema::dropIfExists('messages');
        Schema::dropIfExists('conversation_participants');
        Schema::dropIfExists('conversations');
        Schema::dropIfExists('system_notifications');
        Schema::dropIfExists('documents');
    }
};
