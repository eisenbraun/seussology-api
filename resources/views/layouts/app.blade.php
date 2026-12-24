<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Seussology')</title>
    <meta name="description" content="Seussology: a RESTful API for the books, stories, characters and quotes of Dr. Seuss.">
    <link rel="icon" href="/favicon.ico">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="flex min-h-full flex-col bg-stone-50 text-stone-900 antialiased">
    <header class="border-b border-stone-200 bg-white">
        <nav class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 px-4 py-3" aria-label="Main">
            <a href="{{ route('home') }}" class="flex items-center gap-2 text-xl font-bold tracking-tight">
                Seussology
                <span class="rounded-full bg-red-600 px-2 py-0.5 text-xs font-semibold text-white">API v2</span>
            </a>
            <ul class="flex gap-1 text-sm font-medium">
                @foreach ([['home', 'Home'], ['books.index', 'Books'], ['docs', 'API Docs']] as [$name, $label])
                    @php($active = request()->routeIs($name) || ($name === 'books.index' && request()->routeIs('books.show', 'stories.show')))
                    <li>
                        <a href="{{ route($name) }}"
                           @class([
                               'rounded-md px-3 py-2 transition-colors',
                               'bg-stone-900 text-white' => $active,
                               'text-stone-600 hover:bg-stone-100 hover:text-stone-900' => ! $active,
                           ])
                           @if ($active) aria-current="page" @endif>{{ $label }}</a>
                    </li>
                @endforeach
            </ul>
        </nav>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="border-t border-stone-200 bg-white">
        <div class="mx-auto max-w-6xl px-4 py-6 text-sm text-stone-500">
            API by <a href="https://michaeleisenbraun.com/" class="underline hover:text-stone-900" target="_blank" rel="noopener">Michael Eisenbraun</a>.
            This site is not endorsed by or affiliated with Penguin Random House.
            Still using the original API? See <a href="{{ route('v1.home') }}" class="underline hover:text-stone-900">version 1</a>.
        </div>
    </footer>
</body>
</html>
