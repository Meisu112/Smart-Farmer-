<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('farm_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->foreignId('crop_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->string('transaction_type');
            $table->string('category');
            $table->string('title');

            $table->decimal('amount', 14, 2);

            $table->date('transaction_date');

            $table->text('notes')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['user_id', 'transaction_type']);
            $table->index(['farm_id', 'transaction_date']);
            $table->index(['crop_id', 'transaction_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
