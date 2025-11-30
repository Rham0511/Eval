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
        Schema::table('evaluations', function (Blueprint $table) {
            // If the foreign exists referencing employees, drop it and re-create to users
            try {
                $table->dropForeign(['employee_id']);
            } catch (\Exception $e) {
                // ignore if it doesn't exist
            }

            $table->foreign('employee_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('evaluations', function (Blueprint $table) {
            try {
                $table->dropForeign(['employee_id']);
            } catch (\Exception $e) {
            }

            // Restore previous relation if `employees` table exists — best effort
            try {
                $table->foreign('employee_id')->references('id')->on('employees')->onDelete('cascade');
            } catch (\Exception $e) {
                // ignore
            }
        });
    }
};
