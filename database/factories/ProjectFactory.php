<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Client;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Project>
 */
class ProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $user = User::factory()->create();
        $client = Client::factory();
        $category = Category::factory();
        $startDate = $this->faker->dateTimeBetween('-10 months', 'now');
        $endDate = $this->faker->dateTimeBetween($startDate, '+2 year');

        return [
            'name' => $this->faker->sentence(3),
            'description' => $this->faker->paragraph(),
            'start_date' => $startDate,
            'end_date' => $endDate,
            'img' => $this->faker->optional()->imageUrl(640, 480, 'business'),
            'status' => $this->faker->randomElement(['pending', 'on_hold', 'in_progress', 'completed', 'cancelled']),
            'created_by' => $user->id,
            'updated_by' => $user->id,
            'client_id' => $client,
            'category_id' => $category,
        ];
    }
}
