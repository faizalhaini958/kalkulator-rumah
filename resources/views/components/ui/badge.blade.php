@props([
    'variant' => 'default',
    'class' => '',
])
@php
$variants = [
    'default' => 'badge-default',
    'secondary' => 'badge-secondary',
    'outline' => 'badge-outline',
    'destructive' => 'badge-destructive',
    'success' => 'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/20',
    'warning' => 'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-600/20',
];
$variantClass = $variants[$variant] ?? $variants['default'];
@endphp
<span {{ $attributes->merge(['class' => $variantClass . ' ' . $class]) }}>{{ $slot }}</span>
