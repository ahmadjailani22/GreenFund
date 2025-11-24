<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Get all users
        $users = User::all();

        foreach ($users as $user) {
            // Check if the password is already hashed (starts with $2y$ for bcrypt)
            if (!preg_match('/^\$2[ayb]\$.{56}$/', $user->password)) {
                // If not hashed, hash it
                $user->password = Hash::make($user->password);
                $user->save();
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Note: Reversing this migration is not straightforward as we can't unhash passwords.
        // In a real scenario, you might need to restore from backup or handle differently.
    }
};
