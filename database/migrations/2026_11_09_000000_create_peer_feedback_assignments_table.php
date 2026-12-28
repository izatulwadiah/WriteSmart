
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peer_feedback_assignments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('writing_id')
                ->constrained('writings')
                ->cascadeOnDelete();

            $table->foreignId('reviewer_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('status')->default('pending');

            $table->timestamps();

            $table->unique(
                ['writing_id', 'reviewer_id'],
                'peer_feedback_assignments_writing_id_reviewer_id_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peer_feedback_assignments');
    }
};
