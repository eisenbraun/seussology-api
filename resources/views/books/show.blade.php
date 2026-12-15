@extends('layouts.app')

@section('title', 'Book · Seussology')

@section('content')
<div class="mx-auto max-w-6xl px-4 py-10" x-data="bookDetail({{ $id }})">
    <a href="{{ route('books.index') }}" class="text-sm text-stone-500 hover:text-stone-900">← All books</a>

    <div x-show="loading" class="py-16 text-center text-stone-500" role="status">Loading…</div>
    <div x-show="!loading && notFound" x-cloak class="py-16 text-center">
        <h1 class="text-2xl font-bold">Book not found</h1>
        <p class="mt-2 text-stone-600">There is no book with id {{ $id }}.</p>
    </div>
    <div x-show="!loading && error && !notFound" x-cloak class="mt-6 rounded-lg border border-red-200 bg-red-50 p-4 text-red-800" role="alert" x-text="error"></div>

    <template x-if="book">
        <article class="mt-6 grid gap-8 md:grid-cols-[16rem_1fr]">
            <x-cover src="book.book_cover" alt="book.title" class="aspect-[3/4] w-48 md:w-64" />
            <div>
                <h1 class="text-3xl font-bold tracking-tight" x-text="book.title"></h1>
                <p class="mt-1 text-stone-500" x-text="`Published ${book.year_published}`"></p>
                <p class="mt-4 text-lg text-stone-700" x-text="book.description"></p>

                <section x-show="stories.length > 1" class="mt-8">
                    <h2 class="text-xl font-bold" x-text="`Stories in this book (${stories.length})`"></h2>
                    <ul class="mt-3 space-y-3">
                        <template x-for="story in stories" :key="story.id">
                            <li class="rounded-lg border border-stone-200 bg-white p-4">
                                <a :href="`/stories/${story.id}`" class="font-semibold hover:underline" x-text="story.title"></a>
                                <p class="mt-1 text-sm text-stone-600" x-text="story.description"></p>
                            </li>
                        </template>
                    </ul>
                </section>

                <section x-show="characters.length" class="mt-8">
                    <h2 class="text-xl font-bold">Characters</h2>
                    <ul class="mt-3 grid gap-3 sm:grid-cols-2">
                        <template x-for="character in characters" :key="character.id">
                            <li class="rounded-lg border border-stone-200 bg-white p-4">
                                <p class="font-semibold" x-text="character.name"></p>
                                <p class="mt-1 text-sm text-stone-600" x-text="character.description"></p>
                            </li>
                        </template>
                    </ul>
                </section>

                <section x-show="quotes.length" class="mt-8">
                    <h2 class="text-xl font-bold">Quotes</h2>
                    <ul class="mt-3 space-y-3">
                        <template x-for="quote in quotes" :key="quote.id">
                            <li>
                                <blockquote class="border-l-4 border-red-200 pl-3 text-stone-700 italic" x-text="`“${quote.text}”`"></blockquote>
                                <p x-show="stories.length > 1 && quote.story" class="mt-1 pl-4 text-xs text-stone-500">
                                    from <a :href="quote.story && `/stories/${quote.story.id}`" class="underline" x-text="quote.story?.title"></a>
                                </p>
                            </li>
                        </template>
                    </ul>
                </section>
            </div>
        </article>
    </template>
</div>
@endsection
