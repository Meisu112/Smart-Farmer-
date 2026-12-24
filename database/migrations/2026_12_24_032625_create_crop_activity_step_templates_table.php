
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('crop_activity_step_templates', function (Blueprint $table) {
            $table->id();

            $table->foreignId('crop_activity_template_id')
                ->constrained('crop_activity_templates')
                ->cascadeOnDelete();

            $table->string('step_name');
            $table->string('method')->nullable();
            $table->text('description')->nullable();

            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);

            $table->timestamps();
            $table->softDeletes();

           $table->index(
    ['crop_activity_template_id', 'sort_order'],
    'step_templates_sort_index'
);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('crop_activity_step_templates');
    }
};
