<x-layouts.admin title="Kontraktor">
    <x-slot:breadcrumb>
        <span class="font-medium text-foreground">Kontraktor</span>
    </x-slot:breadcrumb>

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Kontraktor</h1>
            <p class="mt-1 text-sm text-muted-foreground">Urus dan luluskan kontraktor berdaftar</p>
        </div>
    </div>

    {{-- Filters --}}
    <form method="GET" class="mt-4 flex flex-wrap gap-3">
        <select name="state" class="select-field w-auto">
            <option value="">Semua Negeri</option>
            @foreach ($states as $state)
                <option value="{{ $state->id }}" @selected(request('state') == $state->id)>{{ $state->name }}</option>
            @endforeach
        </select>
        <select name="status" class="select-field w-auto">
            <option value="">Semua Status</option>
            <option value="pending" @selected(request('status') === 'pending')>Menunggu</option>
            <option value="approved" @selected(request('status') === 'approved')>Diluluskan</option>
            <option value="suspended" @selected(request('status') === 'suspended')>Digantung</option>
        </select>
        <button type="submit" class="btn-secondary rounded-lg">Tapis</button>
    </form>

    <x-ui.card class="mt-6">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-border bg-muted/50">
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-muted-foreground">Syarikat</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-muted-foreground">Negeri</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-muted-foreground">Daerah</th>
                        <th class="px-6 py-3 text-center text-xs font-medium uppercase tracking-wider text-muted-foreground">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-muted-foreground">Didaftar</th>
                        <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-muted-foreground">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @forelse ($contractors as $c)
                        <tr class="transition-colors hover:bg-muted/30 {{ $c->status->value === 'pending' ? 'bg-amber-50/50' : '' }}">
                            <td class="px-6 py-3 font-medium">{{ $c->company_name }}</td>
                            <td class="px-6 py-3">{{ $c->state?->name ?? '-' }}</td>
                            <td class="px-6 py-3">{{ $c->district }}</td>
                            <td class="px-6 py-3 text-center">
                                @php
                                    $variant = match($c->status->value) {
                                        'approved' => 'success',
                                        'pending' => 'warning',
                                        'suspended' => 'destructive',
                                        default => 'secondary',
                                    };
                                    $label = match($c->status->value) {
                                        'approved' => 'Diluluskan',
                                        'pending' => 'Menunggu',
                                        'suspended' => 'Digantung',
                                        default => $c->status->value,
                                    };
                                @endphp
                                <x-ui.badge :variant="$variant">{{ $label }}</x-ui.badge>
                            </td>
                            <td class="px-6 py-3 text-muted-foreground">{{ $c->created_at?->format('d/m/Y') }}</td>
                            <td class="px-6 py-3">
                                <div class="flex items-center justify-end gap-1">
                                    @if ($c->status->value === 'pending')
                                        <form method="POST" action="{{ route('admin.contractors.approve', $c) }}">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="btn-ghost btn-xs rounded-lg text-emerald-600">Luluskan</button>
                                        </form>
                                    @endif
                                    @if ($c->status->value === 'approved')
                                        <form method="POST" action="{{ route('admin.contractors.suspend', $c) }}">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="btn-ghost btn-xs rounded-lg text-amber-600">Gantung</button>
                                        </form>
                                    @endif
                                    <a href="{{ route('admin.contractors.edit', $c) }}" class="btn-ghost btn-xs rounded-lg text-muted-foreground">Sunting</a>
                                    <form method="POST" action="{{ route('admin.contractors.destroy', $c) }}" onsubmit="return confirm('Padam kontraktor ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn-ghost btn-xs rounded-lg text-destructive">Padam</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-muted-foreground">Tiada kontraktor.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-ui.card>

    @if ($contractors->hasPages())
        <div class="mt-4">{{ $contractors->links() }}</div>
    @endif
</x-layouts.admin>
