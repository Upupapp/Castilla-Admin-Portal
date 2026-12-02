@props([
    'label',
    'labelEn' => null,
    'value' => null,
    'icon' => null,       {{-- a Lucide icon name; without one, the object picks it --}}
    'color' => 'brand',   {{-- legacy: still accepted; picks the tone when `tone` is not given --}}
    'tone' => null,       {{-- brand | sky | deep | navy | violet | teal | gold | amber | rose --}}
    'object' => null,     {{-- people | document | tray | ring | stamp | calendar | flame | building | box | bell --}}
    'layout' => 'default',{{-- default (wide) | compact (6-up grids) --}}
    'sublabel' => null,
    'sublabelEn' => null,
    'trend' => null,
    'trendDirection' => 'up',
    'delay' => 0,
    'valueBind' => null,
    'sublabelBind' => null,
    'href' => null,
])

@php
    // Castilla KPI card (2026-12-02): a white card with the label, an icon
    // chip in the card's tone, the number in charcoal and a tone rail along
    // the bottom. Tones keep their old names so every call site still works.
    $toneMap = [
        'brand' => 'brand', 'light' => 'sky', 'deep' => 'deep', 'slate' => 'navy',
        'purple' => 'violet', 'green' => 'teal', 'gold' => 'gold', 'orange' => 'amber', 'red' => 'rose',
    ];
    $tone = $tone ?? ($toneMap[$color] ?? 'brand');
    $kpiTone = [
        'brand' => 'red', 'sky' => 'blue', 'deep' => 'maroon', 'navy' => 'ink', 'violet' => 'violet',
        'teal' => 'green', 'gold' => 'gold', 'amber' => 'orange', 'rose' => 'rose',
    ][$tone] ?? 'red';

    $objectIcon = [
        'people' => 'users', 'document' => 'file-text', 'tray' => 'inbox', 'ring' => 'hand-heart', 'stamp' => 'badge-check',
        'calendar' => 'calendar-days', 'flame' => 'flame', 'building' => 'building-2', 'box' => 'package', 'bell' => 'bell',
    ];
    $iconName = $icon ?: ($objectIcon[$object ?? 'document'] ?? 'file-text');

    $compact = $layout === 'compact';
    $cardClass = 'kpi kpi-' . $kpiTone . ' group relative overflow-hidden flex flex-col rounded-[14px] transition-[transform,box-shadow,border-color] duration-[220ms] hover:-translate-y-[2px] animate-fade-up '
        . ($compact ? 'gap-1.5 min-h-[128px] p-4 pb-[18px]' : 'gap-2 min-h-[118px] px-5 pt-4 pb-[18px]');

    $tag = $href ? 'a' : 'div';
    $clickExpr = $attributes->get('@click') ?? $attributes->get('x-on:click');
    $needsKeyboard = ! $href && filled($clickExpr);
@endphp

<{{ $tag }}
    @if($href) href="{{ $href }}" @endif
    {{ $attributes->merge(['class' => $cardClass . ($href || $needsKeyboard ? ' cursor-pointer' : '')]) }}
    @if($needsKeyboard)
        tabindex="0"
        role="button"
        @keydown.enter.prevent="{{ $clickExpr }}"
        @keydown.space.prevent="{{ $clickExpr }}"
    @endif
    style="animation-delay: {{ $delay }}ms"
>
    <div class="flex items-start justify-between gap-3">
        <p class="{{ $compact ? 'text-[11.5px]' : 'text-[12.5px]' }} font-semibold leading-snug text-ink-muted min-w-0" x-text="$store.lang.current === 'en' ? @js($labelEn ?? $label) : @js($label)">{{ $label }}</p>
        <span aria-hidden="true" class="kpi-icon {{ $compact ? 'w-8 h-8 rounded-[9px]' : 'w-9 h-9 rounded-[10px]' }} grid place-items-center shrink-0 transition-transform duration-[220ms] group-hover:scale-105">
            <i data-lucide="{{ $iconName }}" class="{{ $compact ? 'w-4 h-4' : 'w-[18px] h-[18px]' }}"></i>
        </span>
    </div>
    <div class="flex items-baseline gap-2 flex-wrap {{ $compact ? 'mt-auto' : '' }}">
        {{-- compact: the number shrinks on phones, so a peso total like ₱2,340.00 stays inside its card --}}
        <p class="{{ $compact ? 'text-[length:clamp(20px,6vw,28px)] sm:text-[28px] min-w-0 [overflow-wrap:anywhere]' : 'text-[30px]' }} font-extrabold tracking-[-.02em] leading-none tabular-nums text-ink" @if($valueBind) x-text="{{ $valueBind }}" @endif>{{ $value }}</p>
        @if($trend)
            <span class="inline-flex items-center gap-1 text-xs font-bold rounded-full px-2 py-0.5 kpi-icon">
                <i data-lucide="{{ $trendDirection === 'up' ? 'trending-up' : 'trending-down' }}" class="w-3.5 h-3.5"></i>
                {{ $trend }}
            </span>
        @endif
    </div>
    @if($sublabelBind)
        <p class="{{ $compact ? 'text-[11.5px] leading-snug min-h-[30px] text-balance' : 'text-xs' }} text-ink-muted" x-text="String(({{ $sublabelBind }}) ?? '').replace(/ · /g, '\u00a0· ')"></p>
    @elseif($sublabel)
        <p class="{{ $compact ? 'text-[11.5px] leading-snug min-h-[30px] text-balance' : 'text-xs' }} text-ink-muted" x-text="$store.lang.current === 'en' ? @js($sublabelEn ?? $sublabel) : @js($sublabel)">{{ $sublabel }}</p>
    @elseif($compact)
        {{-- keep the number on one baseline across a row of compact cards --}}
        <p class="text-[11.5px] leading-snug min-h-[30px]" aria-hidden="true"></p>
    @endif
</{{ $tag }}>
