<script lang="ts">
    import { Link, page, router } from '@inertiajs/svelte';
    import type { Snippet } from 'svelte';
    import { Button } from '@/components/ui/button';
    import { Toaster } from '@/components/ui/sonner';
    import { logout } from '@/routes';
    import { index as bookingsIndex } from '@/routes/admin/bookings';
    import { index as slotsIndex } from '@/routes/admin/slots';

    let { children }: { children?: Snippet } = $props();

    const links = [
        { label: '予約一覧', href: bookingsIndex.url() },
        { label: '受付枠の設定', href: slotsIndex.url() },
    ];

    const currentPath = $derived(page.url.split('?')[0]);

    function handleLogout() {
        // ログアウト後に、予約者の情報がブラウザの履歴に残らないようにする
        router.flushAll();
        router.post(logout.url());
    }
</script>

<div class="flex min-h-svh flex-col">
    <header class="border-b">
        <div
            class="mx-auto flex max-w-6xl flex-wrap items-center gap-x-6 px-4 py-2"
        >
            <p class="font-bold text-primary">{page.props.office.name}</p>
            <nav aria-label="管理メニュー" class="order-last w-full sm:order-0 sm:w-auto">
                <ul class="flex gap-2">
                    {#each links as link (link.href)}
                        <li>
                            <Link
                                href={link.href}
                                aria-current={currentPath === link.href
                                    ? 'page'
                                    : undefined}
                                class="flex min-h-11 items-center border-b-2 border-transparent px-3 hover:border-border aria-[current=page]:border-primary aria-[current=page]:font-bold aria-[current=page]:text-primary"
                            >
                                {link.label}
                            </Link>
                        </li>
                    {/each}
                </ul>
            </nav>
            <Button variant="ghost" class="ml-auto" onclick={handleLogout}>
                ログアウト
            </Button>
        </div>
    </header>
    <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-8">
        {@render children?.()}
    </main>
</div>
<Toaster />
