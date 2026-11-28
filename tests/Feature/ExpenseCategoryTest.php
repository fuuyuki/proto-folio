<?php

use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\User;
use Inertia\Testing\AssertableInertia;

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

test('the expense categories index lists categories with expense counts', function () {
    $category = ExpenseCategory::factory()->create(['name' => 'Supplies']);
    Expense::factory()->count(2)->create(['expense_category_id' => $category->id]);

    $this->get(route('expense-categories.index'))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('expenses/categories/Index')
            ->has('categories', 1)
            ->where('categories.0.name', 'Supplies')
            ->where('categories.0.expenses_count', 2)
        );
});

test('an expense category can be created', function () {
    $this->post(route('expense-categories.store'), [
        'name' => 'Utilities',
        'sort_order' => 4,
        'is_active' => '1',
    ])->assertRedirect(route('expense-categories.index'));

    $category = ExpenseCategory::query()->where('name', 'Utilities')->first();

    expect($category?->sort_order)->toBe(4)
        ->and($category?->is_active)->toBeTrue();
});

test('an expense category name must be unique', function () {
    ExpenseCategory::factory()->create(['name' => 'Supplies']);

    $this->post(route('expense-categories.store'), ['name' => 'Supplies'])
        ->assertSessionHasErrors('name');
});

test('an expense category can be updated', function () {
    $category = ExpenseCategory::factory()->create(['name' => 'Old']);

    $this->put(route('expense-categories.update', $category), [
        'name' => 'New',
        'sort_order' => 9,
        'is_active' => '0',
    ])->assertRedirect(route('expense-categories.index'));

    expect($category->refresh())
        ->name->toBe('New')
        ->sort_order->toBe(9)
        ->is_active->toBeFalse();
});

test('deleting a category leaves its expenses uncategorized', function () {
    $category = ExpenseCategory::factory()->create();
    $expense = Expense::factory()->create(['expense_category_id' => $category->id]);

    $this->delete(route('expense-categories.destroy', $category))
        ->assertRedirect(route('expense-categories.index'));

    expect($category->fresh())->toBeNull()
        ->and($expense->refresh()->expense_category_id)->toBeNull();
});
