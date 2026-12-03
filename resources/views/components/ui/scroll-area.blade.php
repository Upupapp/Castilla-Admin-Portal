{{-- A list that scrolls inside a card of fixed height, with a soft fade at the
     bottom while more is below (owner, 4 Dec: the dashboard's long lists made
     their row much taller than the cards beside them). Where the card is not
     given a height the area simply grows with its content and never scrolls.
     watch: an Alpine expression read whenever the content changes, e.g.
     "rows.length", so the fade is re-checked after new rows arrive. --}}
@props(['watch' => 'null'])

<div
    x-data="{ more: false, check() { const el = this.$el; this.more = el.scrollHeight - el.scrollTop - el.clientHeight > 4 } }"
    x-init="new ResizeObserver(() => check()).observe($el)"
    x-effect="{{ $watch }}; $nextTick(() => check())"
    @scroll.passive="check()"
    {{ $attributes->merge(['class' => 'relative min-h-0 overflow-y-auto scrollbar-thin']) }}
>
    {{ $slot }}
    <div x-show="more" x-transition.opacity aria-hidden="true" class="pointer-events-none sticky bottom-0 -mt-12 h-12 bg-gradient-to-t from-white to-transparent"></div>
</div>
