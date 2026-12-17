<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // The users table is created WITH a "role" column (create_users migration),
        // so this must not add it a second time.
        if (Schema::hasColumn('users', 'role')) {
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('customer')->after('email')->index();
        });
    }

    public function down(): void
    {
        // Nothing to undo: the column belongs to the create_users migration.
    }
};