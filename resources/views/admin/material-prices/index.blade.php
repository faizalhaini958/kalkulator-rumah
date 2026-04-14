<x-layouts.admin title="Harga Bahan">
    <x-slot:breadcrumb>
        <span class="font-medium text-foreground">Harga Bahan</span>
    </x-slot:breadcrumb>

    <div>
        <h1 class="text-2xl font-bold tracking-tight">Harga Bahan</h1>
        <p class="mt-1 text-sm text-muted-foreground">Tetapkan harga bahan binaan mengikut negeri</p>
    </div>

    <div class="mt-6">
        @livewire('material-price-editor')
    </div>
</x-layouts.admin>
