<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('approved')->default(false)->after('evaluated');
        });

        // ensure existing admin accounts are approved
        try {
            \Illuminate\Support\Facades\DB::table('users')->where('role', 'admin')->update(['approved' => true]);
        } catch (\Throwable $e) {
            // ignore if DB not ready during some installs
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('approved');
        });
    }
};
