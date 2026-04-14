<x-layouts.admin title="Sunting Pelan Lantai">
    <x-slot:breadcrumb>
        <a href="{{ route('admin.house-types.index') }}" class="transition-colors hover:text-foreground">Jenis Rumah</a>
        <svg class="size-3.5 text-muted-foreground/50" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
        <span class="font-medium text-foreground">{{ $floorPlan->variant_name }}</span>
    </x-slot:breadcrumb>

    <h1 class="text-2xl font-bold tracking-tight">Sunting Pelan Lantai</h1>

    <x-ui.card class="mt-6 max-w-2xl">
        <form method="POST" action="{{ route('admin.floor-plans.update', $floorPlan) }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            <x-ui.card-content class="pt-6">@include('admin.floor-plans._form')</x-ui.card-content>
            <x-ui.card-footer class="gap-3 border-t border-border pt-6">
                <button type="submit" class="btn-primary rounded-lg">Kemas Kini</button>
                <a href="{{ route('admin.house-types.edit', $floorPlan->houseType) }}" class="btn-outline rounded-lg">Batal</a>
            </x-ui.card-footer>
        </form>
    </x-ui.card>
</x-layouts.admin>
