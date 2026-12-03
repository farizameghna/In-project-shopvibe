<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        $guestCarts = DB::table('carts')
            ->whereNull('user_id')
            ->whereNull('guest_session_id')
            ->get();

        foreach ($guestCarts as $cart) {
            $guestSessionId = DB::table('guest_sessions')->insertGetId([
                'uuid' => (string) Str::uuid(),
                'expires_at' => now()->addDays(30),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('carts')
                ->where('id', $cart->id)
                ->update([
                    'guest_session_id' => $guestSessionId,
                ]);
        }
    }

    public function down(): void
    {
        // Keep existing guest sessions and carts intact.
    }
};
