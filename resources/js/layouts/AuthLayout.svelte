<script lang="ts">
    import { page } from '@inertiajs/svelte';
    import type { Snippet } from 'svelte';

    let { children }: { children?: Snippet } = $props();
</script>

<main
    class="flex min-h-svh flex-col items-center justify-center bg-muted px-4 py-8"
>
    <div class="w-full max-w-md rounded-lg border bg-card p-6 sm:p-8">
        <p class="text-center font-bold text-primary">
            {page.props.office.name}
        </p>
        {@render children?.()}
    </div>
</main>
