
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peer_feedback', function (Blueprint $table) {
            $table->id();

            $table->foreignId('assignment_id')
                ->unique()
                ->constrained('peer_feedback_assignments')
                ->cascadeOnDelete();

            // Idea Development
            $table->unsignedTinyInteger('idea_score');
            $table->text('idea_comment');
            $table->text('idea_suggestion');

            // Writing Clarity
            $table->unsignedTinyInteger('clarity_score');
            $table->text('clarity_comment');
            $table->text('clarity_suggestion');

            // Paragraph Organisation
            $table->unsignedTinyInteger('organisation_score');
            $table->text('organisation_comment');
            $table->text('organisation_suggestion');

            // Teacher Validation
            $table->unsignedTinyInteger('teacher_rating')->nullable();
            $table->text('teacher_guidance')->nullable();
            $table->timestamp('teacher_reviewed_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peer_feedback');
    }
};
