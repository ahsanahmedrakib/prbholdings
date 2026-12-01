<div class="grid gap-5 lg:grid-cols-[1.2fr_1fr]">
    <div class="overflow-hidden rounded-2xl border border-ink-900/10 bg-ink-900">
        <img src="{{ $slide->image_url }}" alt="{{ $slide->title }}" class="h-full max-h-[60vh] w-full object-contain">
    </div>

    <div class="space-y-3">
        <div class="rounded-2xl border border-ink-900/5 bg-ink-50/60 p-4">
            <p class="admin-label">Eyebrow</p>
            <p class="text-sm font-semibold text-ink-800">{{ $slide->eyebrow ?: '—' }}</p>
            <p class="admin-label mt-4">Title</p>
            <p class="font-display text-xl text-ink-900">{{ $slide->title }}</p>
            @if ($slide->subtitle)
                <p class="mt-2 text-xs leading-relaxed text-ink-500">{{ $slide->subtitle }}</p>
            @endif
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div class="rounded-2xl border border-ink-900/5 bg-ink-50/60 p-4">
                <p class="admin-label">Sort order</p>
                <p class="text-sm font-extrabold text-ink-900">{{ $slide->sort_order }}</p>
            </div>
            <div class="rounded-2xl border border-ink-900/5 bg-ink-50/60 p-4">
                <p class="admin-label">Status</p>
                <p class="text-sm font-extrabold {{ $slide->is_active ? 'text-brand-700' : 'text-ink-500' }}">{{ $slide->is_active ? 'Active' : 'Hidden' }}</p>
            </div>
        </div>
        <div class="rounded-2xl border border-ink-900/5 bg-ink-50/60 p-4">
            <p class="admin-label">Call to action</p>
            <p class="text-sm font-semibold text-ink-800">{{ $slide->cta_label ?: 'No CTA' }}</p>
            @if ($slide->cta_url)
                <p class="mt-0.5 break-all text-[11px] text-ink-400">{{ $slide->cta_url }}</p>
            @endif
        </div>

        <div class="flex flex-wrap gap-2 pt-1">
            <button type="button"
                @click="$store.adminModal.show('{{ route('admin.hero-slides.edit', $slide) }}', 'Edit Hero Slide')"
                class="admin-btn admin-btn-primary">
                <x-icon name="edit" class="size-4" /> Edit
            </button>
            <button type="button" @click="$store.adminModal.close()" class="admin-btn admin-btn-light">Close</button>
        </div>
    </div>
</div>
