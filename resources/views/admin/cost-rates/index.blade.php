<x-layouts.admin title="Kadar Kos">
    <x-slot:breadcrumb>
        <span class="font-medium text-foreground">Kadar Kos</span>
    </x-slot:breadcrumb>

    <div>
        <h1 class="text-2xl font-bold tracking-tight">Kadar Kos</h1>
        <p class="mt-1 text-sm text-muted-foreground">Tetapkan kadar kos per kaki persegi mengikut negeri dan jenis rumah</p>
    </div>

    <div class="mt-6">
        @livewire('cost-rate-editor')
    </div>
</x-layouts.admin>
