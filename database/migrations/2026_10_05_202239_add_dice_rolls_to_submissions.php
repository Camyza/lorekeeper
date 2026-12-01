<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::table('submissions', function (Blueprint $table) {
            $table->integer('dice_type')->nullable();
            $table->integer('number_of_dice')->nullable();
            $table->text('roll_results')->nullable();
            $table->integer('rolled_results_total')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        Schema::table('submissions', function (Blueprint $table) {
            $table->dropColumn('dice_type');
            $table->dropColumn('number_of_dice');
            $table->dropColumn('roll_results');
            $table->dropColumn('rolled_results_total');
        });
    }
};
