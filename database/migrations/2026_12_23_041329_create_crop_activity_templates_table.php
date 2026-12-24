<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('crop_activity_templates', function (Blueprint $table) {
            $table->id();

            $table->foreignId('crop_type_id')
                ->constrained()
                ->restrictOnDelete();

            $table->string('activity_type');
            $table->string('activity_name');
            $table->string('activity_name_mm');

            $table->text('description')->nullable();

            $table->boolean('is_active')->default(true);

            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();

            $table->softDeletes();

            $table->index(['crop_type_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('crop_activity_templates');
    }
};
