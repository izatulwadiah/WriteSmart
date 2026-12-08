<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('peer_feedback', function (Blueprint $table) {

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
        });
    }

    public function down(): void
    {
        Schema::table('peer_feedback', function (Blueprint $table) {
            $table->dropForeign(['assignment_id']);
            $table->dropUnique(['assignment_id']);

            $table->dropColumn([
                'assignment_id',
                'idea_score',
                'idea_comment',
                'idea_suggestion',
                'clarity_score',
                'clarity_comment',
                'clarity_suggestion',
                'organisation_score',
                'organisation_comment',
                'organisation_suggestion',
                'teacher_rating',
                'teacher_guidance',
                'teacher_reviewed_at',
            ]);
        });
    }
};