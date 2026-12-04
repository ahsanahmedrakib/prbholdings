@extends('layouts.admin')

@section('title', 'Amenities')

@section('content')
    <div class="mb-5 flex flex-col items-start gap-3 sm:flex-row sm:items-center sm:justify-between">
        <p class="min-w-0 text-xs text-ink-500">Signature amenities shown on the homepage and project pages.</p>
        <button type="button" @click="$store.adminModal.show('{{ route('admin.amenities.create') }}', 'New Amenity')" class="admin-btn admin-btn-primary w-full shrink-0 sm:w-auto">
            <x-icon name="plus" class="size-4" /> Add Amenity
        </button>
    </div>

    <div class="overflow-hidden rounded-2xl border border-ink-900/5 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-0 text-left text-sm">
                <thead class="border-b border-ink-900/5 bg-ink-50/70">
                    <tr class="text-[10px] font-extrabold uppercase tracking-[0.18em] text-ink-400 sm:text-[9px]">
                        <th class="px-3 py-3.5 sm:px-5">Amenity</th>
                        <th class="hidden px-3 py-3.5 md:table-cell sm:px-4">Description</th>
                        <th class="hidden px-3 py-3.5 lg:table-cell sm:px-4">Order</th>
                        <th class="px-3 py-3.5 sm:px-4">Status</th>
                        <th class="px-3 py-3.5 text-right sm:px-5">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ink-900/5">
                    @forelse ($amenities as $amenity)
                        <tr class="transition hover:bg-ink-50/50">
                            <td class="px-3 py-3.5 sm:px-5">
                                <div class="flex items-center gap-2 sm:gap-3">
                                    <span class="grid size-9 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-700 sm:size-10"><x-icon :name="$amenity->icon" class="size-5" /></span>
                                    <span class="min-w-0 wrap-break-word text-xs font-extrabold text-ink-900">{{ $amenity->title }}</span>
                                </div>
                            </td>
                            <td class="hidden max-w-xs px-3 py-3.5 text-xs text-ink-500 md:table-cell sm:px-4">{{ Str::limit($amenity->description, 80) ?: '—' }}</td>
                            <td class="hidden px-3 py-3.5 text-xs text-ink-500 lg:table-cell sm:px-4">{{ $amenity->sort_order }}</td>
                            <td class="px-3 py-3.5 sm:px-4">
                                <x-admin-active-toggle :url="route('admin.amenities.toggle', $amenity)" :active="$amenity->is_active" :label="$amenity->title" />
                            </td>
                            <td class="px-3 py-3.5 sm:px-5">
                                <div class="flex items-center justify-end gap-2">
                                    <x-admin-action-button variant="view" icon="eye" label="View" x-on:click="$store.adminModal.show('{{ route('admin.amenities.show', $amenity) }}', 'Amenity')" />
                                    <x-admin-action-button variant="edit" icon="edit" label="Edit" x-on:click="$store.adminModal.show('{{ route('admin.amenities.edit', $amenity) }}', 'Edit Amenity')" />
                                    <form method="POST" action="{{ route('admin.amenities.destroy', $amenity) }}" onsubmit="return confirm('Delete this amenity?');">
                                        @csrf
                                        @method('DELETE')
                                        <x-admin-action-button type="submit" variant="delete" icon="trash" label="Delete" />
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-16 text-center">
                                <span class="mx-auto grid size-12 place-items-center rounded-full bg-ink-50 text-ink-400"><x-icon name="sparkles" class="size-5" /></span>
                                <p class="mt-3 text-sm font-semibold text-ink-600">No amenities yet</p>
                                <button type="button" @click="$store.adminModal.show('{{ route('admin.amenities.create') }}', 'New Amenity')" class="admin-btn admin-btn-primary mt-4">Add an amenity</button>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-5">{{ $amenities->links() }}</div>
@endsection