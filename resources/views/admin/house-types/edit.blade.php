<x-layouts.admin title="Sunting {{ $houseType->name }}">
    <x-slot:breadcrumb>
        <a href="{{ route('admin.house-types.index') }}" class="transition-colors hover:text-foreground">Jenis Rumah</a>
        <svg class="size-3.5 text-muted-foreground/50" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
        <span class="font-medium text-foreground">{{ $houseType->name }}</span>
    </x-slot:breadcrumb>

    <h1 class="text-2xl font-bold tracking-tight">Sunting: {{ $houseType->name }}</h1>

    <x-ui.card class="mt-6 max-w-2xl">
        <form method="POST" action="{{ route('admin.house-types.update', $houseType) }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            <x-ui.card-content class="pt-6">
                @include('admin.house-types._form')
            </x-ui.card-content>
            <x-ui.card-footer class="gap-3 border-t border-border pt-6">
                <button type="submit" class="btn-primary rounded-lg">Kemas Kini</button>
                <a href="{{ route('admin.house-types.index') }}" class="btn-outline rounded-lg">Batal</a>
            </x-ui.card-footer>
        </form>
    </x-ui.card>

    {{-- Floor Plans --}}
    <div class="mt-10">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-bold">Pelan Lantai</h2>
            <a href="{{ route('admin.house-types.floor-plans.create', $houseType) }}" class="btn-primary btn-sm rounded-lg">
                <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                Tambah Pelan
            </a>
        </div>

        <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($houseType->floorPlans as $plan)
                <x-ui.card class="overflow-hidden">
                    @if ($plan->image_path)
                        <img src="{{ Storage::url($plan->image_path) }}" alt="{{ $plan->variant_name }}" class="h-40 w-full object-cover">
                    @else
                        <div class="flex h-40 items-center justify-center bg-muted"><span class="text-sm text-muted-foreground">Tiada imej</span></div>
                    @endif
                    <x-ui.card-content class="pt-4">
                        <div class="flex items-center gap-2">
                            <p class="font-medium">{{ $plan->variant_name }}</p>
                            @if ($plan->is_default)
                                <x-ui.badge variant="default" class="text-[10px]">Default</x-ui.badge>
                            @endif
                        </div>
                        @if ($plan->sqft_min && $plan->sqft_max)
                            <p class="mt-1 text-xs text-muted-foreground">{{ number_format($plan->sqft_min) }} – {{ number_format($plan->sqft_max) }} kps</p>
                        @endif
                        <div class="mt-3 flex gap-2">
                            <a href="{{ route('admin.floor-plans.edit', $plan) }}" class="btn-outline btn-xs rounded-lg">Sunting</a>
                            <form method="POST" action="{{ route('admin.floor-plans.destroy', $plan) }}" onsubmit="return confirm('Padam pelan ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-ghost btn-xs rounded-lg text-destructive">Padam</button>
                            </form>
                        </div>
                    </x-ui.card-content>
                </x-ui.card>
            @empty
                <p class="col-span-full text-sm text-muted-foreground">Tiada pelan lantai lagi.</p>
            @endforelse
        </div>
    </div>

    {{-- Material Formulas --}}
    <div class="mt-10">
        <h2 class="text-lg font-bold">Formula Bahan</h2>
        <div class="mt-4">
            @livewire('material-formula-editor', ['houseTypeId' => $houseType->id])
        </div>
    </div>
</x-layouts.admin>
