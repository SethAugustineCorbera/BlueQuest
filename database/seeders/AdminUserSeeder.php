<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $email = 'admin@admin';
        $existing = DB::table('users')->where('email', $email)->first();
        if ($existing) {
            // Update password to the requested admin password (useful for local dev)
            DB::table('users')->where('email', $email)->update([
                'password' => Hash::make('admin111'),
                'username' => DB::raw("COALESCE(username, 'admin')"),
                'updated_at' => now(),
            ]);
        } else {
            DB::table('users')->insert([
                'username' => 'admin',
                'email' => $email,
                'password' => Hash::make('admin111'),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
