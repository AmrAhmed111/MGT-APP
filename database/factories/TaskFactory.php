<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Task>
 */
class TaskFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $user = User::factory()->create();
        $project = Project::factory();
        $category = Category::factory();

        return [
            'name' => $this->faker->sentence(4),
            'description' => $this->faker->optional()->paragraph(),
            'img' => $this->faker->optional()->imageUrl(640, 480, 'abstract'),
            'status' => $this->faker->randomElement(['pending', 'on_hold', 'in_progress', 'completed', 'cancelled']),
            'priority' => $this->faker->randomElement(['low', 'meduim', 'high']),
            'due_date' => $this->faker->optional()->dateTimeBetween('now', '+3 months'),
            'assigned_user_id' => $this->faker->optional()->randomElement([User::factory(), null]),
            'project_id' => $project,
            'category_id' => $category,
            'created_by' => $user->id,
            'updated_by' => $user->id,
        ];
    }
}
