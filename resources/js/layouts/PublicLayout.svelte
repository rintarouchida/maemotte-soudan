<script lang="ts">
    import { page } from '@inertiajs/svelte';
    import type { Snippet } from 'svelte';

    let { children }: { children?: Snippet } = $props();

    const office = $derived(page.props.office);
</script>

<div class="flex min-h-svh flex-col">
    <header class="border-b">
        <div
            class="mx-auto flex max-w-2xl flex-wrap items-center justify-between gap-x-4 px-4 py-2"
        >
            <p class="font-bold text-primary">{office.name}</p>
            <a
                href="tel:{office.phone}"
                class="flex min-h-11 items-center underline underline-offset-4"
            >
                電話 {office.phone}
            </a>
        </div>
    </header>
    <main class="mx-auto w-full max-w-2xl flex-1 px-4 py-8">
        {@render children?.()}
    </main>
</div>
