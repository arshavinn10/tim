<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $hasRole = Schema::hasColumn('users', 'role');
        $hasAdminFlag = Schema::hasColumn('users', 'is_admin');

        if (! $hasRole) {
            if (! $hasAdminFlag && DB::table('users')->exists()) {
                throw new RuntimeException('Cannot safely assign roles to existing users without their previous admin status.');
            }

            Schema::table('users', function (Blueprint $table): void {
                $table->string('role')->default('admin');
            });

            if ($hasAdminFlag) {
                DB::table('users')->where('is_admin', true)->update(['role' => 'admin']);
                DB::table('users')->where('is_admin', false)->update(['role' => 'customer']);
            }
        }

        if ($hasAdminFlag) {
            Schema::table('users', function (Blueprint $table): void {
                $table->dropColumn('is_admin');
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasColumn('users', 'is_admin')) {
            Schema::table('users', function (Blueprint $table): void {
                $table->boolean('is_admin')->default(false);
            });
        }

        if (Schema::hasColumn('users', 'role')) {
            DB::table('users')->where('role', 'admin')->update(['is_admin' => true]);
            DB::table('users')->where('role', 'customer')->update(['is_admin' => false]);
        }
    }
};
