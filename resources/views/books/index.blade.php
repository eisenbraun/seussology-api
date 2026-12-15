@extends('layouts.app')

@section('title', 'Books · Seussology')

@section('content')
<div class="mx-auto max-w-6xl px-4 py-10" x-data="bookBrowser">
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold tracking-tight">Books</h1>
            <p class="mt-1 text-stone-600">Every published Dr. Seuss book in the API.</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <label class="flex flex-col text-sm font-medium">
                Search titles
                <input type="search" x-model.debounce.300ms="title" placeholder="e.g. horton"
                       class="mt-1 w-56 rounded-md border border-stone-300 bg-white px-3 py-2 font-normal">
            </label>
            <label class="flex flex-col text-sm font-medium">
                Sort by
                <select x-model="sort" class="mt-1 rounded-md border border-stone-300 bg-white px-3 py-2 font-normal">
                    <template x-for="option in sorts" :key="option.value">
                        <option :value="option.value" x-text="option.label" :selected="option.value === sort"></option>
                    </template>
                </select>
            </label>
        </div>
    </div>

    <x-state>Could not load books.</x-state>

    <p x-show="!loading && !error && !books.length" x-cloak class="py-16 text-center text-stone-500">
        No books match “<span x-text="title"></span>”.
    </p>

    <ul x-show="!error" class="grid grid-cols-2 gap-6 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5" :class="loading && 'opacity-50'">
        <template x-for="book in books" :key="book.id">
            <li>
                <a :href="`/books/${book.id}`" class="group block">
                    <x-cover src="book.book_cover" alt="book.title" class="aspect-[3/4] transition-transform group-hover:-translate-y-1" />
                    <p class="mt-2 font-semibold leading-snug group-hover:underline" x-text="book.title"></p>
                    <p class="text-sm text-stone-500" x-text="book.year_published"></p>
                </a>
            </li>
        </template>
    </ul>
</div>
@endsection
