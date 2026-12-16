@extends('layouts.app')

@section('title', 'Story · Seussology')

@section('content')
<div class="mx-auto max-w-3xl px-4 py-10" x-data="storyDetail({{ $id }})">
    <a href="{{ route('books.index') }}" class="text-sm text-stone-500 hover:text-stone-900">← All books</a>

    <div x-show="loading" class="py-16 text-center text-stone-500" role="status">Loading…</div>
    <div x-show="!loading && notFound" x-cloak class="py-16 text-center">
        <h1 class="text-2xl font-bold">Story not found</h1>
        <p class="mt-2 text-stone-600">There is no story with id {{ $id }}.</p>
    </div>
    <div x-show="!loading && error && !notFound" x-cloak class="mt-6 rounded-lg border border-red-200 bg-red-50 p-4 text-red-800" role="alert" x-text="error"></div>

    <template x-if="story">
        <article class="mt-6">
            <h1 class="text-3xl font-bold tracking-tight" x-text="story.title"></h1>
            <p class="mt-1 text-stone-500">
                In <a :href="`/books/${story.book.id}`" class="font-medium text-stone-900 underline" x-text="story.book.title"></a>
            </p>
            <p class="mt-4 text-lg text-stone-700" x-text="story.description"></p>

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

            <section class="mt-8">
                <h2 class="text-xl font-bold">Quotes</h2>
                <ul x-show="quotes.length" class="mt-3 space-y-3">
                    <template x-for="quote in quotes" :key="quote.id">
                        <li><blockquote class="border-l-4 border-red-200 pl-3 text-stone-700 italic" x-text="`“${quote.text}”`"></blockquote></li>
                    </template>
                </ul>
                <p x-show="!quotes.length" class="mt-3 text-sm text-stone-500">No quotes yet for this story.</p>
            </section>
        </article>
    </template>
</div>
@endsection
