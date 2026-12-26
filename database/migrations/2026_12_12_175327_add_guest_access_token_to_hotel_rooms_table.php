
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hotel_rooms', function (Blueprint $table) {
            $table->string('guest_access_token', 64)->nullable()->unique();
        });

        DB::table('hotel_rooms')
            ->whereNull('guest_access_token')
            ->get()
            ->each(function ($room) {
                DB::table('hotel_rooms')
                    ->where('id', $room->id)
                    ->update([
                        'guest_access_token' => Str::random(64),
                    ]);
            });
    }

    public function down(): void
    {
        Schema::table('hotel_rooms', function (Blueprint $table) {
            $table->dropUnique(['guest_access_token']);
            $table->dropColumn('guest_access_token');
        });
    }
};
