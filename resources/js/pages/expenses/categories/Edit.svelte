<script module lang="ts">
    import { index as pageIndex } from '@/routes/expense-categories';

    export const layout = {
        breadcrumbs: [
            {
                title: 'Expense categories',
                href: pageIndex(),
            },
            {
                title: 'Edit category',
                href: index(),
            },
        ],
    };
</script>

<script lang="ts">
    import AppHead from '@/components/AppHead.svelte';
    import AppPage from '@/components/AppPage.svelte';
    import ExpenseCategoryForm from '@/components/forms/ExpenseCategoryForm.svelte';
    import { index, update } from '@/routes/expense-categories';
    import type { ExpenseCategoryOption } from '@/types';

    let {
        category,
    }: {
        category: ExpenseCategoryOption;
    } = $props();
</script>

<AppHead title={`Edit ${category.name}`} />

<AppPage
    title={category.name}
    description="Update this expense category."
>
    <div class="max-w-2xl">
        <ExpenseCategoryForm
            action={update(category.id).url}
            method="put"
            {category}
            cancelHref={index().url}
            submitLabel="Save changes"
        />
    </div>
</AppPage>
