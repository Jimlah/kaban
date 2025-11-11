<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('cards', function (Blueprint $table) {
            $table->foreignId('board_id')->nullable()->after('column_id')->constrained()->cascadeOnDelete();
        });

        // Update existing cards with board_id from their column
        DB::statement('UPDATE cards SET board_id = (SELECT board_id FROM columns WHERE columns.id = cards.column_id)');

        Schema::table('cards', function (Blueprint $table) {
            $table->foreignId('board_id')->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cards', function (Blueprint $table) {
            $table->dropForeign(['board_id']);
            $table->dropColumn('board_id');
        });
    }
};
