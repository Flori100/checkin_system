<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Checkin;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Checkin>
 */
class CheckinFactory extends Factory
{
    protected $model = Checkin::class;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $datetime = $this->faker->dateTimeBetween('-1 month', 'now');
        return [
            'user_id' => null,
            'checkin_date' => $datetime->format('Y-m-d'),
            'checkin_time' => $datetime->format('H:i:s'),
            'checkout_time' => (clone $datetime)->modify('+'.rand(6, 9).' hours')->format('H:i:s'),
        ];
    }
}
