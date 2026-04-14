@php $ht = $houseType ?? null; @endphp

<div class="space-y-5">
    <div>
        <label for="name" class="mb-2 block text-sm font-medium">Nama</label>
        <input type="text" name="name" id="name" value="{{ old('name', $ht?->name) }}" required class="input-field">
        @error('name') <p class="mt-1.5 text-xs text-destructive">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="description" class="mb-2 block text-sm font-medium">Penerangan</label>
        <textarea name="description" id="description" rows="3" class="textarea-field">{{ old('description', $ht?->description) }}</textarea>
        @error('description') <p class="mt-1.5 text-xs text-destructive">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="thumbnail" class="mb-2 block text-sm font-medium">Gambar Kecil</label>
        @if ($ht?->thumbnail)
            <img src="{{ Storage::url($ht->thumbnail) }}" alt="" class="mb-2 size-20 rounded-xl object-cover shadow-sm">
        @endif
        <input type="file" name="thumbnail" id="thumbnail" accept="image/jpeg,image/png,image/webp" class="input-field file:mr-4 file:rounded-md file:border-0 file:bg-primary file:px-3 file:py-1 file:text-xs file:font-medium file:text-white">
        @error('thumbnail') <p class="mt-1.5 text-xs text-destructive">{{ $message }}</p> @enderror
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <label for="min_sqft" class="mb-2 block text-sm font-medium">Keluasan Min (kps)</label>
            <input type="number" name="min_sqft" id="min_sqft" value="{{ old('min_sqft', $ht?->min_sqft) }}" required min="200" class="input-field">
            @error('min_sqft') <p class="mt-1.5 text-xs text-destructive">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="max_sqft" class="mb-2 block text-sm font-medium">Keluasan Maks (kps)</label>
            <input type="number" name="max_sqft" id="max_sqft" value="{{ old('max_sqft', $ht?->max_sqft) }}" required max="20000" class="input-field">
            @error('max_sqft') <p class="mt-1.5 text-xs text-destructive">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <label for="default_rooms" class="mb-2 block text-sm font-medium">Bilangan Bilik</label>
            <input type="number" name="default_rooms" id="default_rooms" value="{{ old('default_rooms', $ht?->default_rooms) }}" required min="1" max="10" class="input-field">
            @error('default_rooms') <p class="mt-1.5 text-xs text-destructive">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="default_bathrooms" class="mb-2 block text-sm font-medium">Bilangan Bilik Air</label>
            <input type="number" name="default_bathrooms" id="default_bathrooms" value="{{ old('default_bathrooms', $ht?->default_bathrooms) }}" required min="1" max="10" class="input-field">
            @error('default_bathrooms') <p class="mt-1.5 text-xs text-destructive">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label for="floors" class="mb-2 block text-sm font-medium">Bilangan Tingkat</label>
        <select name="floors" id="floors" required class="select-field">
            <option value="1" @selected(old('floors', $ht?->floors) == 1)>Setingkat</option>
            <option value="2" @selected(old('floors', $ht?->floors) == 2)>Dua Tingkat</option>
        </select>
        @error('floors') <p class="mt-1.5 text-xs text-destructive">{{ $message }}</p> @enderror
    </div>

    <div class="flex items-center gap-2.5">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" id="is_active" value="1" @checked(old('is_active', $ht?->is_active ?? true)) class="size-4 rounded border-input text-primary focus:ring-ring">
        <label for="is_active" class="text-sm font-medium">Aktif</label>
    </div>
</div>
