<?php
use Illuminate\Database\Migrations\Migration;
return new class extends Migration
{
    // Fresh installs create the order foreign key with driver_locations.
    // Adding a foreign key to an existing SQLite table is not portable, and
    // no production database exists for this project yet.
    public function up(): void {}
    public function down(): void {}
};
