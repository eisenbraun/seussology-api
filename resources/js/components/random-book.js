import { apiFetch, ensureOk, fetchSnippet } from '../api.js';

/**
 * Home page: a random book with its characters and quotes, plus the JSON for each request.
 */
export default () => ({
    loading: true,
    error: null,
    book: null,
    characters: [],
    quotes: [],
    exchanges: [],
    tab: 0,
    copied: false,

    init() {
        this.load();
    },

    async load() {
        this.loading = true;
        this.error = null;

        try {
            const bookExchange = ensureOk(await apiFetch('/books/random'));
            const book = bookExchange.body.data;

            const [characterExchange, quoteExchange] = (
                await Promise.all([apiFetch(`/books/${book.id}/characters`), apiFetch(`/books/${book.id}/quotes`)])
            ).map(ensureOk);

            this.book = book;
            this.characters = characterExchange.body.data;
            this.quotes = quoteExchange.body.data;
            this.exchanges = [
                { label: 'Book', ...bookExchange },
                { label: 'Characters', ...characterExchange },
                { label: 'Quotes', ...quoteExchange },
            ];
        } catch (error) {
            this.error = error.message;
        } finally {
            this.loading = false;
        }
    },

    get current() {
        return this.exchanges[this.tab] ?? null;
    },

    get json() {
        return this.current ? JSON.stringify(this.current.body, null, 2) : '';
    },

    get snippet() {
        return this.current ? fetchSnippet(this.current.url) : '';
    },

    async copy(text) {
        await navigator.clipboard.writeText(text);
        this.copied = true;
        setTimeout(() => (this.copied = false), 1500);
    },
});
