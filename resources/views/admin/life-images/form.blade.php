@php
    $editing = $image->exists;
@endphp

<form method="POST" action="{{ $editing ? route('admin.life-images.update', $image) : route('admin.life-images.store') }}"
    enctype="multipart/form-data" @submit.prevent="$store.adminModal.submit($el)">
    @csrf
    @if ($editing)
        @method('PUT')
    @endif

    <div class="grid gap-6 lg:grid-cols-[1fr_18rem]">
        <div class="space-y-4">
            @if ($editing)
                <div>
                    <span class="admin-label">Current image</span>
                    <div class="mt-2 aspect-4/3 w-full max-w-sm overflow-hidden rounded-2xl border border-ink-900/10 bg-ink-50">
                        <img src="{{ $image->image_url }}" alt="Life at PRB" class="h-full w-full object-cover">
                    </div>
                    <label class="admin-label mt-4" for="image_file">Replace image</label>
                    <input class="admin-input py-2 text-xs file:mr-3 file:rounded-lg file:border-0 file:bg-brand-50 file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-brand-800" type="file" id="image_file" name="image_file" accept="image/*">
                </div>
            @else
                <div>
                    <label class="admin-label" for="images">Images *</label>
                    <input class="admin-input py-2 text-xs file:mr-3 file:rounded-lg file:border-0 file:bg-brand-50 file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-brand-800" type="file" id="images" name="images[]" accept="image/*" multiple required>
                    <p class="mt-1.5 text-[11px] text-ink-400">Select one or more photos. Each becomes a separate item.</p>
                </div>
            @endif

            <div>
                <label class="admin-label" for="caption">Caption <span class="font-medium normal-case tracking-normal text-ink-400">(optional)</span></label>
                <input class="admin-input" type="text" id="caption" name="caption" value="{{ old('caption', $image->caption) }}" placeholder="e.g. Team get-together">
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="admin-label" for="sort_order">Sort order</label>
                    <input class="admin-input" type="number" min="0" id="sort_order" name="sort_order" value="{{ old('sort_order', $image->sort_order ?? 0) }}">
                </div>
                @if ($editing)
                    <label class="flex items-end gap-3 pb-1">
                        <input type="checkbox" name="is_active" value="1" class="size-4 rounded border-ink-300 text-brand-700 focus:ring-brand-500" @checked(old('is_active', $image->is_active))>
                        <span class="text-xs font-extrabold text-ink-700">Active / Visible</span>
                    </label>
                @endif
            </div>
        </div>

        <div class="space-y-2 self-start rounded-2xl border border-ink-900/5 bg-ink-50/60 p-4 lg:sticky lg:top-4">
            <p class="text-xs font-extrabold text-ink-900">Tips</p>
            <ul class="space-y-1.5 text-[11px] leading-relaxed text-ink-500">
                <li>• Landscape images (4:3) look best in the grid.</li>
                <li>• Sort order controls the display sequence.</li>
                <li>• Hidden images stay in the library but are not shown.</li>
            </ul>
            <div class="mt-4 space-y-2">
                <button type="submit" class="admin-btn admin-btn-primary w-full py-3">
                    <x-icon name="check" class="size-4" /> {{ $editing ? 'Save Image' : 'Upload Images' }}
                </button>
                <button type="button" @click="$store.adminModal.close()" class="admin-btn admin-btn-light w-full py-3">Cancel</button>
            </div>
        </div>
    </div>
</form>
