<script lang="ts">
    import { Form, Link } from '@inertiajs/svelte';
    import { untrack } from 'svelte';
    import InputError from '@/components/InputError.svelte';
    import { Button } from '@/components/ui/button';
    import { Input } from '@/components/ui/input';
    import { Label } from '@/components/ui/label';
    import { NativeSelect } from '@/components/ui/native-select';
    import { Textarea } from '@/components/ui/textarea';
    import { receipt as receiptRoute } from '@/routes/expenses';
    import type {
        Expense,
        ExpenseCategoryOption,
        PaymentMethodOption,
    } from '@/types';

    let {
        action,
        method,
        expense,
        categories = [],
        paymentMethods = [],
        cancelHref,
        submitLabel,
    }: {
        action: string;
        method: 'post' | 'put';
        expense?: Expense;
        categories?: ExpenseCategoryOption[];
        paymentMethods?: PaymentMethodOption[];
        cancelHref: string;
        submitLabel: string;
    } = $props();

    const today = new Date().toLocaleDateString('sv-SE');
    let removeReceipt = $state(false);

    const existingReceipt = untrack(() => expense?.receipt_name ?? null);
</script>

<Form
    {action}
    method={method === 'put' ? 'post' : method}
    options={{ preserveScroll: true }}
>
    {#snippet children({ errors, processing })}
        {#if method === 'put'}
            <input type="hidden" name="_method" value="put" />
        {/if}

        <div class="space-y-6">
            <section class="rounded-xl border border-border bg-card p-6">
                <div class="mb-5 space-y-0.5">
                    <h2 class="text-sm font-semibold">Expense details</h2>
                    <p class="text-xs text-muted-foreground">
                        Only paid expenses should be logged here.
                    </p>
                </div>

                <div class="grid gap-5 md:grid-cols-2">
                    <div class="grid gap-2">
                        <Label for="expense_date">Date</Label>
                        <Input
                            id="expense_date"
                            name="expense_date"
                            type="date"
                            value={expense?.expense_date?.slice(0, 10) ?? today}
                            required
                        />
                        <InputError message={errors.expense_date} />
                    </div>

                    <div class="grid gap-2">
                        <Label for="expense_category_id">Category</Label>
                        <NativeSelect
                            id="expense_category_id"
                            name="expense_category_id"
                            value={expense?.expense_category_id?.toString() ?? ''}
                            required
                        >
                            <option value="" disabled>Select a category</option>
                            {#each categories as category (category.id)}
                                <option value={category.id}>
                                    {category.name}
                                    {category.is_active ? '' : ' (inactive)'}
                                </option>
                            {/each}
                        </NativeSelect>
                        <InputError message={errors.expense_category_id} />
                    </div>

                    <div class="grid gap-2 md:col-span-2">
                        <Label for="description">Description</Label>
                        <Input
                            id="description"
                            name="description"
                            value={expense?.description ?? ''}
                            placeholder="What was purchased?"
                            required
                        />
                        <InputError message={errors.description} />
                    </div>

                    <div class="grid gap-2">
                        <Label for="vendor">Vendor / payee</Label>
                        <Input
                            id="vendor"
                            name="vendor"
                            value={expense?.vendor ?? ''}
                            placeholder="Optional"
                        />
                        <InputError message={errors.vendor} />
                    </div>

                    <div class="grid gap-2">
                        <Label for="payment_method_id">Payment method</Label>
                        <NativeSelect
                            id="payment_method_id"
                            name="payment_method_id"
                            value={expense?.payment_method_id?.toString() ?? ''}
                        >
                            <option value="">Not specified</option>
                            {#each paymentMethods as method (method.id)}
                                <option value={method.id}>{method.name}</option>
                            {/each}
                        </NativeSelect>
                        <InputError message={errors.payment_method_id} />
                    </div>

                    <div class="grid gap-2">
                        <Label for="amount">Amount</Label>
                        <Input
                            id="amount"
                            name="amount"
                            type="number"
                            step="0.01"
                            min="0.01"
                            value={expense?.amount ?? ''}
                            placeholder="0.00"
                            required
                        />
                        <InputError message={errors.amount} />
                    </div>

                    <div class="grid gap-2">
                        <Label for="tax_amount">Tax included (optional)</Label>
                        <Input
                            id="tax_amount"
                            name="tax_amount"
                            type="number"
                            step="0.01"
                            min="0"
                            value={expense?.tax_amount ?? '0'}
                            placeholder="0.00"
                        />
                        <p class="text-xs text-muted-foreground">
                            The tax portion of the total. It does not change
                            the amount charged.
                        </p>
                        <InputError message={errors.tax_amount} />
                    </div>

                    <div class="grid gap-2">
                        <Label for="reference">Reference</Label>
                        <Input
                            id="reference"
                            name="reference"
                            value={expense?.reference ?? ''}
                            placeholder="Receipt or invoice number"
                        />
                        <InputError message={errors.reference} />
                    </div>

                    <div class="grid gap-2 md:col-span-2">
                        <Label for="notes">Notes</Label>
                        <Textarea
                            id="notes"
                            name="notes"
                            rows={3}
                            value={expense?.notes ?? ''}
                            placeholder="Optional details"
                        />
                        <InputError message={errors.notes} />
                    </div>
                </div>
            </section>

            <section class="rounded-xl border border-border bg-card p-6">
                <div class="mb-5 space-y-0.5">
                    <h2 class="text-sm font-semibold">Receipt</h2>
                    <p class="text-xs text-muted-foreground">
                        PDF, JPG, PNG or WebP up to 10 MB. Stored privately.
                    </p>
                </div>

                {#if existingReceipt && expense}
                    <div
                        class="mb-4 flex flex-wrap items-center justify-between gap-3 rounded-lg border border-border bg-muted/40 p-3"
                    >
                        <a
                            href={receiptRoute(expense.id).url}
                            class="break-all text-sm font-medium text-brand-indigo-deep hover:underline"
                        >
                            {existingReceipt}
                        </a>
                        <label class="flex items-center gap-2 text-xs">
                            <input
                                type="checkbox"
                                name="remove_receipt"
                                value="1"
                                bind:checked={removeReceipt}
                                class="size-4 rounded border-input accent-primary"
                            />
                            Remove receipt
                        </label>
                    </div>
                {/if}

                <div class="grid gap-2">
                    <Label for="receipt">
                        {existingReceipt ? 'Replace receipt' : 'Upload receipt'}
                    </Label>
                    <input
                        id="receipt"
                        name="receipt"
                        type="file"
                        accept=".pdf,.jpg,.jpeg,.png,.webp"
                        class="block w-full cursor-pointer rounded-md border border-input bg-transparent px-3 py-2 text-sm file:mr-3 file:rounded file:border-0 file:bg-muted file:px-3 file:py-1.5 file:text-xs file:font-medium"
                    />
                    <InputError message={errors.receipt} />
                </div>
            </section>
        </div>

        <div class="mt-6 flex items-center gap-2">
            <Button type="submit" disabled={processing}>
                {processing ? 'Saving…' : submitLabel}
            </Button>

            <Button variant="ghost" asChild>
                {#snippet children(props)}
                    <Link {...props} href={cancelHref} class={props.class}>
                        Cancel
                    </Link>
                {/snippet}
            </Button>
        </div>
    {/snippet}
</Form>
