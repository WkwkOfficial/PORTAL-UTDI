<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 32)->default('division_admin')->after('password');
            $table->foreignId('category_id')->nullable()->after('role')->constrained()->nullOnDelete();
        });

        // Promote any pre-existing admin accounts created before division roles were introduced.
        DB::table('users')
            ->whereNull('category_id')
            ->update(['role' => 'super_admin']);
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('category_id');
            $table->dropColumn('role');
        });
    }
};
