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
            Schema::table('evaluations', function (Blueprint $table) {
                $table->json('criteria_responses')->nullable()->after('remarks');
                $table->text('start_stop_continue')->nullable()->after('criteria_responses');
                $table->json('goals_achieved')->nullable()->after('start_stop_continue');
            });
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('evaluations', function (Blueprint $table) {
            Schema::table('evaluations', function (Blueprint $table) {
                $table->dropColumn(['criteria_responses', 'start_stop_continue', 'goals_achieved']);
            });
        });
    }
};
