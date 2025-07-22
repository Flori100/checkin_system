<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\HistoryLog;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\HistoryLog>
 */
class HistoryLogFactory extends Factory
{
    protected $model = HistoryLog::class;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $start = $this->faker->dateTimeBetween('-2 months', '+1 month');
        $end = (clone $start)->modify('+' . rand(1, 5) . ' days');
        $used = $start->diff($end)->days + 1;
        $left = rand(0, 22);
        
        return [
            'user_id' => null,
            'action' => 'requested leave',
            'start_date' => $start->format('Y-m-d'),
            'end_date' => $end->format('Y-m-d'),
            'description' => 'Requested leave',
            'leave_days_used' => $used,
            'leave_days_left' => $left,
            'created_at' => $start, 
        ];
    }
}
