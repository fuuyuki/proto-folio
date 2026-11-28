<?php

namespace Database\Seeders;

use App\Models\ExpenseCategory;
use Illuminate\Database\Seeder;

class ExpenseCategorySeeder extends Seeder
{
    /**
     * Default categories for the expense ledger.
     *
     * @var list<array{name: string, sort_order: int}>
     */
    private const CATEGORIES = [
        ['name' => 'Supplies', 'sort_order' => 1],
        ['name' => 'Shipping', 'sort_order' => 2],
        ['name' => 'Rent', 'sort_order' => 3],
        ['name' => 'Utilities', 'sort_order' => 4],
        ['name' => 'Software', 'sort_order' => 5],
        ['name' => 'Salaries', 'sort_order' => 6],
        ['name' => 'Marketing', 'sort_order' => 7],
        ['name' => 'Maintenance', 'sort_order' => 8],
        ['name' => 'Other', 'sort_order' => 9],
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (self::CATEGORIES as $category) {
            ExpenseCategory::query()->firstOrCreate(
                ['name' => $category['name']],
                [
                    'sort_order' => $category['sort_order'],
                    'is_active' => true,
                ],
            );
        }
    }
}
