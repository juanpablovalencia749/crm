<?php

namespace Database\Factories;

use App\Models\Client;
use Illuminate\Database\Eloquent\Factories\Factory;

class ClientFactory extends Factory
{
    protected $model = Client::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->company(),
            'company_name' => $this->faker->company() . ' S.A.',
            'state' => $this->faker->randomElement(['active', 'inactive', 'prospect']),
            'website' => $this->faker->optional()->url(),
            'notes' => $this->faker->optional()->sentence(),
        ];
    }
}
