<script lang="ts">
    let {
        message = '',
        class: className = '',
    }: {
        message?: string;
        class?: string;
    } = $props();
</script>

{#if message}
    <div class={className} role="alert">
        <p class="text-base text-destructive">{message}</p>
    </div>
{/if}
