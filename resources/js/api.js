/**
 * Small client for the Seussology API. Every page gets its data through here,
 * so the frontend only ever uses the public API.
 */
export const API_BASE = '/api/v2';

export class ApiError extends Error {
    constructor(status, message) {
        super(message);
        this.name = 'ApiError';
        this.status = status;
    }
}

/** Absolute URL for an API path, with empty params left out. */
export function apiUrl(path, params = {}) {
    const url = new URL(API_BASE + path, window.location.origin);

    for (const [key, value] of Object.entries(params)) {
        if (value !== undefined && value !== null && value !== '') {
            url.searchParams.set(key, value);
        }
    }

    return url.toString();
}

/**
 * Fetch an API path and return the raw exchange: { url, status, ok, body }.
 * Used where the page shows the JSON itself.
 */
export async function apiFetch(path, params = {}) {
    const url = apiUrl(path, params);
    let response;

    try {
        response = await fetch(url, { headers: { Accept: 'application/json' } });
    } catch {
        throw new ApiError(0, 'Could not reach the API. Check your connection and try again.');
    }

    let body = null;
    try {
        body = await response.json();
    } catch {
        // Non-JSON response; handled below.
    }

    return { url, status: response.status, ok: response.ok, body };
}

/** Throw an ApiError unless the exchange succeeded. */
export function ensureOk(exchange) {
    if (!exchange.ok) {
        throw new ApiError(exchange.status, exchange.body?.message ?? `Request failed (${exchange.status}).`);
    }

    return exchange;
}

/** Fetch an API path and return its `data`, or throw an ApiError. */
export async function api(path, params = {}) {
    return ensureOk(await apiFetch(path, params)).body.data;
}

/** The fetch() code that reproduces a request, for showing on the page. */
export function fetchSnippet(url) {
    return `fetch('${url}')\n  .then(response => response.json())\n  .then(json => console.log(json));`;
}
