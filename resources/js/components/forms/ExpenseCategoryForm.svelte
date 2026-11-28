<script lang="ts">
    import { Form, Link } from '@inertiajs/svelte';
    import InputError from '@/components/InputError.svelte';
    import { Button } from '@/components/ui/button';
    import { Input } from '@/components/ui/input';
    import { Label } from '@/components/ui/label';
    import type { ExpenseCategoryOption } from '@/types';

    let {
        action,
        method,
        category,
        cancelHref,
        submitLabel,
    }: {
        action: string;
        method: 'post' | 'put';
        category?: ExpenseCategoryOption;
        cancelHref: string;
        submitLabel: string;
    } = $props();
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

        <div
            class="grid gap-5 rounded-xl border border-border bg-card p-6 md:grid-cols-2"
        >
            <div class="grid gap-2 md:col-span-2">
                <Label for="name">Name</Label>
                <Input
                    id="name"
                    name="name"
                    value={category?.name ?? ''}
                    required
                />
                <InputError message={errors.name} />
            </div>

            <div class="grid gap-2">
                <Label for="sort_order">Sort order</Label>
                <Input
                    id="sort_order"
                    name="sort_order"
                    type="number"
                    min="0"
                    value={category?.sort_order ?? 0}
                />
                <InputError message={errors.sort_order} />
            </div>

            <label class="flex items-center gap-3 self-end pb-2">
                <input
                    type="checkbox"
                    name="is_active"
                    value="1"
                    checked={category?.is_active ?? true}
                    class="size-4 rounded border-input accent-primary"
                />
                <span class="text-sm font-medium">Active</span>
            </label>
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
