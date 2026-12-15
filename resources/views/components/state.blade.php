{{-- Loading and error states for an Alpine component with `loading` and `error`. --}}
<div x-show="loading" class="py-16 text-center text-stone-500" role="status">Loading…</div>
<div x-show="!loading && error" x-cloak class="rounded-lg border border-red-200 bg-red-50 p-4 text-red-800" role="alert">
    <p class="font-semibold">{{ $slot->isEmpty() ? 'Something went wrong.' : $slot }}</p>
    <p class="text-sm" x-text="error"></p>
</div>
