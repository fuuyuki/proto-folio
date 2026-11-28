<?php

namespace Database\Factories;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends Factory<Expense>
 */
class ExpenseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'expense_category_id' => ExpenseCategory::factory(),
            'payment_method_id' => null,
            'user_id' => null,
            'expense_date' => Carbon::today(),
            'vendor' => fake()->company(),
            'description' => fake()->sentence(3),
            'amount' => fake()->randomFloat(2, 10, 500),
            'tax_amount' => 0,
            'reference' => null,
            'notes' => null,
            'receipt_path' => null,
            'receipt_name' => null,
            'receipt_mime' => null,
            'receipt_size' => null,
        ];
    }
}
