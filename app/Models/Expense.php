<?php

namespace App\Models;

use Database\Factories\ExpenseFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

/**
 * @property int $id
 * @property int|null $expense_category_id
 * @property int|null $payment_method_id
 * @property int|null $user_id
 * @property Carbon $expense_date
 * @property string|null $vendor
 * @property string $description
 * @property string $amount
 * @property string $tax_amount
 * @property string|null $reference
 * @property string|null $notes
 * @property string|null $receipt_path
 * @property string|null $receipt_name
 * @property string|null $receipt_mime
 * @property int|null $receipt_size
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['expense_category_id', 'payment_method_id', 'user_id', 'expense_date', 'vendor', 'description', 'amount', 'tax_amount', 'reference', 'notes', 'receipt_path', 'receipt_name', 'receipt_mime', 'receipt_size'])]
class Expense extends Model
{
    /** @use HasFactory<ExpenseFactory> */
    use HasFactory;

    /**
     * The private storage path is never sent to the frontend.
     *
     * @var list<string>
     */
    protected $hidden = ['receipt_path'];

    /**
     * Delete the stored receipt when the expense is deleted.
     */
    protected static function booted(): void
    {
        static::deleted(function (Expense $expense): void {
            if (filled($expense->receipt_path)) {
                Storage::disk('local')->delete($expense->receipt_path);
            }
        });
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'expense_date' => 'date:Y-m-d',
            'amount' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'receipt_size' => 'integer',
        ];
    }

    /**
     * The category this expense belongs to.
     *
     * @return BelongsTo<ExpenseCategory, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(ExpenseCategory::class, 'expense_category_id');
    }

    /**
     * How the expense was paid.
     *
     * @return BelongsTo<PaymentMethod, $this>
     */
    public function paymentMethod(): BelongsTo
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    /**
     * The user who logged the expense.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
