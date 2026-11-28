<script module lang="ts">
    import { index as pageIndex } from '@/routes/expenses';

    export const layout = {
        breadcrumbs: [
            {
                title: 'Expenses',
                href: pageIndex(),
            },
            {
                title: 'Add expense',
                href: index(),
            },
        ],
    };
</script>

<script lang="ts">
    import AppHead from '@/components/AppHead.svelte';
    import AppPage from '@/components/AppPage.svelte';
    import ExpenseForm from '@/components/forms/ExpenseForm.svelte';
    import { index, store } from '@/routes/expenses';
    import type {
        ExpenseCategoryOption,
        PaymentMethodOption,
    } from '@/types';

    let {
        categories = [],
        paymentMethods = [],
    }: {
        categories?: ExpenseCategoryOption[];
        paymentMethods?: PaymentMethodOption[];
    } = $props();
</script>

<AppHead title="Add expense" />

<AppPage
    title="Add expense"
    description="Record a paid business cost."
>
    <div class="max-w-3xl">
        <ExpenseForm
            action={store().url}
            method="post"
            {categories}
            {paymentMethods}
            cancelHref={index().url}
            submitLabel="Save expense"
        />
    </div>
</AppPage>
