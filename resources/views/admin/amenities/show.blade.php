<div class="grid gap-5 lg:grid-cols-[1fr_16rem]">
    <div class="admin-card">
        <div class="flex items-center gap-4">
            <span class="grid size-14 place-items-center rounded-2xl bg-brand-700 text-white shadow-lg shadow-brand-900/20">
                <x-icon :name="$amenity->icon" class="size-7" />
            </span>
            <div class="min-w-0">
                <p class="font-display text-xl text-ink-900">{{ $amenity->title }}</p>
                <p class="text-xs text-ink-400">Amenity</p>
            </div>
        </div>
        <p class="mt-5 rounded-2xl border border-ink-900/5 bg-ink-50/50 p-5 text-sm leading-relaxed text-ink-700">
            {{ $amenity->description ?: 'No description provided.' }}
        </p>
    </div>

    <div class="space-y-3">
        <div class="grid grid-cols-2 gap-3">
            <div class="rounded-2xl border border-ink-900/5 bg-ink-50/60 p-4">
                <p class="admin-label">Sort order</p>
                <p class="text-sm font-extrabold text-ink-900">{{ $amenity->sort_order }}</p>
            </div>
            <div class="rounded-2xl border border-ink-900/5 bg-ink-50/60 p-4">
                <p class="admin-label">Status</p>
                <p class="text-sm font-extrabold {{ $amenity->is_active ? 'text-brand-700' : 'text-ink-500' }}">{{ $amenity->is_active ? 'Active' : 'Hidden' }}</p>
            </div>
        </div>

        <div class="flex flex-wrap gap-2 pt-1">
            <button type="button"
                @click="$store.adminModal.show('{{ route('admin.amenities.edit', $amenity) }}', 'Edit Amenity')"
                class="admin-btn admin-btn-primary">
                <x-icon name="edit" class="size-4" /> Edit
            </button>
            <button type="button" @click="$store.adminModal.close()" class="admin-btn admin-btn-light">Close</button>
        </div>
    </div>
</div>
