<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('orders', 'user_id')) {
            Schema::table('orders', function (Blueprint $table) {
                // Nullable only for legacy rows created while the column was absent.
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            });
        }
    }
    public function down(): void {}
};
