<script lang="ts">
    import { Form } from '@inertiajs/svelte';
    import AppHead from '@/components/AppHead.svelte';
    import InputError from '@/components/InputError.svelte';
    import PasswordInput from '@/components/PasswordInput.svelte';
    import { Button } from '@/components/ui/button';
    import { Input } from '@/components/ui/input';
    import { Label } from '@/components/ui/label';
    import { Spinner } from '@/components/ui/spinner';
    import { store } from '@/routes/login';
</script>

<AppHead title="ログイン" />

<h1 class="mt-2 mb-6 text-center text-2xl font-bold">管理画面にログイン</h1>

<Form
    {...store.form()}
    resetOnError={['password']}
    class="flex flex-col gap-5"
>
    {#snippet children({ errors, processing })}
        <div class="grid gap-2">
            <Label for="email">メールアドレス</Label>
            <Input
                id="email"
                type="email"
                name="email"
                required
                autocomplete="username"
            />
            <InputError message={errors.email} />
        </div>

        <div class="grid gap-2">
            <Label for="password">パスワード</Label>
            <PasswordInput
                id="password"
                name="password"
                required
                autocomplete="current-password"
            />
            <InputError message={errors.password} />
        </div>

        <label class="flex min-h-11 items-center gap-3">
            <input
                type="checkbox"
                name="remember"
                value="1"
                class="size-5 accent-primary"
            />
            ログイン状態を保持する
        </label>

        <Button type="submit" class="w-full" disabled={processing}>
            {#if processing}<Spinner />{/if}
            ログインする
        </Button>
    {/snippet}
</Form>
