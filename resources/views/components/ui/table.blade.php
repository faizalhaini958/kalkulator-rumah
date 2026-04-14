@props(['class' => ''])
<div {{ $attributes->merge(['class' => 'rounded-xl border border-border ' . $class]) }}>
    <div class="overflow-x-auto">
        <table class="w-full caption-bottom text-sm">
            {{ $slot }}
        </table>
    </div>
</div>
