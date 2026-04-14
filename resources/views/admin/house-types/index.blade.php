<x-layouts.admin title="Jenis Rumah">
    <x-slot:breadcrumb>
        <span class="font-medium text-foreground">Jenis Rumah</span>
    </x-slot:breadcrumb>

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Jenis Rumah</h1>
            <p class="mt-1 text-sm text-muted-foreground">Urus semua jenis rumah dalam sistem</p>
        </div>
        <a href="{{ route('admin.house-types.create') }}" class="btn-primary rounded-lg">
            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
            Tambah
        </a>
    </div>

    <x-ui.card class="mt-6">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-border bg-muted/50">
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-muted-foreground">Nama</th>
                        <th class="px-6 py-3 text-center text-xs font-medium uppercase tracking-wider text-muted-foreground">Tingkat</th>
                        <th class="px-6 py-3 text-center text-xs font-medium uppercase tracking-wider text-muted-foreground">Keluasan (kps)</th>
                        <th class="px-6 py-3 text-center text-xs font-medium uppercase tracking-wider text-muted-foreground">Bilik</th>
                        <th class="px-6 py-3 text-center text-xs font-medium uppercase tracking-wider text-muted-foreground">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-muted-foreground">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @forelse ($houseTypes as $ht)
                        <tr class="transition-colors hover:bg-muted/30">
                            <td class="px-6 py-3">
                                <div class="flex items-center gap-3">
                                    @if ($ht->thumbnail)
                                        <img src="{{ Storage::url($ht->thumbnail) }}" alt="" class="size-10 rounded-lg object-cover shadow-sm">
                                    @else
                                        <div class="flex size-10 items-center justify-center rounded-lg bg-muted">
                                            <svg class="size-5 text-muted-foreground/50" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" /></svg>
                                        </div>
                                    @endif
                                    <div>
                                        <p class="font-medium">{{ $ht->name }}</p>
                                        <p class="text-xs text-muted-foreground">{{ $ht->slug }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-3 text-center">{{ $ht->floors }}</td>
                            <td class="px-6 py-3 text-center">{{ number_format($ht->min_sqft) }} – {{ number_format($ht->max_sqft) }}</td>
                            <td class="px-6 py-3 text-center">{{ $ht->default_rooms }}</td>
                            <td class="px-6 py-3 text-center">
                                <form method="POST" action="{{ route('admin.house-types.toggle-active', $ht) }}" class="inline">
                                    @csrf @method('PATCH')
                                    <button type="submit">
                                        <x-ui.badge :variant="$ht->is_active ? 'success' : 'secondary'">{{ $ht->is_active ? 'Aktif' : 'Tidak Aktif' }}</x-ui.badge>
                                    </button>
                                </form>
                            </td>
                            <td class="px-6 py-3 text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('admin.house-types.edit', $ht) }}" class="btn-ghost btn-xs rounded-lg text-muted-foreground">Sunting</a>
                                    <form method="POST" action="{{ route('admin.house-types.destroy', $ht) }}" onsubmit="return confirm('Adakah anda pasti mahu padam {{ $ht->name }}?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn-ghost btn-xs rounded-lg text-destructive">Padam</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-muted-foreground">Tiada jenis rumah lagi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-ui.card>
</x-layouts.admin>
