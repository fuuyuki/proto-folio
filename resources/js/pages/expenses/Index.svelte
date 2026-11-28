<script module lang="ts">
    import { index as expensesIndex } from '@/routes/expenses';

    export const layout = {
        breadcrumbs: [
            {
                title: 'Expenses',
                href: expensesIndex(),
            },
        ],
    };
</script>

<script lang="ts">
    import { Link, router } from '@inertiajs/svelte';
    import Plus from '@lucide/svelte/icons/plus';
    import Tags from '@lucide/svelte/icons/tags';
    import Wallet from '@lucide/svelte/icons/wallet';
    import AppHead from '@/components/AppHead.svelte';
    import AppPage from '@/components/AppPage.svelte';
    import ConfirmDeleteButton from '@/components/ConfirmDeleteButton.svelte';
    import EmptyState from '@/components/EmptyState.svelte';
    import Pagination from '@/components/Pagination.svelte';
    import { Button } from '@/components/ui/button';
    import { Input } from '@/components/ui/input';
    import { Label } from '@/components/ui/label';
    import { NativeSelect } from '@/components/ui/native-select';
    import { formatMoney } from '@/lib/currency';
    import { index as categoriesIndex } from '@/routes/expense-categories';
    import {
        create,
        destroy,
        edit,
        index,
        receipt as receiptRoute,
    } from '@/routes/expenses';
    import type {
        Expense,
        ExpenseCategoryOption,
        Paginated,
    } from '@/types';

    let {
        expenses,
        filters,
        categories,
        total,
        count,
    }: {
        expenses: Paginated<Expense>;
        filters: {
            from: string;
            to: string;
            search: string;
            category: string;
        };
        categories: ExpenseCategoryOption[];
        total: number;
        count: number;
    } = $props();

    function applyFilters(event: SubmitEvent): void {
        event.preventDefault();

        const data = new FormData(event.currentTarget as HTMLFormElement);
        const params: Record<string, string> = {};

        for (const [key, value] of data.entries()) {
            const text = String(value).trim();

            if (text !== '') {
                params[key] = text;
            }
        }

        router.get(index().url, params, {
            preserveState: true,
            preserveScroll: true,
            replace: true,
        });
    }

    function formatDate(value: string): string {
        return new Date(`${value.slice(0, 10)}T00:00:00`).toLocaleDateString(
            'id-ID',
            {
                day: '2-digit',
                month: 'short',
                year: 'numeric',
            },
        );
    }
</script>

<AppHead title="Expenses" />

<AppPage
    title="Expenses"
    description="Paid business spending, kept separate from sales revenue."
