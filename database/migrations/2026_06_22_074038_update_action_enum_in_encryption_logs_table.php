<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE encryption_logs MODIFY COLUMN action ENUM('upload','encrypt','decrypt','download','delete')");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE encryption_logs MODIFY COLUMN action ENUM('encrypt','decrypt','download','delete')");
    }
};
