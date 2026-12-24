
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('crops', function (Blueprint $table) {
            $table->id();

            $table->foreignId('farm_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('crop_type_id')
                ->constrained()
                ->restrictOnDelete();

            $table->string('season')->nullable();

            $table->decimal('planted_area_acres', 10, 2);

            $table->date('planting_date');

            $table->date('expected_harvest_date')->nullable();

            $table->date('actual_harvest_date')->nullable();

            $table->enum('status', [
                'planned',
                'growing',
                'harvested',
                'failed',
            ])->default('planned');

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('crops');
    }
};
