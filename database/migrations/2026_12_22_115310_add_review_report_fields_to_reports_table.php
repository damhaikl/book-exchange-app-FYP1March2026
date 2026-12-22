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
        Schema::table('reports', function (Blueprint $table) {
            // Identify whether the report is for a book or review
            $table->string('type', 20)->default('book')->after('id');

            // Store the reported review ID
            $table->unsignedBigInteger('review_id')->nullable()->after('book_id');

            // Allow NULL for Review Reports
            $table->unsignedBigInteger('book_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->dropColumn(['type', 'review_id']);

            // Restore original book_id definition
            $table->unsignedBigInteger('book_id')->nullable(false)->change();
        });
    }
};