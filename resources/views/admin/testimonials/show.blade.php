<div class="grid gap-5 lg:grid-cols-[1fr_16rem]">
    <div class="admin-card">
        <div class="flex items-start gap-4">
            @if ($testimonial->image_url)
                <img src="{{ $testimonial->image_url }}" alt="{{ $testimonial->name }}" class="size-16 shrink-0 rounded-full object-cover ring-4 ring-brand-50">
            @else
                <span class="grid size-16 shrink-0 place-items-center rounded-full bg-brand-700 text-sm font-extrabold text-white">{{ $testimonial->initials }}</span>
            @endif
            <div class="min-w-0">
                <p class="font-display text-xl text-ink-900">{{ $testimonial->name }}</p>
                <p class="text-xs text-ink-400">{{ $testimonial->designation ?: 'Resident' }}</p>
                <div class="mt-2 flex items-center gap-0.5">
                    @for ($i = 1; $i <= 5; $i++)
                        <x-icon name="star" class="size-3.5 {{ $i <= $testimonial->rating ? 'text-gold-500' : 'text-ink-200' }}" />
                    @endfor
                </div>
            </div>
        </div>

        <p class="mt-5 rounded-2xl border border-ink-900/5 bg-ink-50/50 p-5 text-sm leading-relaxed text-ink-700">“{{ $testimonial->message }}”</p>
    </div>

    <div class="space-y-3">
        <div class="rounded-2xl border border-ink-900/5 bg-ink-50/60 p-4">
            <p class="admin-label">Related project</p>
            <p class="text-sm font-semibold text-ink-800">{{ $testimonial->project?->name ?: 'General testimonial' }}</p>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div class="rounded-2xl border border-ink-900/5 bg-ink-50/60 p-4">
                <p class="admin-label">Sort order</p>
                <p class="text-sm font-extrabold text-ink-900">{{ $testimonial->sort_order }}</p>
            </div>
            <div class="rounded-2xl border border-ink-900/5 bg-ink-50/60 p-4">
                <p class="admin-label">Status</p>
                <p class="text-sm font-extrabold {{ $testimonial->is_active ? 'text-brand-700' : 'text-ink-500' }}">{{ $testimonial->is_active ? 'Active' : 'Hidden' }}</p>
            </div>
        </div>

        <div class="flex flex-wrap gap-2 pt-1">
            <button type="button"
                @click="$store.adminModal.show('{{ route('admin.testimonials.edit', $testimonial) }}', 'Edit Testimonial')"
                class="admin-btn admin-btn-primary">
                <x-icon name="edit" class="size-4" /> Edit
            </button>
            <button type="button" @click="$store.adminModal.close()" class="admin-btn admin-btn-light">Close</button>
        </div>
    </div>
</div>
