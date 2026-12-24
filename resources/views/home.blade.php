@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-6xl px-4 py-10" x-data="randomBook">
    <section class="mb-8">
        <h1 class="text-4xl font-bold tracking-tight sm:text-5xl">Seussology API</h1>
        <p class="mt-3 max-w-2xl text-lg text-stone-600">
            A RESTful API for the books, stories, characters and quotes of Theodore Geisel, better known as Dr. Seuss.
            Below is a random book, loaded live from the API.
        </p>
        <div class="mt-4 flex flex-wrap gap-3">
            <a href="{{ route('docs') }}" class="rounded-md bg-stone-900 px-4 py-2 text-sm font-semibold text-white hover:bg-stone-700">Read the docs</a>
            <a href="{{ route('books.index') }}" class="rounded-md border border-stone-300 bg-white px-4 py-2 text-sm font-semibold hover:bg-stone-100">Browse all books</a>
        </div>
    </section>

    <div class="grid gap-8 lg:grid-cols-2">
        {{-- The book --}}
        <section aria-labelledby="random-book-heading" class="rounded-xl border border-stone-200 bg-white p-6 shadow-sm">
            <div class="mb-4 flex items-center justify-between gap-4">
                <h2 id="random-book-heading" class="text-sm font-semibold tracking-wide text-stone-500 uppercase">Random book</h2>
                <button type="button" x-on:click="load()" x-bind:disabled="loading"
                        class="rounded-md bg-red-600 px-3 py-1.5 text-sm font-semibold text-white hover:bg-red-500 disabled:opacity-50">
                    Another book
                </button>
            </div>

            <x-state>Could not load a random book.</x-state>

            <template x-if="!loading && !error && book">
                <div>
                    <div class="flex gap-5">
                        <x-cover src="book.book_cover" alt="book.title" class="aspect-[3/4] w-32 shrink-0 sm:w-40" />
                        <div>
                            <h3 class="text-2xl font-bold">
                                <a :href="`/books/${book.id}`" class="hover:underline" x-text="book.title"></a>
                            </h3>
                            <p class="mt-1 text-sm text-stone-500" x-text="`Published ${book.year_published}`"></p>
                            <p class="mt-3 text-stone-700" x-text="book.description"></p>
                        </div>
                    </div>

                    <div x-show="characters.length" class="mt-6">
                        <h4 class="font-semibold">Characters</h4>
                        <ul class="mt-2 space-y-2">
                            <template x-for="character in characters" :key="character.id">
                                <li class="text-sm"><span class="font-medium" x-text="character.name"></span> — <span class="text-stone-600" x-text="character.description"></span></li>
                            </template>
                        </ul>
                    </div>

                    <div x-show="quotes.length" class="mt-6">
                        <h4 class="font-semibold">Quotes</h4>
                        <ul class="mt-2 space-y-3">
                            <template x-for="quote in quotes" :key="quote.id">
                                <li>
                                    <blockquote class="border-l-4 border-red-200 pl-3 text-stone-700 italic" x-text="`“${quote.text}”`"></blockquote>
                                    <p x-show="quote.story && quote.story.title !== book.title" class="mt-1 pl-4 text-xs text-stone-500">
                                        from <a :href="quote.story && `/stories/${quote.story.id}`" class="underline" x-text="quote.story?.title"></a>
                                    </p>
                                </li>
                            </template>
                        </ul>
                    </div>
                    <p x-show="!quotes.length" class="mt-6 text-sm text-stone-500">No quotes yet for this book.</p>
                </div>
            </template>
        </section>

        {{-- The JSON --}}
        <section aria-labelledby="json-heading" class="flex min-w-0 flex-col rounded-xl border border-stone-800 bg-stone-900 text-stone-100 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-stone-700 px-4 py-3">
                <h2 id="json-heading" class="text-sm font-semibold tracking-wide text-stone-400 uppercase">The JSON</h2>
                <div class="flex gap-1" role="tablist">
                    <template x-for="(exchange, index) in exchanges" :key="exchange.label">
                        <button type="button" role="tab" x-on:click="tab = index" :aria-selected="tab === index"
                                :class="tab === index ? 'bg-stone-100 text-stone-900' : 'text-stone-300 hover:bg-stone-800'"
                                class="rounded-md px-3 py-1 text-sm font-medium" x-text="exchange.label"></button>
                    </template>
                </div>
            </div>

            <div x-show="current" class="flex min-h-0 flex-1 flex-col gap-3 p-4">
                <div>
                    <div class="mb-1 flex items-center justify-between text-xs text-stone-400">
                        <span>Request (JavaScript)</span>
                        <button type="button" x-on:click="copy(snippet)" class="hover:text-white" x-text="copied ? 'Copied!' : 'Copy'"></button>
                    </div>
                    <pre class="overflow-x-auto rounded-md bg-stone-950 p-3 font-mono text-xs leading-relaxed text-emerald-300"><code x-text="snippet"></code></pre>
                </div>
                <div class="flex min-h-0 flex-1 flex-col">
                    <div class="mb-1 text-xs text-stone-400" x-text="current && `Response · ${current.status}`"></div>
                    <pre class="max-h-[32rem] flex-1 overflow-auto rounded-md bg-stone-950 p-3 font-mono text-xs leading-relaxed"><code x-text="json"></code></pre>
                </div>
            </div>
            <p x-show="loading" class="p-4 text-sm text-stone-400">Waiting for the API…</p>
        </section>
    </div>
</div>
@endsection
