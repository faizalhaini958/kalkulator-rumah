<div class="space-y-6">
    {{-- Grand Total Card --}}
    <x-ui.card class="overflow-hidden">
        <div class="bg-gradient-to-r from-primary to-emerald-500 px-6 py-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-white/80">Anggaran Keseluruhan</p>
                    <p class="mt-1 text-3xl font-bold text-white">RM {{ number_format($grandTotal, 2) }}</p>
                </div>
                <div class="flex size-12 items-center justify-center rounded-xl bg-white/20 backdrop-blur-sm">
                    <svg class="size-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                </div>
            </div>
            <div class="mt-3 flex gap-4 text-sm text-white/70">
                <span>Jumlah: RM {{ number_format($subtotal, 2) }}</span>
                <span>Overhead ({{ $overheadPercent }}%): RM {{ number_format($overheadAmount, 2) }}</span>
            </div>
        </div>
    </x-ui.card>

    {{-- Cost Breakdown --}}
    <x-ui.card>
        <x-ui.card-header class="border-b border-border">
            <div class="flex items-center justify-between">
                <x-ui.card-title>Pecahan Kos</x-ui.card-title>
                <x-ui.badge variant="secondary">{{ count($costCategories) }} kategori</x-ui.badge>
            </div>
        </x-ui.card-header>
        <div class="divide-y divide-border">
            @foreach ($costCategories as $cat)
                @php $pct = $subtotal > 0 ? ($cat['cost'] / $subtotal) * 100 : 0; @endphp
                <div class="flex items-center gap-4 px-6 py-3.5">
                    <div class="flex-1">
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium">{{ $cat['name'] }}</span>
                            <span class="text-sm font-semibold">RM {{ number_format($cat['cost'], 2) }}</span>
                        </div>
                        <div class="mt-2 flex items-center gap-3">
                            <div class="h-1.5 flex-1 overflow-hidden rounded-full bg-muted">
                                <div class="h-full rounded-full bg-primary transition-all duration-500" style="width: {{ min($pct, 100) }}%"></div>
                            </div>
                            <span class="w-10 text-right text-xs text-muted-foreground">{{ number_format($pct, 0) }}%</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="border-t border-border bg-muted/30 px-6 py-3">
            <div class="flex items-center justify-between text-sm">
                <span class="font-medium text-muted-foreground">Jumlah</span>
                <span class="font-bold">RM {{ number_format($subtotal, 2) }}</span>
            </div>
            <div class="mt-1 flex items-center justify-between text-sm">
                <span class="text-muted-foreground">+ Overhead ({{ $overheadPercent }}%)</span>
                <span class="font-medium text-muted-foreground">RM {{ number_format($overheadAmount, 2) }}</span>
            </div>
        </div>
    </x-ui.card>

    {{-- Material Breakdown --}}
    <x-ui.card>
        <x-ui.card-header class="border-b border-border">
            <div class="flex items-center justify-between">
                <x-ui.card-title>Anggaran Bahan</x-ui.card-title>
                <x-ui.badge variant="secondary">{{ count($materials) }} bahan</x-ui.badge>
            </div>
        </x-ui.card-header>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-border bg-muted/50">
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-muted-foreground">Bahan</th>
                        <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-muted-foreground">Kuantiti</th>
                        <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-muted-foreground">Harga/Unit</th>
                        <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-muted-foreground">Jumlah</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @foreach ($materials as $mat)
                        <tr class="transition-colors hover:bg-muted/30">
                            <td class="px-6 py-3">
                                <span class="font-medium">{{ $mat['name'] }}</span>
                                <span class="ml-1 text-muted-foreground">({{ $mat['unit'] }})</span>
                            </td>
                            <td class="px-6 py-3 text-right font-medium">{{ number_format($mat['quantity'], 2) }}</td>
                            <td class="px-6 py-3 text-right text-muted-foreground">RM {{ number_format($mat['pricePerUnit'], 2) }}</td>
                            <td class="px-6 py-3 text-right font-semibold">RM {{ number_format($mat['totalCost'], 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="border-t-2 border-border bg-muted/30">
                        <td colspan="3" class="px-6 py-3 text-right font-medium">Jumlah Kos Bahan</td>
                        <td class="px-6 py-3 text-right text-base font-bold text-primary">RM {{ number_format(collect($materials)->sum('totalCost'), 2) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </x-ui.card>

    {{-- Price Date & Disclaimer --}}
    <x-ui.alert variant="warning">
        <div class="flex items-start gap-3">
            <svg class="mt-0.5 size-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" /></svg>
            <div>
                <p class="font-medium">Penafian</p>
                <p class="mt-1 text-sm">Anggaran ini adalah untuk rujukan sahaja. Harga sebenar mungkin berbeza bergantung kepada lokasi, pembekal, dan keadaan pasaran semasa.</p>
                @if ($priceDate)
                    <p class="mt-1 text-xs">Harga dikemas kini: {{ $priceDate }}</p>
                @endif
            </div>
        </div>
    </x-ui.alert>

    {{-- Action Buttons --}}
    <div class="flex flex-wrap gap-3">
        <a href="{{ $this->contractorSearchUrl() }}" class="btn-primary rounded-lg">
            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" /></svg>
            Cari Kontraktor
        </a>
        <a href="{{ $this->pdfUrl() }}" target="_blank" class="btn-outline rounded-lg">
            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" /></svg>
            Muat Turun PDF
        </a>
        <a href="{{ route('home') }}" class="btn-ghost rounded-lg text-muted-foreground">
            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182" /></svg>
            Kira Semula
        </a>
    </div>
</div>