>
    {#snippet actions()}
        <Button variant="secondary" asChild>
            {#snippet children(props)}
                <Link
                    {...props}
                    href={categoriesIndex().url}
                    class={props.class}
                >
                    <Tags class="size-4" />
                    Categories
                </Link>
            {/snippet}
        </Button>

        <Button asChild>
            {#snippet children(props)}
                <Link {...props} href={create().url} class={props.class}>
                    <Plus class="size-4" />
                    Add expense
                </Link>
            {/snippet}
        </Button>
    {/snippet}

    <div class="grid gap-4 sm:grid-cols-2">
        <section class="rounded-xl border border-border bg-card p-5">
            <p class="text-xs font-medium tracking-wide text-muted-foreground uppercase">
                Total expenses
            </p>
            <p class="mt-1 font-mono text-2xl font-semibold">
                {formatMoney(total)}
            </p>
            <p class="mt-1 text-xs text-muted-foreground">
                {count} record{count === 1 ? '' : 's'} in this period
            </p>
        </section>

        <section class="rounded-xl border border-border bg-card p-5">
            <div class="flex items-start justify-between gap-3">
                <div class="space-y-1">
                    <p class="text-xs font-medium tracking-wide text-muted-foreground uppercase">
                        Period
                    </p>
                    <p class="text-sm font-medium">
                        {formatDate(filters.from)} – {formatDate(filters.to)}
                    </p>
                </div>
                <Wallet class="size-4 shrink-0 text-muted-foreground" />
            </div>
        </section>
    </div>

    <form
        class="grid gap-3 rounded-xl border border-border bg-card p-4 md:grid-cols-12 md:items-end"
        onsubmit={applyFilters}
    >
        <div class="grid gap-2 md:col-span-3">
            <Label for="filter-from">From</Label>
            <Input
                id="filter-from"
                name="from"
                type="date"
                value={filters.from}
            />
        </div>

        <div class="grid gap-2 md:col-span-3">
            <Label for="filter-to">To</Label>
            <Input id="filter-to" name="to" type="date" value={filters.to} />
        </div>

        <div class="grid gap-2 md:col-span-3">
            <Label for="filter-category">Category</Label>
            <NativeSelect
                id="filter-category"
                name="category"
                value={filters.category}
            >
                <option value="">All categories</option>
                {#each categories as category (category.id)}
                    <option value={category.id}>{category.name}</option>
                {/each}
            </NativeSelect>
        </div>

        <div class="grid gap-2 md:col-span-3">
            <Label for="filter-search">Search</Label>
            <Input
                id="filter-search"
                name="search"
                value={filters.search}
                placeholder="Description, vendor, reference…"
            />
        </div>

        <div class="flex flex-wrap gap-2 md:col-span-12">
            <Button type="submit">Apply filters</Button>
            <Button variant="ghost" asChild>
                {#snippet children(props)}
                    <Link {...props} href={index().url} class={props.class}>
                        Reset
                    </Link>
                {/snippet}
            </Button>
        </div>
    </form>

    {#if expenses.data.length === 0}
        <EmptyState
            icon={Wallet}
            title="No expenses in this period"
            description="Adjust the filters or record a paid business cost."
        />
    {:else}
        <div class="overflow-x-auto rounded-xl border border-border bg-card">
            <table class="w-full text-sm">
                <thead
                    class="border-b border-border bg-table-head text-left text-xs tracking-wide text-muted-foreground uppercase"
                >
                    <tr>
                        <th class="px-4 py-3 font-medium">Date</th>
                        <th class="px-4 py-3 font-medium">Category</th>
                        <th class="px-4 py-3 font-medium">Expense</th>
                        <th class="px-4 py-3 font-medium">Payment</th>
                        <th class="px-4 py-3 text-right font-medium">Amount</th>
                        <th class="px-4 py-3 font-medium">Receipt</th>
                        <th class="px-4 py-3 text-right font-medium">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    {#each expenses.data as expense (expense.id)}
                        <tr class="hover:bg-row-hover">
                            <td class="px-4 py-3 whitespace-nowrap text-muted-foreground">
                                {formatDate(expense.expense_date)}
                            </td>
                            <td class="px-4 py-3">
                                {expense.category?.name ?? 'Uncategorized'}
                            </td>
                            <td class="px-4 py-3">
                                <p class="font-medium">
                                    {expense.description}
                                </p>
                                {#if expense.vendor || expense.reference}
                                    <p class="text-xs text-muted-foreground">
                                        {expense.vendor ?? ''}
                                        {#if expense.vendor && expense.reference}
                                            ·
                                        {/if}
                                        {expense.reference ?? ''}
                                    </p>
                                {/if}
                            </td>
                            <td class="px-4 py-3 text-muted-foreground">
                                {expense.payment_method?.name ?? '—'}
                            </td>
                            <td class="px-4 py-3 text-right font-mono tabular-nums">
                                {formatMoney(expense.amount)}
                            </td>
                            <td class="px-4 py-3">
                                {#if expense.receipt_name}
                                    <a
                                        href={receiptRoute(expense.id).url}
                                        class="text-sm font-medium text-brand-indigo-deep hover:underline"
                                    >
                                        Download
                                    </a>
                                {:else}
                                    <span class="text-muted-foreground">—</span>
                                {/if}
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-1">
                                    <Button variant="ghost" size="sm" asChild>
                                        {#snippet children(props)}
                                            <Link
                                                {...props}
                                                href={edit(expense.id).url}
                                                class={props.class}
                                            >
                                                Edit
                                            </Link>
                                        {/snippet}
                                    </Button>

                                    <ConfirmDeleteButton
                                        action={destroy(expense.id).url}
                                        title={`Delete ${expense.description}?`}
                                        description="The expense and its receipt will be removed permanently."
                                    />
                                </div>
                            </td>
                        </tr>
                    {/each}
                </tbody>
            </table>
        </div>

        <Pagination paginator={expenses} itemLabel="expenses" />
    {/if}
</AppPage>
