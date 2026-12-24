<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('crop_activities', function (Blueprint $table) {
            $table->id();

            $table->foreignId('crop_id')
                ->constrained()
                ->cascadeOnDelete();

            // Template မှ ရွေးထားခြင်းဖြစ်ပါက ချိတ်ဆက်မည်။
            // Farmer ကိုယ်တိုင်ထည့်သော Activity ဖြစ်ပါက null ဖြစ်မည်။
            $table->foreignId('crop_activity_template_id')
                ->nullable()
                ->constrained('crop_activity_templates')
                ->nullOnDelete();

            $table->string('activity_type');
            $table->string('activity_name');

            // ရေလောင်းခြင်း၊ ရေသွင်းခြင်း စသည့် နည်းလမ်း
            $table->string('method')->nullable();

            // လုပ်ငန်းစတင်သည့်နေ့နှင့် ပြီးဆုံးသည့်နေ့
            $table->date('start_date');
            $table->date('end_date')->nullable();

            // မြေဩဇာ၊ ပိုးသတ်ဆေး စသည့် အသုံးပြုသည့်ပစ္စည်း
            $table->string('material_name')->nullable();

            $table->decimal('quantity', 12, 2)->nullable();
            $table->string('unit')->nullable();

            $table->decimal('cost', 12, 2)->default(0);

            $table->text('description')->nullable();
            $table->text('notes')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['crop_id', 'start_date']);
            $table->index(['crop_id', 'activity_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('crop_activities');
    }
};
