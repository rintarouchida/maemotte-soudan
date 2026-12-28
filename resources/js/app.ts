import { createInertiaApp } from '@inertiajs/svelte';
import AdminLayout from '@/layouts/AdminLayout.svelte';
import AuthLayout from '@/layouts/AuthLayout.svelte';
import PublicLayout from '@/layouts/PublicLayout.svelte';
import { initializeFlashToast } from '@/lib/flash-toast';

void createInertiaApp({
    layout: (name) => {
        if (name.startsWith('auth/')) {
            return AuthLayout;
        }

        return name.startsWith('admin/') ? AdminLayout : PublicLayout;
    },
    progress: {
        color: '#1d3461',
    },
});

// サーバーから届いた完了メッセージを、画面の隅に表示する
initializeFlashToast();
