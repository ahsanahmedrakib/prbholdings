@php
    $editing = $member->exists;
@endphp

<form method="POST" action="{{ $editing ? route('admin.team.update', $member) : route('admin.team.store') }}"
    enctype="multipart/form-data" @submit.prevent="$store.adminModal.submit($el)">
    @csrf
    @if ($editing)
        @method('PUT')
    @endif

    <div class="grid gap-6 lg:grid-cols-[1fr_18rem]">
        <div class="space-y-4">
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label class="admin-label" for="name">Full name *</label>
                    <input class="admin-input" type="text" id="name" name="name" value="{{ old('name', $member->name) }}" placeholder="e.g. Aminur Rashid" required>
                </div>

                <div>
                    <label class="admin-label" for="designation">Designation</label>
                    <input class="admin-input" type="text" id="designation" name="designation" value="{{ old('designation', $member->designation) }}" placeholder="e.g. Chairman & CEO">
                </div>

                <div>
                    <label class="admin-label" for="category">Team *</label>
                    <select class="admin-input" id="category" name="category" required>
                        @foreach ($categories as $value => $label)
                            <option value="{{ $value }}" @selected(old('category', $member->category) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="admin-label" for="email">Email</label>
                    <input class="admin-input" type="email" id="email" name="email" value="{{ old('email', $member->email) }}" placeholder="name@prbholdingsbd.com">
                </div>

                <div>
                    <label class="admin-label" for="phone">Phone</label>
                    <input class="admin-input" type="text" id="phone" name="phone" value="{{ old('phone', $member->phone) }}" placeholder="+880...">
                </div>

                <div class="sm:col-span-2">
                    <label class="admin-label" for="linkedin">LinkedIn URL</label>
                    <input class="admin-input" type="url" id="linkedin" name="linkedin" value="{{ old('linkedin', $member->linkedin) }}" placeholder="https://www.linkedin.com/in/...">
                </div>

                <div class="sm:col-span-2">
                    <label class="admin-label" for="bio">Biography</label>
                    <textarea class="admin-input min-h-40 resize-y" id="bio" name="bio" placeholder="A short professional biography...">{{ old('bio', $member->bio) }}</textarea>
                </div>
            </div>
        </div>

        <div class="space-y-4 self-start rounded-2xl border border-ink-900/5 bg-ink-50/60 p-4 lg:sticky lg:top-4">
            <p class="text-xs font-extrabold text-ink-900">Photo & Publishing</p>

            @if ($member->image_url)
                <img src="{{ $member->image_url }}" alt="{{ $member->name }}" class="size-20 rounded-2xl object-cover ring-2 ring-brand-100">
            @else
                <span class="grid size-20 place-items-center rounded-2xl bg-brand-700 text-lg font-extrabold text-white">{{ $member->initials ?: 'PRB' }}</span>
            @endif

            <div>
                <label class="admin-label" for="image_file">Upload photo</label>
                <input class="admin-input py-2 text-xs file:mr-3 file:rounded-lg file:border-0 file:bg-brand-50 file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-brand-800" type="file" id="image_file" name="image_file" accept="image/*">
            </div>

            <div>
                <label class="admin-label" for="sort_order">Sort order</label>
                <input class="admin-input" type="number" min="0" id="sort_order" name="sort_order" value="{{ old('sort_order', $member->sort_order ?? 0) }}">
            </div>

            <label class="flex items-center gap-3 rounded-xl border border-ink-900/5 bg-white p-3">
                <input type="checkbox" name="is_active" value="1" class="size-4 rounded border-ink-300 text-brand-700 focus:ring-brand-500" @checked(old('is_active', $editing ? $member->is_active : true))>
                <span class="text-xs font-extrabold text-ink-700">Active / Visible</span>
            </label>

            <div class="space-y-2">
                <button type="submit" class="admin-btn admin-btn-primary w-full py-3">
                    <x-icon name="check" class="size-4" /> {{ $editing ? 'Save Changes' : 'Create Member' }}
                </button>
                <button type="button" @click="$store.adminModal.close()" class="admin-btn admin-btn-light w-full py-3">Cancel</button>
            </div>
        </div>
    </div>
</form>
