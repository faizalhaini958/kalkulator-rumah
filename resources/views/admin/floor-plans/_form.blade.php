@php $plan = $floorPlan ?? null; @endphp

<div class="space-y-5">
    <div>
        <label for="variant_name" class="mb-2 block text-sm font-medium">Nama Varian</label>
        <input type="text" name="variant_name" id="variant_name" value="{{ old('variant_name', $plan?->variant_name) }}" required class="input-field" placeholder="cth: 3 Bilik">
        @error('variant_name') <p class="mt-1.5 text-xs text-destructive">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="image" class="mb-2 block text-sm font-medium">Imej Pelan Lantai</label>
        @if ($plan?->image_path)
            <img src="{{ Storage::url($plan->image_path) }}" alt="" class="mb-2 h-32 rounded-xl object-contain shadow-sm">
        @endif
        <input type="file" name="image" id="image" accept="image/jpeg,image/png,image/webp" {{ !$plan ? 'required' : '' }} class="input-field file:mr-4 file:rounded-md file:border-0 file:bg-primary file:px-3 file:py-1 file:text-xs file:font-medium file:text-white">
        @error('image') <p class="mt-1.5 text-xs text-destructive">{{ $message }}</p> @enderror
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <label for="sqft_min" class="mb-2 block text-sm font-medium">Keluasan Min (kps)</label>
            <input type="number" name="sqft_min" id="sqft_min" value="{{ old('sqft_min', $plan?->sqft_min) }}" class="input-field" min="200">
            @error('sqft_min') <p class="mt-1.5 text-xs text-destructive">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="sqft_max" class="mb-2 block text-sm font-medium">Keluasan Maks (kps)</label>
            <input type="number" name="sqft_max" id="sqft_max" value="{{ old('sqft_max', $plan?->sqft_max) }}" class="input-field" max="20000">
            @error('sqft_max') <p class="mt-1.5 text-xs text-destructive">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="flex items-center gap-2.5">
        <input type="hidden" name="is_default" value="0">
        <input type="checkbox" name="is_default" id="is_default" value="1" @checked(old('is_default', $plan?->is_default)) class="size-4 rounded border-input text-primary focus:ring-ring">
        <label for="is_default" class="text-sm font-medium">Pelan Default</label>
    </div>
</div>
