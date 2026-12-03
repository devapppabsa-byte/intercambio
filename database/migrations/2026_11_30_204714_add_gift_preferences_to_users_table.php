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
            $table->text('gift_ideas')->nullable()->after('password');
            $table->string('gift_size', 100)->nullable()->after('gift_ideas');
            $table->string('gift_style', 255)->nullable()->after('gift_size');
            $table->text('gift_notes')->nullable()->after('gift_style');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['gift_ideas', 'gift_size', 'gift_style', 'gift_notes']);
        });
    }
};
