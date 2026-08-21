<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // The default Laravel users table is created by 0001_01_01_000000_create_users_table.php.
        // This duplicate migration is intentionally left as a no-op to avoid recreating the same table.
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No-op to keep migration history consistent without dropping the canonical users table.
    }
};
