<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('crop_activity_steps', function (Blueprint $table) {
            $table->id();

            $table->foreignId('crop_activity_id')
                ->constrained('crop_activities')
                ->cascadeOnDelete();

            $table->string('step_name');
            $table->string('method')->nullable();

            $table->date('start_date');
            $table->date('end_date')->nullable();

            $table->text('description')->nullable();
            $table->text('notes')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['crop_activity_id', 'start_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('crop_activity_steps');
    }
};
