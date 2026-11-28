<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ExpenseRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Normalize the optional fields before validating.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'vendor' => filled($this->input('vendor')) ? trim((string) $this->input('vendor')) : null,
            'description' => trim((string) $this->input('description', '')),
            'reference' => filled($this->input('reference')) ? trim((string) $this->input('reference')) : null,
            'notes' => filled($this->input('notes')) ? trim((string) $this->input('notes')) : null,
            'tax_amount' => $this->input('tax_amount') ?? 0,
            'remove_receipt' => $this->boolean('remove_receipt'),
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'expense_category_id' => ['required', 'integer', 'exists:expense_categories,id'],
            'payment_method_id' => ['nullable', 'integer', 'exists:payment_methods,id'],
            'expense_date' => ['required', 'date'],
            'vendor' => ['nullable', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0.01', 'max:9999999999.99'],
            'tax_amount' => ['required', 'numeric', 'min:0', 'lte:amount'],
            'reference' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'receipt' => ['nullable', 'file', 'max:10240', 'mimes:pdf,jpg,jpeg,png,webp'],
            'remove_receipt' => ['boolean'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'tax_amount.lte' => 'The tax portion cannot be larger than the total amount.',
            'receipt.max' => 'The receipt may not be larger than 10 MB.',
        ];
    }
}
