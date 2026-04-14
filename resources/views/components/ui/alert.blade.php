@props([
    'variant' => 'default',
    'class' => '',
])
@php
$variants = [
    'default' => 'rounded-lg border border-border bg-card p-4 text-sm',
    'destructive' => 'rounded-lg border border-destructive/50 bg-destructive/10 p-4 text-sm text-destructive',
    'success' => 'rounded-lg border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800',
    'warning' => 'rounded-lg border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800',
];
$variantClass = $variants[$variant] ?? $variants['default'];
@endphp
<div role="alert" {{ $attributes->merge(['class' => $variantClass . ' ' . $class]) }}>
    {{ $slot }}
</div>
