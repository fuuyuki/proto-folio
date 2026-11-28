<script module lang="ts">
    import { index as pageIndex } from '@/routes/expense-categories';

    export const layout = {
        breadcrumbs: [
            {
                title: 'Expense categories',
                href: pageIndex(),
            },
            {
                title: 'New category',
                href: index(),
            },
        ],
    };
</script>

<script lang="ts">
    import AppHead from '@/components/AppHead.svelte';
    import AppPage from '@/components/AppPage.svelte';
    import ExpenseCategoryForm from '@/components/forms/ExpenseCategoryForm.svelte';
    import { index, store } from '@/routes/expense-categories';
</script>

<AppHead title="New expense category" />

<AppPage
    title="New expense category"
    description="Add a group for business spending."
>
    <div class="max-w-2xl">
        <ExpenseCategoryForm
            action={store().url}
            method="post"
            cancelHref={index().url}
            submitLabel="Save category"
        />
    </div>
</AppPage>
