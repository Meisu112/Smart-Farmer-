<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('crop_activity_costs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('crop_activity_id')
                ->constrained('crop_activities')
                ->cascadeOnDelete();

            $table->foreignId('crop_activity_step_id')
                ->nullable()
                ->constrained('crop_activity_steps')
                ->nullOnDelete();

            $table->string('cost_category');
            $table->string('item_name')->nullable();

            $table->decimal('quantity', 12, 2)->nullable();
            $table->string('unit')->nullable();

            $table->decimal('unit_price', 12, 2)->nullable();
            $table->decimal('amount', 12, 2);

            $table->text('notes')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['crop_activity_id', 'cost_category']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('crop_activity_costs');
    }
};
