<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Contact;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        Client::factory(3)->for($user)->create()->each(function (Client $client) use ($user) {
            $primary = Contact::factory()->for($client)->for($user)->create();
            Contact::factory(2)->for($client)->for($user)->create();
            $client->update(['primary_contact_id' => $primary->id]);
        });
    }
}
