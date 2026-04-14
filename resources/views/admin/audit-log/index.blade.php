<x-layouts.admin title="Log Audit">
    <x-slot:breadcrumb>
        <span class="font-medium text-foreground">Log Audit</span>
    </x-slot:breadcrumb>

    <div>
        <h1 class="text-2xl font-bold tracking-tight">Log Audit</h1>
        <p class="mt-1 text-sm text-muted-foreground">Rekod perubahan data dalam sistem</p>
    </div>

    <x-ui.card class="mt-6">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-border bg-muted/50">
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-muted-foreground">Masa</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-muted-foreground">Pengguna</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-muted-foreground">Tindakan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-muted-foreground">Model</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-muted-foreground">Perincian</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @forelse ($logs as $log)
                        <tr class="transition-colors hover:bg-muted/30">
                            <td class="whitespace-nowrap px-6 py-3 text-xs text-muted-foreground">
                                {{ $log->created_at?->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-6 py-3 font-medium">
                                {{ $log->user?->name ?? 'System' }}
                            </td>
                            <td class="px-6 py-3">
                                @php
                                    $actionVariant = match(true) {
                                        str_contains($log->action, 'create') => 'success',
                                        str_contains($log->action, 'delete') => 'destructive',
                                        str_contains($log->action, 'update') => 'secondary',
                                        default => 'outline',
                                    };
                                @endphp
                                <x-ui.badge :variant="$actionVariant">{{ $log->action }}</x-ui.badge>
                            </td>
                            <td class="px-6 py-3 text-muted-foreground">
                                {{ class_basename($log->auditable_type ?? '-') }} #{{ $log->auditable_id }}
                            </td>
                            <td class="px-6 py-3" x-data="{ open: false }">
                                @if ($log->old_values || $log->new_values)
                                    <button @click="open = !open" class="btn-ghost btn-xs rounded-lg text-primary">
                                        <span x-text="open ? 'Tutup' : 'Lihat'"></span>
                                    </button>
                                    <div x-show="open" x-cloak class="mt-2 max-w-md space-y-2">
                                        @if ($log->old_values)
                                            <div>
                                                <span class="text-xs font-medium text-destructive">Lama:</span>
                                                <pre class="mt-0.5 overflow-x-auto rounded-md bg-muted p-2 text-xs">{{ json_encode($log->old_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                            </div>
                                        @endif
                                        @if ($log->new_values)
                                            <div>
                                                <span class="text-xs font-medium text-emerald-600">Baru:</span>
                                                <pre class="mt-0.5 overflow-x-auto rounded-md bg-muted p-2 text-xs">{{ json_encode($log->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                            </div>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-muted-foreground/50">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-muted-foreground">Tiada log audit.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-ui.card>

    @if ($logs->hasPages())
        <div class="mt-4">{{ $logs->links() }}</div>
    @endif
</x-layouts.admin>
