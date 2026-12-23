<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->enum('type',['dine_in','take_away','delivery']);

            $table->string('status')->default('NEW');

            $table->string('customer_name')->nullable();

            $table->string('phone')->nullable();

            $table->string('address')->nullable();

            $table->integer('table_number')->nullable();

            $table->string('order_number')->unique();

            $table->decimal('total_price',10,2)->default(0);

            $table->foreignId('driver_id')
            ->nullable()
            ->constrained()
            ->nullOnDelete();


            $table->index(['user_id', 'status']);
            $table->index(['type', 'status']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
