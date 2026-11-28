<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExpenseRequest;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\PaymentMethod;
use Carbon\CarbonInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExpenseController extends Controller
{
    /**
     * Display the expense ledger.
     */
    public function index(Request $request): Response
    {
        $from = $this->dateOr($request->query('from'), today()->startOfMonth());
        $to = $this->dateOr($request->query('to'), today());

        if ($from->gt($to)) {
            [$from, $to] = [$to, $from];
        }

        $search = trim((string) $request->query('search', ''));
        $categoryId = (string) $request->query('category', '');

        $query = Expense::query()
            ->with(['category:id,name', 'paymentMethod:id,name'])
            ->whereDate('expense_date', '>=', $from->toDateString())
            ->whereDate('expense_date', '<=', $to->toDateString());

        if ($search !== '') {
            $query->where(function ($query) use ($search): void {
                $query->whereLike('description', "%{$search}%")
                    ->orWhereLike('vendor', "%{$search}%")
                    ->orWhereLike('reference', "%{$search}%")
                    ->orWhereLike('notes', "%{$search}%");
            });
        }

        if (ctype_digit($categoryId)) {
            $query->where('expense_category_id', (int) $categoryId);
        }

        $total = (float) (clone $query)->sum('amount');
        $count = (clone $query)->count();

        return Inertia::render('expenses/Index', [
            'expenses' => $query
                ->orderByDesc('expense_date')
                ->orderByDesc('id')
                ->paginate(15)
                ->withQueryString(),
            'filters' => [
                'from' => $from->toDateString(),
                'to' => $to->toDateString(),
                'search' => $search,
                'category' => $categoryId,
            ],
            'categories' => ExpenseCategory::query()
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(['id', 'name', 'is_active', 'sort_order']),
            'total' => $total,
            'count' => $count,
        ]);
    }

    /**
     * Show the form for creating an expense.
     */
    public function create(): Response
    {
        return Inertia::render('expenses/Create', $this->options());
    }

    /**
     * Store a newly created expense.
     */
    public function store(ExpenseRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['receipt'], $data['remove_receipt']);

        if ($request->hasFile('receipt')) {
            $data = [...$data, ...$this->storeReceipt($request->file('receipt'))];
        }

        Expense::query()->create([
            ...$data,
            'user_id' => $request->user()?->id,
        ]);

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Expense recorded.')]);

        return to_route('expenses.index');
    }

    /**
     * Show the form for editing the given expense.
     */
    public function edit(Expense $expense): Response
    {
        return Inertia::render('expenses/Edit', [
            'expense' => $expense,
            ...$this->options(),
        ]);
    }

    /**
     * Update the given expense.
     */
    public function update(ExpenseRequest $request, Expense $expense): RedirectResponse
    {
        $data = $request->validated();
        $removeReceipt = $data['remove_receipt'] ?? false;
        unset($data['receipt'], $data['remove_receipt']);

        $oldPath = $expense->receipt_path;
        $newReceipt = null;

        if ($request->hasFile('receipt')) {
            $newReceipt = $request->file('receipt');
            $data = [...$data, ...$this->storeReceipt($newReceipt)];
        } elseif ($removeReceipt) {
            $data = [
                ...$data,
                'receipt_path' => null,
                'receipt_name' => null,
                'receipt_mime' => null,
                'receipt_size' => null,
            ];
        }

        $expense->update($data);

        if ($oldPath !== null && ($newReceipt !== null || $removeReceipt)) {
            Storage::disk('local')->delete($oldPath);
        }

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Expense updated.')]);

        return to_route('expenses.index');
    }

    /**
     * Delete the given expense.
     */
    public function destroy(Expense $expense): RedirectResponse
    {
        $expense->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Expense deleted.')]);

        return to_route('expenses.index');
    }

    /**
     * Download the private receipt attached to an expense.
     */
    public function downloadReceipt(Expense $expense): StreamedResponse
    {
        abort_unless(filled($expense->receipt_path), 404);

        $disk = Storage::disk('local');

        abort_unless($disk->exists($expense->receipt_path), 404);

        return $disk->download(
            $expense->receipt_path,
            $expense->receipt_name ?? 'receipt',
            ['Content-Type' => $expense->receipt_mime ?? 'application/octet-stream'],
        );
    }

    /**
     * The categories and payment methods shared by the form pages.
     *
     * @return array{categories: mixed, paymentMethods: mixed}
     */
    private function options(): array
    {
        return [
            'categories' => ExpenseCategory::query()
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(['id', 'name', 'is_active', 'sort_order']),
            'paymentMethods' => PaymentMethod::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(['id', 'name']),
        ];
    }

    /**
     * @return array{receipt_path: string, receipt_name: string, receipt_mime: string|null, receipt_size: int|null}
     */
    private function storeReceipt(UploadedFile $file): array
    {
        $extension = strtolower($file->getClientOriginalExtension());
        $path = $file->storeAs(
            'expenses/'.now()->format('Y/m'),
            Str::random(40).'.'.$extension,
            'local',
        );

        if (! $path) {
            throw new RuntimeException('The expense receipt could not be stored.');
        }

        return [
            'receipt_path' => $path,
            'receipt_name' => $file->getClientOriginalName(),
            'receipt_mime' => $file->getClientMimeType(),
            'receipt_size' => $file->getSize() ?: null,
        ];
    }

    /**
     * Parse a date query value, falling back when it is missing or invalid.
     */
    private function dateOr(mixed $value, CarbonInterface $fallback): CarbonInterface
    {
        if (! is_string($value) || trim($value) === '') {
            return $fallback;
        }

        try {
            return Carbon::parse($value)->startOfDay();
        } catch (\Throwable) {
            return $fallback;
        }
    }
}
