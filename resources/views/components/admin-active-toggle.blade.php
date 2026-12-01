@props([
    'url',
    'active' => false,
    'label' => 'item',
])

<button type="button"
    x-data="{
        active: @js((bool) $active),
        label: @js($label),
        loading: false,
        failed: false,
        async toggle() {
            if (this.loading) {
                return;
            }

            this.loading = true;
            this.failed = false;

            try {
                const response = await fetch(@js($url), {
                    method: 'PUT',
                    headers: {
                        Accept: 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
                    },
                });

                if (! response.ok) {
                    throw new Error('Request failed');
                }

                const data = await response.json();
                window.location.href = data.redirect || window.location.href;
            } catch {
                this.failed = true;
            } finally {
                this.loading = false;
            }
        },
    }"
    @click.stop="toggle()"
    role="switch"
    :aria-checked="active ? 'true' : 'false'"
    :aria-label="active ? 'Hide ' + label : 'Activate ' + label"
    :title="failed ? 'Could not update status. Click to retry.' : (active ? 'Active — click to hide' : 'Hidden — click to activate')"
    :disabled="loading"
    {{ $attributes->merge(['class' => 'relative inline-flex h-6 w-11 shrink-0 cursor-pointer items-center rounded-full transition-colors focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-2']) }}
    :class="{ 'bg-brand-600': active, 'bg-ink-300': ! active, 'opacity-60': loading }">
    <span class="inline-block size-5 rounded-full bg-white shadow-sm transition-transform"
        :class="active ? 'translate-x-5' : 'translate-x-0.5'"></span>
</button>
