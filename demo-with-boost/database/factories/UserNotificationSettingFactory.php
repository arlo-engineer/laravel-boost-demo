<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\UserNotificationSetting>
 */
class UserNotificationSettingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'task_assigned_email' => $this->faker->boolean(80),
            'task_assigned_database' => $this->faker->boolean(90),
            'task_due_tomorrow_email' => $this->faker->boolean(85),
            'task_due_tomorrow_database' => $this->faker->boolean(95),
            'task_overdue_email' => $this->faker->boolean(90),
            'task_overdue_database' => $this->faker->boolean(95),
            'task_status_changed_email' => $this->faker->boolean(40),
            'task_status_changed_database' => $this->faker->boolean(85),
        ];
    }
}
