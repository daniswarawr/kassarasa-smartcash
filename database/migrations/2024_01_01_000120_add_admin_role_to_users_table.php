<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('owner', 'admin', 'cashier') NOT NULL DEFAULT 'owner'");
    }

    public function down(): void
    {
        DB::statement("UPDATE users SET role = 'owner' WHERE role = 'admin'");
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('owner', 'cashier') NOT NULL DEFAULT 'owner'");
    }
};
