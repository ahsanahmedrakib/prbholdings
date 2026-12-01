<div class="grid gap-5 lg:grid-cols-[1.4fr_1fr]">
    <div class="overflow-hidden rounded-2xl border border-ink-900/10 bg-ink-50">
        <img src="{{ $image->image_url }}" alt="{{ $image->caption }}" class="h-full max-h-[60vh] w-full object-contain">
    </div>

    <div class="space-y-3">
        <div class="rounded-2xl border border-ink-900/5 bg-ink-50/60 p-4">
            <p class="admin-label">Caption</p>
            <p class="text-sm font-semibold text-ink-800">{{ $image->caption ?: 'No caption' }}</p>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div class="rounded-2xl border border-ink-900/5 bg-ink-50/60 p-4">
                <p class="admin-label">Sort order</p>
                <p class="text-sm font-extrabold text-ink-900">{{ $image->sort_order }}</p>
            </div>
            <div class="rounded-2xl border border-ink-900/5 bg-ink-50/60 p-4">
                <p class="admin-label">Status</p>
                <p class="text-sm font-extrabold {{ $image->is_active ? 'text-brand-700' : 'text-ink-500' }}">{{ $image->is_active ? 'Active' : 'Hidden' }}</p>
            </div>
        </div>

        <div class="flex flex-wrap gap-2 pt-1">
            <button type="button"
                @click="$store.adminModal.show('{{ route('admin.gallery.edit', $image) }}', 'Edit Gallery Image')"
                class="admin-btn admin-btn-primary">
                <x-icon name="edit" class="size-4" /> Edit
            </button>
            <button type="button" @click="$store.adminModal.close()" class="admin-btn admin-btn-light">Close</button>
        </div>
    </div>
</div>
