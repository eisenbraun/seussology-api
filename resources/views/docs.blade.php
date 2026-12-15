@extends('layouts.app')

@section('title', 'API Docs · Seussology')

@push('head')
    @vite('resources/js/docs.js')
@endpush

@section('content')
    {{-- Rendered by Scalar from /openapi.yaml (resources/js/docs.js). --}}
    <div id="api-reference"></div>
    <noscript>
        <p class="mx-auto max-w-3xl px-4 py-10">The interactive docs need JavaScript. The raw OpenAPI document is at <a class="underline" href="/openapi.yaml">/openapi.yaml</a>.</p>
    </noscript>
@endsection
