<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExpenseCategoryRequest;
use App\Models\ExpenseCategory;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class ExpenseCategoryController extends Controller
{
    /**
     * Display the expense categories.
     */
    public function index(): Response
    {
        return Inertia::render('expenses/categories/Index', [
            'categories' => ExpenseCategory::query()
                ->withCount('expenses')
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(),
        ]);
    }

    /**
     * Show the form for creating a category.
     */
    public function create(): Response
    {
        return Inertia::render('expenses/categories/Create');
    }

    /**
     * Store a newly created category.
     */
    public function store(ExpenseCategoryRequest $request): RedirectResponse
    {
        ExpenseCategory::query()->create($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Expense category created.')]);

        return to_route('expense-categories.index');
    }

    /**
     * Show the form for editing the given category.
     */
    public function edit(ExpenseCategory $expenseCategory): Response
    {
        return Inertia::render('expenses/categories/Edit', [
            'category' => $expenseCategory,
        ]);
    }

    /**
     * Update the given category.
     */
    public function update(ExpenseCategoryRequest $request, ExpenseCategory $expenseCategory): RedirectResponse
    {
        $expenseCategory->update($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Expense category updated.')]);

        return to_route('expense-categories.index');
    }

    /**
     * Delete the given category.
     */
    public function destroy(ExpenseCategory $expenseCategory): RedirectResponse
    {
        $expenseCategory->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Expense category deleted.')]);

        return to_route('expense-categories.index');
    }
}
