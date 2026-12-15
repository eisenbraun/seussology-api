@props(['src', 'alt'])
{{-- Book cover from an Alpine expression; falls back to the title when the image is missing or fails. --}}
<div x-data="{ failed: false }" {{ $attributes->merge(['class' => 'overflow-hidden rounded-lg bg-stone-200 shadow-sm']) }}>
    <img x-show="{{ $src }} && !failed" :src="{{ $src }}" :alt="{{ $alt }}" x-on:error="failed = true"
         x-init="$nextTick(() => { if ($el.complete && $el.naturalWidth === 0 && $el.getAttribute('src')) failed = true })"
         loading="lazy" class="h-full w-full object-cover">
    <div x-show="!({{ $src }}) || failed" x-cloak
         class="flex h-full w-full items-center justify-center bg-gradient-to-br from-red-100 to-sky-100 p-3 text-center text-sm font-semibold text-stone-700"
         x-text="{{ $alt }}"></div>
</div>
