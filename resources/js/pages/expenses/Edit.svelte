<script module lang="ts">
    import { index as pageIndex } from '@/routes/expenses';

    export const layout = {
        breadcrumbs: [
            {
                title: 'Expenses',
                href: pageIndex(),
            },
            {
                title: 'Edit expense',
                href: index(),
            },
        ],
    };
</script>

<script lang="ts">
    import AppHead from '@/components/AppHead.svelte';
    import AppPage from '@/components/AppPage.svelte';
    import ExpenseForm from '@/components/forms/ExpenseForm.svelte';
    import { index, update } from '@/routes/expenses';
    import type {
        Expense,
        ExpenseCategoryOption,
        PaymentMethodOption,
    } from '@/types';

    let {
        expense,
        categories = [],
        paymentMethods = [],
    }: {
        expense: Expense;
        categories?: ExpenseCategoryOption[];
        paymentMethods?: PaymentMethodOption[];
    } = $props();
</script>

<AppHead title="Edit expense" />

<AppPage
    title="Edit expense"
    description="Update this recorded business cost."
>
    <div class="max-w-3xl">
        <ExpenseForm
            action={update(expense.id).url}
            method="put"
            {expense}
            {categories}
            {paymentMethods}
            cancelHref={index().url}
            submitLabel="Save changes"
        />
    </div>
</AppPage>
