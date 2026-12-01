@extends('layouts.admin')

@section('title', 'Life at PRB')

@section('content')
    <div class="mb-5 flex flex-col items-start gap-3 sm:flex-row sm:items-center sm:justify-between">
        <p class="min-w-0 text-xs text-ink-500">Office moments shown on the public Life at PRB page. Upload, reorder, hide or remove them here.</p>
        <button type="button"
            @click="$store.adminModal.show('{{ route('admin.life-images.create') }}', 'Add Life at PRB Images')"
            class="admin-btn admin-btn-primary w-full shrink-0 sm:w-auto">
            <x-icon name="plus" class="size-4" /> Add Images
        </button>
    </div>

    @if ($images->isEmpty())
        <div class="rounded-2xl border border-dashed border-ink-900/15 bg-white px-6 py-20 text-center">
            <span class="mx-auto grid size-12 place-items-center rounded-full bg-ink-50 text-ink-400"><x-icon name="sparkles" class="size-5" /></span>
            <p class="mt-3 text-sm font-semibold text-ink-600">No life at PRB images yet</p>
            <button type="button"
                @click="$store.adminModal.show('{{ route('admin.life-images.create') }}', 'Add Life at PRB Images')"
                class="admin-btn admin-btn-primary mt-4">Upload images</button>
        </div>
    @else
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @foreach ($images as $image)
                <div class="group overflow-hidden rounded-2xl border border-ink-900/5 bg-white shadow-sm">
                    <div class="relative aspect-4/3 overflow-hidden bg-ink-50">
                        <img src="{{ $image->image_url }}" alt="Life at PRB" loading="lazy" class="h-full w-full object-cover">
                        <x-admin-active-toggle :url="route('admin.life-images.toggle', $image)" :active="$image->is_active" label="Life at PRB image" class="absolute left-3 top-3 ring-2 ring-white/70" />
                        <span class="absolute right-3 top-3 inline-flex rounded-full bg-ink-950/70 px-2.5 py-1 text-[9px] font-extrabold uppercase tracking-wide text-white backdrop-blur">
                            #{{ $image->sort_order }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between gap-3 p-4">
                        <p class="min-w-0 flex-1 truncate text-xs font-semibold text-ink-700">{{ $image->caption ?: 'Life at PRB' }}</p>
                        <div class="flex shrink-0 items-center gap-2">
                            <x-admin-action-button variant="view" icon="eye" label="View" x-on:click="$store.adminModal.show('{{ route('admin.life-images.show', $image) }}', 'Life at PRB Image')" />
                            <x-admin-action-button variant="edit" icon="edit" label="Edit" x-on:click="$store.adminModal.show('{{ route('admin.life-images.edit', $image) }}', 'Edit Life at PRB Image')" />
                            <form method="POST" action="{{ route('admin.life-images.destroy', $image) }}" onsubmit="return confirm('Delete this image?');">
                                @csrf
                                @method('DELETE')
                                <x-admin-action-button type="submit" variant="delete" icon="trash" label="Delete" />
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-5">{{ $images->links() }}</div>
    @endif
@endsection
