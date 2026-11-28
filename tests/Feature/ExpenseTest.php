<?php

use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\User;
use Database\Seeders\PosDefaultsSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia;

beforeEach(function () {
    $this->actingAs(User::factory()->create());
    $this->seed(PosDefaultsSeeder::class);
    Storage::fake('local');
});

test('the expense ledger filters by period and category and totals the results', function () {
    $supplies = ExpenseCategory::factory()->create(['name' => 'Supplies']);
    $rent = ExpenseCategory::factory()->create(['name' => 'Rent']);

    Expense::factory()->create([
        'expense_category_id' => $supplies->id,
        'expense_date' => today(),
        'amount' => 25,
    ]);
    Expense::factory()->create([
        'expense_category_id' => $supplies->id,
        'expense_date' => today()->subDays(2),
        'amount' => 15,
    ]);
    Expense::factory()->create([
        'expense_category_id' => $rent->id,
        'expense_date' => today(),
        'amount' => 100,
    ]);
    Expense::factory()->create([
        'expense_category_id' => $supplies->id,
        'expense_date' => today()->subDays(40),
        'amount' => 999,
    ]);

    $this->get(route('expenses.index', [
        'from' => today()->subDays(7)->toDateString(),
        'to' => today()->toDateString(),
        'category' => (string) $supplies->id,
    ]))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('expenses/Index')
            ->has('expenses.data', 2)
            ->where('total', fn (mixed $total): bool => (float) $total === 40.0)
            ->where('count', 2)
            ->where('filters.category', (string) $supplies->id)
        );
});

test('an expense can be recorded with a private receipt', function () {
    $category = ExpenseCategory::factory()->create();

    $this->post(route('expenses.store'), [
        'expense_date' => today()->toDateString(),
        'expense_category_id' => $category->id,
        'payment_method_id' => '',
        'vendor' => 'Toko Bangunan',
        'description' => 'Filament and screws',
        'amount' => '125000',
        'tax_amount' => '0',
        'reference' => 'INV-SUP-1',
        'notes' => 'Bought locally.',
        'receipt' => UploadedFile::fake()->create('receipt.pdf', 100, 'application/pdf'),
    ])->assertRedirect(route('expenses.index'));

    $expense = Expense::query()->firstOrFail();

    expect($expense->description)->toBe('Filament and screws')
        ->and($expense->amount)->toBe('125000.00')
        ->and($expense->receipt_name)->toBe('receipt.pdf')
        ->and($expense->receipt_size)->toBeGreaterThan(0)
        ->and($expense->user_id)->toBe(auth()->id())
        ->and($expense->receipt_path)->not->toBeNull();

    Storage::disk('local')->assertExists($expense->receipt_path);
});

test('an expense and its receipt can be updated', function () {
    $category = ExpenseCategory::factory()->create();
    Storage::disk('local')->put('expenses/2026/11/old.pdf', 'old');
    $expense = Expense::factory()->create([
        'expense_category_id' => $category->id,
        'receipt_path' => 'expenses/2026/11/old.pdf',
        'receipt_name' => 'old.pdf',
        'receipt_mime' => 'application/pdf',
        'receipt_size' => 3,
    ]);

    $this->put(route('expenses.update', $expense), [
        'expense_date' => today()->toDateString(),
        'expense_category_id' => $category->id,
        'payment_method_id' => '',
        'description' => 'Updated expense',
        'amount' => '50000',
        'tax_amount' => '0',
        'remove_receipt' => '1',
    ])->assertRedirect(route('expenses.index'));

    $expense->refresh();

    expect($expense->description)->toBe('Updated expense')
        ->and($expense->amount)->toBe('50000.00')
        ->and($expense->receipt_path)->toBeNull()
        ->and(Storage::disk('local')->exists('expenses/2026/11/old.pdf'))->toBeFalse();
});

test('deleting an expense deletes its receipt', function () {
    Storage::disk('local')->put('expenses/2026/11/delete.pdf', 'receipt');
    $expense = Expense::factory()->create([
        'receipt_path' => 'expenses/2026/11/delete.pdf',
        'receipt_name' => 'delete.pdf',
    ]);

    $this->delete(route('expenses.destroy', $expense))
        ->assertRedirect(route('expenses.index'));

    expect($expense->fresh())->toBeNull()
        ->and(Storage::disk('local')->exists('expenses/2026/11/delete.pdf'))->toBeFalse();
});

test('the tax portion cannot exceed the expense amount', function () {
    $category = ExpenseCategory::factory()->create();

    $this->post(route('expenses.store'), [
        'expense_date' => today()->toDateString(),
        'expense_category_id' => $category->id,
        'description' => 'Invalid tax',
        'amount' => '100',
        'tax_amount' => '120',
    ])->assertSessionHasErrors('tax_amount');

    expect(Expense::query()->count())->toBe(0);
});

test('a receipt must be a supported document', function () {
    $category = ExpenseCategory::factory()->create();

    $this->post(route('expenses.store'), [
        'expense_date' => today()->toDateString(),
        'expense_category_id' => $category->id,
        'description' => 'Invalid receipt',
        'amount' => '100',
        'tax_amount' => '0',
        'receipt' => UploadedFile::fake()->create('notes.txt', 1, 'text/plain'),
    ])->assertSessionHasErrors('receipt');

    expect(Expense::query()->count())->toBe(0);
});

test('a receipt can be downloaded by an admin', function () {
    Storage::disk('local')->put('expenses/2026/11/receipt.pdf', 'receipt');
    $expense = Expense::factory()->create([
        'receipt_path' => 'expenses/2026/11/receipt.pdf',
        'receipt_name' => 'receipt.pdf',
        'receipt_mime' => 'application/pdf',
        'receipt_size' => 7,
    ]);

    $this->get(route('expenses.receipt', $expense))
        ->assertOk()
        ->assertDownload('receipt.pdf');
});

test('a missing receipt returns not found', function () {
    $expense = Expense::factory()->create([
        'receipt_path' => 'expenses/2026/11/missing.pdf',
        'receipt_name' => 'missing.pdf',
    ]);

    $this->get(route('expenses.receipt', $expense))->assertNotFound();
});
