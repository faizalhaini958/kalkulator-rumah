<div>
    {{-- Controls --}}
    <x-ui.card>
        <x-ui.card-content class="flex flex-wrap items-end gap-4 pt-6">
            <div class="w-48">
                <label class="mb-1.5 block text-sm font-medium">Tarikh Berkuat Kuasa</label>
                <input type="date" wire:model="effectiveDate" class="input-field">
            </div>
        </x-ui.card-content>
    </x-ui.card>

    {{-- Success Message --}}
    @if ($saved)
        <x-ui.alert variant="success" class="mt-4">
            <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
            <span>Harga bahan berjaya disimpan!</span>
        </x-ui.alert>
    @endif

    {{-- Price Matrix --}}
    <x-ui.card class="mt-4">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-border bg-muted/50">
                        <th class="sticky left-0 bg-muted/50 px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-muted-foreground">Bahan</th>
                        <th class="sticky left-[120px] bg-muted/50 px-3 py-3 text-left text-xs font-medium uppercase tracking-wider text-muted-foreground">Unit</th>
                        @foreach ($states as $state)
                            <th class="min-w-[100px] px-3 py-3 text-center text-xs font-medium uppercase tracking-wider text-muted-foreground">{{ $state['name'] }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @foreach ($materials as $mat)
                        <tr class="transition-colors hover:bg-muted/30">
                            <td class="sticky left-0 bg-card px-4 py-2 font-medium">{{ $mat['name'] }}</td>
                            <td class="sticky left-[120px] bg-card px-3 py-2 text-xs text-muted-foreground">{{ $mat['unit'] }}</td>
                            @foreach ($states as $state)
                                <td class="px-2 py-1.5">
                                    <input
                                        type="number"
                                        step="0.01"
                                        min="0"
                                        wire:model="prices.{{ $mat['id'] }}.{{ $state['id'] }}"
                                        class="input-field w-full text-center text-xs"
                                        placeholder="0.00"
                                    >
                                    @error("prices.{$mat['id']}.{$state['id']}")
                                        <p class="mt-0.5 text-[10px] text-destructive">{{ $message }}</p>
                                    @enderror
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-ui.card>

    {{-- Actions --}}
    <div class="mt-4 flex justify-end">
        <button wire:click="save" wire:loading.attr="disabled" class="btn-primary rounded-lg">
            <span wire:loading.remove wire:target="save">Simpan Harga</span>
            <span wire:loading wire:target="save" class="flex items-center gap-2">
                <svg class="size-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                Menyimpan...
            </span>
        </button>
    </div>
</div>
