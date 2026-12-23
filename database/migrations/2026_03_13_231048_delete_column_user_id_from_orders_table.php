<?php
use Illuminate\Database\Migrations\Migration;
return new class extends Migration
{
    // Orders are owned by registered users. This historical migration is kept
    // as a no-op so fresh installs retain orders.user_id; the following repair
    // migration restores it on databases where the old version already ran.
    public function up(): void {}
    public function down(): void {}
};
