<div class="grid gap-5 lg:grid-cols-[14rem_1fr]">
    <div class="overflow-hidden rounded-2xl border border-ink-900/10 bg-ink-50">
        @if ($member->image_url)
            <img src="{{ $member->image_url }}" alt="{{ $member->name }}" class="h-full max-h-[60vh] w-full object-cover">
        @else
            <div class="grid aspect-4/5 place-items-center bg-brand-700 text-4xl font-extrabold text-white">{{ $member->initials ?: 'PRB' }}</div>
        @endif
    </div>

    <div class="space-y-3">
        <div class="rounded-2xl border border-ink-900/5 bg-ink-50/60 p-4">
            <p class="font-display text-2xl text-ink-900">{{ $member->name }}</p>
            <p class="text-xs font-bold uppercase tracking-[0.14em] text-accent-600">{{ $member->designation ?: 'Team member' }}</p>
            <span class="mt-2 inline-flex rounded-full bg-brand-50 px-2.5 py-1 text-[9px] font-extrabold uppercase tracking-wide text-brand-800">{{ $member->category_label }}</span>
            @if ($member->bio)
                <p class="mt-3 text-sm leading-relaxed text-ink-600">{{ $member->bio }}</p>
            @endif
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div class="rounded-2xl border border-ink-900/5 bg-ink-50/60 p-4">
                <p class="admin-label">Sort order</p>
                <p class="text-sm font-extrabold text-ink-900">{{ $member->sort_order }}</p>
            </div>
            <div class="rounded-2xl border border-ink-900/5 bg-ink-50/60 p-4">
                <p class="admin-label">Status</p>
                <p class="text-sm font-extrabold {{ $member->is_active ? 'text-brand-700' : 'text-ink-500' }}">{{ $member->is_active ? 'Active' : 'Hidden' }}</p>
            </div>
        </div>

        <div class="rounded-2xl border border-ink-900/5 bg-ink-50/60 p-4">
            <p class="admin-label">Contact</p>
            <div class="space-y-1 text-sm text-ink-700">
                <p>{{ $member->email ?: 'No email' }}</p>
                <p>{{ $member->phone ?: 'No phone' }}</p>
                @if ($member->linkedin)
                    <a href="{{ $member->linkedin }}" target="_blank" rel="noopener" class="break-all text-brand-700 hover:text-accent-600">{{ $member->linkedin }}</a>
                @endif
            </div>
        </div>

        <div class="flex flex-wrap gap-2 pt-1">
            <button type="button"
                @click="$store.adminModal.show('{{ route('admin.team.edit', $member) }}', 'Edit Team Member')"
                class="admin-btn admin-btn-primary">
                <x-icon name="edit" class="size-4" /> Edit
            </button>
            <button type="button" @click="$store.adminModal.close()" class="admin-btn admin-btn-light">Close</button>
        </div>
    </div>
</div>
