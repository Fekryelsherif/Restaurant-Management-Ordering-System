<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('driver_locations', 'order_id')) {
            Schema::table('driver_locations', function (Blueprint $table) {
                $table->unsignedBigInteger('order_id')->nullable();
            });
        }
    }
    public function down(): void {}
};
