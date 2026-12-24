<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Katalog & jadwal
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('icon')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('training_methods', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // self_paced, live_online, offline, hybrid
            $table->string('name');
            $table->string('badge_color')->default('teal');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->foreignId('training_method_id')->constrained()->cascadeOnDelete();
            $table->foreignId('trainer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('subtitle')->nullable();
            $table->string('level')->default('Pemula'); // Pemula, Menengah, Lanjutan
            $table->text('summary')->nullable();
            $table->longText('description')->nullable();
            $table->json('learning_outcomes')->nullable();
            $table->string('thumbnail_url')->nullable();
            $table->string('preview_video_url')->nullable();
            $table->unsignedBigInteger('price')->default(0); // IDR
            $table->unsignedBigInteger('corporate_price')->nullable(); // per participant
            $table->unsignedInteger('duration_hours')->default(8);
            $table->unsignedInteger('access_duration_days')->default(365);
            $table->unsignedTinyInteger('passing_score')->default(75);
            $table->unsignedTinyInteger('max_quiz_attempts')->default(3);
            $table->unsignedSmallInteger('quiz_cooldown_minutes')->default(30);
            $table->boolean('sequential_access')->default(true);
            $table->boolean('require_certificate_approval')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('program_prerequisites', function (Blueprint $table) {
            $table->foreignId('program_id')->constrained()->cascadeOnDelete();
            $table->foreignId('prerequisite_program_id')->constrained('programs')->cascadeOnDelete();
            $table->primary(['program_id', 'prerequisite_program_id']);
        });

        Schema::create('training_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id')->constrained()->cascadeOnDelete();
            $table->foreignId('trainer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('batch_name');
            $table->string('mode')->default('live_online'); // self_paced, live_online, offline
            $table->dateTime('start_at');
            $table->dateTime('end_at')->nullable();
            $table->string('location')->nullable(); // offline venue or "Zoom / Live Online"
            $table->string('meeting_url')->nullable();
            $table->unsignedInteger('quota')->default(30);
            $table->unsignedInteger('enrolled_count')->default(0);
            $table->unsignedBigInteger('price_override')->nullable();
            $table->string('status')->default('open'); // open, full, ongoing, completed, cancelled
            $table->timestamps();
        });

        // Blog / Artikel (website publik)
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category')->default('Insight');
            $table->string('thumbnail_url')->nullable();
            $table->text('excerpt')->nullable();
            $table->longText('content');
            $table->boolean('is_published')->default(true);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posts');
        Schema::dropIfExists('training_schedules');
        Schema::dropIfExists('program_prerequisites');
        Schema::dropIfExists('programs');
        Schema::dropIfExists('training_methods');
        Schema::dropIfExists('categories');
    }
};
