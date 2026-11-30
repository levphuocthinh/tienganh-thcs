<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('users', 'can_manage_students')) {
            Schema::table('users', function (Blueprint $table) {
                $table->boolean('can_manage_students')->default(true)->after('role');
            });
        }

        $driver = DB::getDriverName();
        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY role ENUM('admin', 'teacher', 'student') NOT NULL DEFAULT 'student'");
        } elseif ($driver === 'pgsql') {
            DB::statement("ALTER TABLE users DROP CONSTRAINT IF EXISTS users_role_check");
            DB::statement("ALTER TABLE users ADD CONSTRAINT users_role_check CHECK (role IN ('admin', 'teacher', 'student'))");
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'can_manage_students')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('can_manage_students');
            });
        }

        DB::statement("UPDATE users SET role = 'student' WHERE role = 'admin'");
        $driver = DB::getDriverName();
        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY role ENUM('teacher', 'student') NOT NULL DEFAULT 'student'");
        } elseif ($driver === 'pgsql') {
            DB::statement("ALTER TABLE users DROP CONSTRAINT IF EXISTS users_role_check");
            DB::statement("ALTER TABLE users ADD CONSTRAINT users_role_check CHECK (role IN ('teacher', 'student'))");
        }
    }
};
