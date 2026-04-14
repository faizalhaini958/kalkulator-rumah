<x-layouts.admin title="Tambah Pelan Lantai">
    <x-slot:breadcrumb>
        <a href="{{ route('admin.house-types.index') }}" class="transition-colors hover:text-foreground">Jenis Rumah</a>
        <svg class="size-3.5 text-muted-foreground/50" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
        <a href="{{ route('admin.house-types.edit', $houseType) }}" class="transition-colors hover:text-foreground">{{ $houseType->name }}</a>
        <svg class="size-3.5 text-muted-foreground/50" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
        <span class="font-medium text-foreground">Tambah Pelan</span>
    </x-slot:breadcrumb>

    <h1 class="text-2xl font-bold tracking-tight">Tambah Pelan Lantai</h1>
    <p class="mt-1 text-sm text-muted-foreground">Untuk: {{ $houseType->name }}</p>

    <x-ui.card class="mt-6 max-w-2xl">
        <form method="POST" action="{{ route('admin.house-types.floor-plans.store', $houseType) }}" enctype="multipart/form-data">
            @csrf
            <x-ui.card-content class="pt-6">@include('admin.floor-plans._form')</x-ui.card-content>
            <x-ui.card-footer class="gap-3 border-t border-border pt-6">
                <button type="submit" class="btn-primary rounded-lg">Simpan</button>
                <a href="{{ route('admin.house-types.edit', $houseType) }}" class="btn-outline rounded-lg">Batal</a>
            </x-ui.card-footer>
        </form>
    </x-ui.card>
</x-layouts.admin>
