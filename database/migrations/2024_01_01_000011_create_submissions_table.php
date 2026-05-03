<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('task_id')->constrained('tasks')->onDelete('cascade');
            $table->string('subject');    // denormalised for easy querying

            // IT (RPL / TKJ / DKV) fields
            $table->string('project_name')->nullable();
            $table->string('link_repo')->nullable();
            $table->string('link_project')->nullable();
            $table->string('link_demo_video')->nullable();
            $table->string('flyer')->nullable(); // stored path

            // English fields
            $table->string('video_title')->nullable();
            $table->string('link_youtube')->nullable();

            // Diniyah fields
            $table->string('link_shorts')->nullable();
            $table->string('link_youtube_diniyah')->nullable();
            $table->string('sosmed_link')->nullable();
            $table->string('link_gambar')->nullable();

            // Common
            $table->string('notes')->nullable(); // generic student notes
            $table->string('file')->nullable();  // generic file upload

            $table->enum('status', ['pending','approved','rejected'])->default('pending');
            $table->decimal('grade', 5, 2)->nullable();
            $table->text('comment')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('submissions'); }
};
