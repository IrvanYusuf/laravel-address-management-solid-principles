<?php

namespace Database\Seeders;

use App\Models\Contact;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ContactSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::first();

        if ($user) {
            // Gunakan factory untuk membuat 100 kontak
            // dan mengaitkannya dengan user tersebut
            Contact::factory()->count(20)->create([
                'user_id' => $user->id,
            ]);
        } else {
            // Tampilkan pesan jika tidak ada user
            echo "No user found. Please run UserSeeder first.\n";
        }
    }
}
