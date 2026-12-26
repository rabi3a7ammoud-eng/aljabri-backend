<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            $table->string('reviewer_name')->nullable()->after('room_number');
            $table->string('source')->default('aljabri')->after('comment');
            $table->date('source_review_date')->nullable()->after('source');
            $table->string('room_number', 10)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            $table->dropColumn([
                'reviewer_name',
                'source',
                'source_review_date',
            ]);
        });
    }
};