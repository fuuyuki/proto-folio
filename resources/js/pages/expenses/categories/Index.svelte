<script module lang="ts">
    import { index as pageIndex } from '@/routes/expense-categories';

    export const layout = {
        breadcrumbs: [
            {
                title: 'Expenses',
                href: '/expenses',
            },
            {
                title: 'Categories',
                href: pageIndex(),
            },
        ],
    };
</script>

<script lang="ts">
    import { Link } from '@inertiajs/svelte';
    import Plus from '@lucide/svelte/icons/plus';
    import Tags from '@lucide/svelte/icons/tags';
    import AppHead from '@/components/AppHead.svelte';
    import AppPage from '@/components/AppPage.svelte';
    import ConfirmDeleteButton from '@/components/ConfirmDeleteButton.svelte';
    import EmptyState from '@/components/EmptyState.svelte';
    import { Badge } from '@/components/ui/badge';
    import { Button } from '@/components/ui/button';
    import {
        create,
        destroy,
        edit,
        index,
    } from '@/routes/expense-categories';
    import type { ExpenseCategoryOption } from '@/types';

    let {
        categories,
    }: {
        categories: ExpenseCategoryOption[];
    } = $props();
</script>

<AppHead title="Expense categories" />

<AppPage
    title="Expense categories"
    description="Group spending so reports and the dashboard stay readable."
>
    {#snippet actions()}
        <Button asChild>
            {#snippet children(props)}
                <Link {...props} href={create().url} class={props.class}>
                    <Plus class="size-4" />
                    New category
                </Link>
            {/snippet}
        </Button>
    {/snippet}

    {#if categories.length === 0}
        <EmptyState
            icon={Tags}
            title="No expense categories yet"
            description="Create categories like Supplies, Shipping, or Rent."
        />
    {:else}
        <div class="overflow-x-auto rounded-xl border border-border bg-card">
            <table class="w-full text-sm">
                <thead
                    class="border-b border-border bg-table-head text-left text-xs tracking-wide text-muted-foreground uppercase"
                >
                    <tr>
                        <th class="px-4 py-3 font-medium">Category</th>
                        <th class="px-4 py-3 text-right font-medium">Expenses</th>
                        <th class="px-4 py-3 font-medium">Status</th>
                        <th class="px-4 py-3 text-right font-medium">Sort</th>
                        <th class="px-4 py-3 text-right font-medium">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    {#each categories as category (category.id)}
                        <tr class="hover:bg-row-hover">
                            <td class="px-4 py-3 font-medium">
                                {category.name}
                            </td>
                            <td class="px-4 py-3 text-right tabular-nums">
                                {category.expenses_count ?? 0}
                            </td>
                            <td class="px-4 py-3">
                                <Badge
                                    variant={category.is_active
                                        ? 'secondary'
                                        : 'outline'}
                                >
                                    {category.is_active ? 'Active' : 'Inactive'}
                                </Badge>
                            </td>
                            <td class="px-4 py-3 text-right text-muted-foreground">
                                {category.sort_order}
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-1">
                                    <Button variant="ghost" size="sm" asChild>
                                        {#snippet children(props)}
                                            <Link
                                                {...props}
                                                href={edit(category.id).url}
                                                class={props.class}
                                            >
                                                Edit
                                            </Link>
                                        {/snippet}
                                    </Button>

                                    <ConfirmDeleteButton
                                        action={destroy(category.id).url}
                                        title={`Delete ${category.name}?`}
                                        description="Expenses in this category stay, but become uncategorized."
                                    />
                                </div>
                            </td>
                        </tr>
                    {/each}
                </tbody>
            </table>
        </div>
    {/if}
</AppPage>
