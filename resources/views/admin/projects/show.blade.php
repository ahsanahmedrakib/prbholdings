<div class="grid gap-5 lg:grid-cols-[1fr_17rem]">
    <div class="space-y-4">
        <div class="overflow-hidden rounded-2xl border border-ink-900/10 bg-ink-50">
            <img src="{{ $project->cover_image_url }}" alt="{{ $project->name }}" class="max-h-72 w-full object-cover">
        </div>

        <div class="admin-card">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div class="min-w-0">
                    <p class="font-display text-2xl text-ink-900">{{ $project->name }}</p>
                    <p class="mt-1 flex items-center gap-1.5 text-xs text-ink-500">
                        <x-icon name="pin" class="size-3.5 text-gold-500" /> {{ $project->location }}
                    </p>
                </div>
                <span class="inline-flex rounded-full px-2.5 py-1 text-[9px] font-extrabold uppercase tracking-wide ring-1 {{ $project->status_class }}">{{ $project->status_label }}</span>
            </div>

            @if ($project->tagline)
                <p class="mt-3 text-sm italic text-ink-600">{{ $project->tagline }}</p>
            @endif

            @if ($project->description)
                <div class="mt-3 space-y-2 text-sm leading-relaxed text-ink-600">
                    @foreach (collect(preg_split('/\n\s*\n/', (string) $project->description))->map(fn ($p) => trim($p))->filter() as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="grid gap-3 sm:grid-cols-2">
            @foreach ([
                ['label' => 'Nature', 'value' => $project->nature],
                ['label' => 'Storied', 'value' => $project->floors],
                ['label' => 'Land area', 'value' => $project->land_area],
                ['label' => 'Facing', 'value' => $project->facing],
                ['label' => 'Apartments', 'value' => $project->total_apartments],
                ['label' => 'Lifts', 'value' => $project->total_lifts],
                ['label' => 'Handover', 'value' => $project->handover_year],
            ] as $item)
                @if (filled($item['value']))
                    <div class="rounded-2xl border border-ink-900/5 bg-ink-50/60 p-4">
                        <p class="admin-label">{{ $item['label'] }}</p>
                        <p class="text-sm font-semibold text-ink-800">{{ $item['value'] }}</p>
                    </div>
                @endif
            @endforeach
        </div>

        @if (! empty($project->features))
            <div class="admin-card">
                <p class="admin-label">Apartment features</p>
                <div class="mt-2 flex flex-wrap gap-1.5">
                    @foreach ($project->features as $feature)
                        <span class="rounded-full bg-brand-50 px-2.5 py-1 text-[10px] font-bold text-brand-800">{{ $feature }}</span>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <div class="space-y-3">
        <div class="grid grid-cols-2 gap-3">
            <div class="rounded-2xl border border-ink-900/5 bg-ink-50/60 p-4">
                <p class="admin-label">Sort order</p>
                <p class="text-sm font-extrabold text-ink-900">{{ $project->sort_order }}</p>
            </div>
            <div class="rounded-2xl border border-ink-900/5 bg-ink-50/60 p-4">
                <p class="admin-label">Status</p>
                <p class="text-sm font-extrabold {{ $project->is_active ? 'text-brand-700' : 'text-ink-500' }}">{{ $project->is_active ? 'Active' : 'Hidden' }}</p>
            </div>
        </div>

        <div class="rounded-2xl border border-ink-900/5 bg-ink-50/60 p-4">
            <p class="admin-label">Gallery</p>
            <p class="text-sm font-semibold text-ink-800">{{ $project->images->where('type', 'gallery')->count() }} photos · {{ $project->images->where('type', 'floor_plan')->count() }} floor plans</p>
            @if ($project->brochure_file)
                <a href="{{ asset($project->brochure_file) }}" target="_blank" class="mt-2 inline-flex items-center gap-1.5 text-[11px] font-bold text-brand-700 hover:text-accent-600">
                    <x-icon name="document" class="size-3.5" /> View brochure
                </a>
            @endif
        </div>

        <div class="flex flex-col gap-2 pt-1">
            <button type="button"
                @click="$store.adminModal.show('{{ route('admin.projects.edit', $project) }}', 'Edit Project')"
                class="admin-btn admin-btn-primary w-full">
                <x-icon name="edit" class="size-4" /> Edit
            </button>
            <a href="{{ route('projects.show', $project) }}" target="_blank" class="admin-btn admin-btn-light w-full">
                <x-icon name="eye" class="size-4" /> Open on site
            </a>
            <button type="button" @click="$store.adminModal.close()" class="admin-btn admin-btn-light w-full">Close</button>
        </div>
    </div>
</div>
