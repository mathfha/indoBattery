<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('users')
            ->whereRaw('LOWER(email) = ?', ['idb@rifki.com'])
            ->where(function ($query): void {
                $query->whereNull('role')
                    ->orWhere('role', '!=', 'admin');
            })
            ->update(['role' => 'admin']);
    }

    public function down(): void
    {
        // Intentionally empty — never downgrade existing admin roles on rollback.
    }
};
