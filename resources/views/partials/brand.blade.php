{{-- Logo (or initials) + brand name. Props via @include: size = 'md' | 'sm' --}}
@php
    $brandName = $globalSystemSettings['brand_name'] ?? config('ui-kit.brand.name', config('app.name'));
    $logoPath = $globalSystemSettings['logo_path'] ?? null;
    $small = ($size ?? 'md') === 'sm';
@endphp
<span class="flex min-w-0 items-center gap-2.5">
    @if(! empty($logoPath))
        <img src="{{ asset('storage/'.$logoPath) }}" alt="" class="{{ $small ? 'h-7 w-7' : 'h-8 w-8' }} shrink-0 rounded object-contain">
    @else
        <span class="{{ $small ? 'h-7 w-7 text-xs' : 'h-8 w-8 text-sm' }} flex shrink-0 items-center justify-center rounded-lg bg-primary font-bold text-primary-foreground" aria-hidden="true">{{ config('ui-kit.brand.initials') }}</span>
    @endif
    <span class="truncate font-semibold tracking-tight {{ $small ? '' : 'text-lg' }}">{{ $brandName }}</span>
</span>
