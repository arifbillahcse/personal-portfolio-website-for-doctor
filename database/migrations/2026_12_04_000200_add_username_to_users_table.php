<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username', 30)->nullable()->unique()->after('name');
        });

        // Existing users get a username from their email (arif@example.com → arif),
        // with a number added if it is already taken.
        $taken = [];
        foreach (DB::table('users')->orderBy('id')->get(['id', 'email']) as $user) {
            $base = substr(preg_replace('/[^a-z0-9._-]/', '', strtolower(strstr($user->email, '@', true) ?: $user->email)) ?: 'user', 0, 26);
            $base = str_pad($base, 3, '0');
            $username = $base;
            for ($i = 2; in_array($username, $taken, true); $i++) {
                $username = $base.$i;
            }
            $taken[] = $username;
            DB::table('users')->where('id', $user->id)->update(['username' => $username]);
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['username']);
            $table->dropColumn('username');
        });
    }
};
