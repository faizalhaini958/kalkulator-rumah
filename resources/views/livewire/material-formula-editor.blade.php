<div>
    {{-- Success Message --}}
    @if ($saved)
        <x-ui.alert variant="success" class="mb-4">
            <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
            <span>Formula bahan berjaya disimpan!</span>
        </x-ui.alert>
    @endif

    <x-ui.card>
        <x-ui.card-header>
            <x-ui.card-title class="text-base">Formula Bahan</x-ui.card-title>
            <x-ui.card-description>Tetapkan kuantiti bahan per kaki persegi untuk jenis rumah ini</x-ui.card-description>
        </x-ui.card-header>
        <x-ui.card-content>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-border bg-muted/50">
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-muted-foreground">Bahan</th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-muted-foreground">Unit</th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-muted-foreground">Kuantiti / kps</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @foreach ($materials as $mat)
                            <tr class="transition-colors hover:bg-muted/30">
                                <td class="px-4 py-2 font-medium">{{ $mat['name'] }}</td>
                                <td class="px-4 py-2 text-xs text-muted-foreground">{{ $mat['unit'] }}</td>
                                <td class="px-4 py-1.5">
                                    <input
                                        type="number"
                                        step="0.0001"
                                        min="0"
                                        wire:model="formulas.{{ $mat['id'] }}"
                                        class="input-field w-32 text-xs"
                                        placeholder="0.0000"
                                    >
                                    @error("formulas.{$mat['id']}")
                                        <p class="mt-0.5 text-[10px] text-destructive">{{ $message }}</p>
                                    @enderror
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-ui.card-content>
        <x-ui.card-footer class="flex justify-end">
            <button wire:click="save" wire:loading.attr="disabled" class="btn-primary rounded-lg">
                <span wire:loading.remove wire:target="save">Simpan Formula</span>
                <span wire:loading wire:target="save" class="flex items-center gap-2">
                    <svg class="size-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                    Menyimpan...
                </span>
            </button>
        </x-ui.card-footer>
    </x-ui.card>
</div>
